<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        //
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command( 'check:user-birthday' )->timezone( 'Asia/Kuala_Lumpur' )->dailyAt( '00:15' );

        // $schedule->command('search:update-hot-keywords')->timezone( 'Asia/Kuala_Lumpur' )->hourly();
        
        $schedule->command('subscriptions:check-expired')->timezone( 'Asia/Kuala_Lumpur' )->dailyAt( '00:15' );

        $schedule->command('subscriptions:count-down-trial')->timezone( 'Asia/Kuala_Lumpur' )->dailyAt( '00:25' );

        $schedule->command('notifications:send-scheduled')->timezone( 'Asia/Kuala_Lumpur' )->everyMinute();

        $schedule->command('radio:snapshot-listeners')->everyFiveMinutes();
        
        $schedule->command('radio:sync-listeners')->everyMinute()->withoutOverlapping();
        
        $schedule->command('banners:suspend-ended')->timezone( 'Asia/Kuala_Lumpur' )->everyMinute();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
