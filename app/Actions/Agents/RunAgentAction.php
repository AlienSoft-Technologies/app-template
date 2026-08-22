<?php

namespace App\Actions\Agents;

use Anthropic\Beta\Sessions\Events\ManagedAgentsAgentMessageEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsSessionRequiresAction;
use Anthropic\Beta\Sessions\Events\ManagedAgentsSessionStatusIdleEvent;
use Anthropic\Client;
use App\Data\AgentReplyData;
use HelgeSverre\Toon\Toon;
use Illuminate\Support\Sleep;
use RuntimeException;

/**
 * Runs one turn against an Anthropic Managed Agent and returns its reply.
 *
 * The agent's model, system prompt and tools live server-side (configured in
 * the Anthropic Console); from here we only reference the agent + its
 * environment by ID. One "turn" is: create (or reuse) a session, send a
 * user message, wait for the agent to finish, then read its reply. This is a
 * synchronous, polling implementation — no SSE streaming.
 */
class RunAgentAction
{
    /** How long to wait for a single turn before giving up (seconds). */
    protected int $timeoutSeconds = 120;

    /** Delay between status polls (milliseconds). */
    protected int $pollIntervalMs = 1000;

    /**
     * @param  string|array<array-key, mixed>  $message  The user message to send
     *                                                   this turn. A string is sent verbatim (use for
     *                                                   natural-language prompts); an array is encoded
     *                                                   to TOON — the format our agents expect their
     *                                                   structured input in.
     * @param  string|null  $sessionId  Reuse an existing session for a multi-turn
     *                                  conversation; null starts a fresh session.
     * @param  string|null  $agent  Which agent in config('services.anthropic.agents')
     *                              to use; null uses services.anthropic.default_agent.
     *
     * @throws RuntimeException on misconfiguration, timeout, or a terminated session.
     */
    public function handle(
        string|array $message,
        ?string $sessionId = null,
        ?string $agent = null,
    ): AgentReplyData {
        $message = $this->encodeMessage($message);

        $client = $this->client();

        if ($sessionId === null) {
            [$agentId, $environmentId] = $this->resolveAgent(
                $agent ?? config('services.anthropic.default_agent'),
            );

            $session = $client->beta->sessions->create(
                agent: $agentId,
                environmentID: $environmentId,
            );

            $sessionId = $session->id;
        }

        // Open the turn: queue the user message. The agent picks it up and
        // transitions the session running -> idle when it's done.
        $client->beta->sessions->events->send(
            sessionID: $sessionId,
            events: [[
                'type' => 'user.message',
                'content' => [['type' => 'text', 'text' => $message]],
            ]],
        );

        $this->waitUntilIdle($client, $sessionId);

        return new AgentReplyData(
            text: $this->latestAgentText($client, $sessionId),
            sessionId: $sessionId,
        );
    }

    /**
     * Serialize the turn's payload for the wire. Arrays are encoded to TOON,
     * the compact format our agents expect structured input in; strings are
     * assumed to already be the message the caller wants sent and pass through.
     *
     * @param  string|array<array-key, mixed>  $message
     */
    protected function encodeMessage(string|array $message): string
    {
        return is_array($message) ? Toon::encode($message) : $message;
    }

    /**
     * Poll the session until the agent finishes the current turn. We break once
     * the session is idle *after* having been observed running (a plain idle can
     * be the pre-run state) or once it terminates.
     */
    protected function waitUntilIdle(Client $client, string $sessionId): void
    {
        $deadline = microtime(true) + $this->timeoutSeconds;
        $sawRunning = false;

        while (microtime(true) < $deadline) {
            $status = $client->beta->sessions->retrieve($sessionId)->status;

            if ($status === 'terminated') {
                throw new RuntimeException("Agent session {$sessionId} terminated before replying.");
            }

            if ($status === 'running') {
                $sawRunning = true;
            }

            if ($status === 'idle' && $sawRunning) {
                $this->assertNotAwaitingClient($client, $sessionId);

                return;
            }

            Sleep::for($this->pollIntervalMs)->milliseconds();
        }

        throw new RuntimeException("Timed out waiting for agent session {$sessionId} after {$this->timeoutSeconds}s.");
    }

    /**
     * This synchronous flow only handles plain conversational turns. If the
     * agent went idle waiting on a client-side action (a custom tool result or
     * a tool-permission confirmation), surface that clearly rather than
     * returning a half-finished reply.
     */
    protected function assertNotAwaitingClient(Client $client, string $sessionId): void
    {
        // The API's `types` filter isn't reliably serialized by the SDK, so we
        // scan newest-first and match on the event class instead. The events
        // endpoint pages: iterating the cursor yields pages, so read getItems().
        $page = $client->beta->sessions->events->list($sessionId, limit: 20, order: 'desc');

        foreach ($page->getItems() as $event) {
            if (! $event instanceof ManagedAgentsSessionStatusIdleEvent) {
                continue;
            }

            if ($event->stopReason instanceof ManagedAgentsSessionRequiresAction) {
                throw new RuntimeException(
                    "Agent session {$sessionId} is awaiting a client-side action, which this action does not handle.",
                );
            }

            return; // newest idle is a normal completion (end_turn / retries_exhausted)
        }
    }

    /**
     * Read the agent's reply for this turn: the newest agent.message event.
     * Events list newest-first under order=desc, so the first message we hit is
     * this turn's response. Its content is one or more text blocks.
     */
    protected function latestAgentText(Client $client, string $sessionId): string
    {
        $page = $client->beta->sessions->events->list($sessionId, limit: 50, order: 'desc');

        foreach ($page->getItems() as $event) {
            if ($event instanceof ManagedAgentsAgentMessageEvent) {
                return collect($event->content)
                    ->map(fn ($block) => $block->text)
                    ->implode('');
            }
        }

        throw new RuntimeException("Agent session {$sessionId} produced no message to read.");
    }

    /**
     * Resolve an agent's IDs from config.
     *
     * @return array{0: string, 1: string} [agentId, environmentId]
     */
    protected function resolveAgent(string $agent): array
    {
        $config = config("services.anthropic.agents.{$agent}");

        $agentId = $config['agent_id'] ?? null;
        $environmentId = $config['environment_id'] ?? null;

        if (! $agentId || ! $environmentId) {
            throw new RuntimeException(
                "Anthropic agent '{$agent}' is not configured. Set its agent_id and environment_id in config/services.php (via .env).",
            );
        }

        return [$agentId, $environmentId];
    }

    protected function client(): Client
    {
        $apiKey = config('services.anthropic.api_key');

        if (! $apiKey) {
            throw new RuntimeException('ANTHROPIC_API_KEY is not set.');
        }

        return new Client(apiKey: $apiKey);
    }
}
