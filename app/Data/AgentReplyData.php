<?php

namespace App\Data;

use Spatie\LaravelData\Data;

/**
 * The result of one turn against a Managed Agent. Carries the agent's text
 * reply plus the session ID so callers can continue the same conversation by
 * passing the ID back into RunAgentAction.
 */
class AgentReplyData extends Data
{
    /**
     * @param  string  $text  The agent's reply for this turn.
     * @param  string  $sessionId  The session the reply came from (reuse for follow-ups).
     */
    public function __construct(
        public string $text,
        public string $sessionId,
    ) {}

    /**
     * The reply decoded as JSON. This agent replies with a JSON document; use
     * this when you need the structured payload rather than the raw string.
     * Returns null when the reply is not valid JSON.
     *
     * TODO: We send TOON but agents still reply in JSON. When they switch to
     * replying in TOON, decode here with HelgeSverre\Toon\Toon::decode() (or
     * ::validate() to guard) instead of json_decode() — the fence-stripping
     * above still applies since the agent may wrap TOON in a ``` block too.
     *
     * @return array<array-key, mixed>|null
     */
    public function decoded(): ?array
    {
        // Tolerate a ```json … ``` fence the agent may wrap the payload in.
        $payload = trim($this->text);
        $payload = preg_replace('/^```(?:json)?\s*|\s*```$/i', '', $payload) ?? $payload;

        $decoded = json_decode(trim($payload), true);

        return is_array($decoded) ? $decoded : null;
    }
}
