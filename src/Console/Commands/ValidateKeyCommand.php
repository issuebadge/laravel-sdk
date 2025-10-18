<?php

namespace IssueBadge\Laravel\Console\Commands;

use Illuminate\Console\Command;
use IssueBadge\Laravel\Facades\IssueBadge;
use IssueBadge\Laravel\Exceptions\IssueBadgeException;

class ValidateKeyCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'issuebadge:validate-key';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Validate your IssueBadge API key';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Validating IssueBadge API key...');

        try {
            $response = IssueBadge::validateKey();

            if ($response->success) {
                $this->info('✓ API key is valid');
                
                if ($response->user) {
                    $this->line('User Information:');
                    $this->table(
                        ['Field', 'Value'],
                        [
                            ['ID', $response->user->id],
                            ['Name', $response->user->name],
                            ['Email', $response->user->email],
                        ]
                    );
                }

                if ($response->tokenInfo) {
                    $this->line('Token Information:');
                    $this->table(
                        ['Field', 'Value'],
                        [
                            ['Name', $response->tokenInfo->name],
                            ['Created At', $response->tokenInfo->createdAt],
                        ]
                    );
                }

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