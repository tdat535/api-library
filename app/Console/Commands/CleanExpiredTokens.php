<?php

namespace App\Console\Commands;

use App\Models\RefreshToken;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CleanExpiredTokens extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tokens:clean-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete expired token in database';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $deletedCount = RefreshToken::where('expired', '<', Carbon::now())->delete();

        if ($deletedCount > 0) {
            Log::channel('refreshToken')->info("Deleted {$deletedCount} expired tokens");
        } else {
            Log::channel('refreshToken')->info("No expired tokens to delete.");
        }

        $this->info('Expired tokens have been cleaned.');
        return 0;
    }
}
