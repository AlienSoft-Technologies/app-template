<?php

namespace App\Console\Commands;

use App\Actions\Agents\RunAgentAction;
use Illuminate\Console\Command;

/**
 * Smoke-test a Managed Agent round-trip from the terminal:
 *   php artisan agent:ping "Your message"
 */
class AgentPing extends Command
{
    protected $signature = 'agent:ping
        {message : The message to send to the agent}
        {--agent= : Which configured agent to use (defaults to services.anthropic.default_agent)}
        {--session= : Reuse an existing session ID for a follow-up turn}';

    protected $description = 'Send a message to a Managed Agent and print its reply';

    public function handle(RunAgentAction $runAgent): int
    {
        $reply = $runAgent->handle(
            message: $this->argument('message'),
            sessionId: $this->option('session') ?: null,
            agent: $this->option('agent') ?: null,
        );

        $this->newLine();
        $this->line($reply->text);
        $this->newLine();
        $this->info("session: {$reply->sessionId}");

        return self::SUCCESS;
    }
}
