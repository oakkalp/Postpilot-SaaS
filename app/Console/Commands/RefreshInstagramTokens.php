<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\Instagram\InstagramService;

class RefreshInstagramTokens extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'instagram:refresh-tokens';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Refresh Instagram Long-Lived Access Tokens (Daily)';

    protected $instagramService;

    public function __construct(InstagramService $instagramService)
    {
        parent::__construct();
        $this->instagramService = $instagramService;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // Find users with Instagram connected
        $users = \App\Models\User::whereNotNull('instagram_access_token')->get();

        $this->info("Found {$users->count()} users to check.");

        foreach ($users as $user) {
            try {
                // In production, check expiration date if stored. 
                // For now, we attempt refresh for everyone or just skip if fail.
                
                $result = $this->instagramService->refreshToken($user->instagram_access_token);
                
                if (isset($result['access_token'])) {
                    $user->update([
                        'instagram_access_token' => $result['access_token']
                    ]);
                    $this->info("Refreshed token for User {$user->id}");
                }

            } catch (\Exception $e) {
                $this->error("Failed to refresh user {$user->id}: " . $e->getMessage());
                // Consider logging this or sending alert
            }
        }

        return 0;
    }
}
