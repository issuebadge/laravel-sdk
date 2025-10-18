<?php

namespace IssueBadge\Laravel\Console\Commands;

use Illuminate\Console\Command;
use IssueBadge\Laravel\Facades\IssueBadge;
use IssueBadge\Laravel\Exceptions\IssueBadgeException;

class ListBadgesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'issuebadge:list-badges';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'List all available badges';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Fetching available badges...');

        try {
            $response = IssueBadge::getAllBadges();

            if ($response->success) {
                $badges = $response->badges();
                
                if ($badges->isEmpty()) {
                    $this->warn('No badges found.');
                    return Command::SUCCESS;
                }

                $this->info(sprintf('✓ Found %d badge(s):', $badges->count()));
                
                $this->table(
                    ['ID', 'Name'],
                    $badges->map(fn($badge) => [$badge->id, $badge->name])->toArray()
                );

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