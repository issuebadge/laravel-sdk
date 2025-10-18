<?php

namespace IssueBadge\Laravel\Console\Commands;

use Illuminate\Console\Command;
use IssueBadge\Laravel\Facades\IssueBadge;
use IssueBadge\Laravel\Exceptions\IssueBadgeException;
use Ramsey\Uuid\Uuid;

class IssueBadgeCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'issuebadge:issue
                            {name : The recipient\'s name}
                            {badge_id : The badge ID to issue}
                            {email : The recipient\'s email}
                            {--idempotency-key= : Optional idempotency key (auto-generated if not provided)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Issue a badge to a recipient';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $name = $this->argument('name');
        $badgeId = $this->argument('badge_id');
        $email = $this->argument('email');
        $idempotencyKey = $this->option('idempotency-key') ?? Uuid::uuid4()->toString();

        $this->info('Issuing badge...');
        $this->table(
            ['Field', 'Value'],
            [
                ['Name', $name],
                ['Badge ID', $badgeId],
                ['Email', $email],
                ['Idempotency Key', $idempotencyKey],
            ]
        );

        if (!$this->confirm('Do you want to proceed?')) {
            $this->warn('Operation cancelled.');
            return Command::SUCCESS;
        }

        try {
            $response = IssueBadge::issueBadge([
                'name' => $name,
                'badge_id' => $badgeId,
                'email' => $email,
                'idempotency_key' => $idempotencyKey,
            ]);

            if ($response->success) {
                $this->info('✓ ' . $response->message);
                return Command::SUCCESS;
            }

            $this->error($response->message);
            return Command::FAILURE;
        } catch (IssueBadgeException $e) {
            $this->error('Error: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}