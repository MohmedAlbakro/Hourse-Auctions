<?php

namespace App\Console;

use App\Models\Auction;
use Carbon\Carbon;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // $schedule->command('inspire')->hourly();
        $schedule->call(function (){
          //  Auction::where('status','pending')->update(['status'=>'canceled']);
            $now= Carbon::now();
            $Today = Carbon::today();
            $auc = Auction::where('end',$Today)
                          ->where('limit',$now)
                          ->where('status','pending')
                          ->update(['status'=>'canceled']);
                        })->everySecond();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
