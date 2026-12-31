<?php

namespace App\Console\Commands;

use App\Models\{
    Banner,
    PopAnnouncement,
    WebsiteBanner,
};
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SuspendEndedBanners extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'banners:suspend-ended';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Suspend banners, website banners and pop announcements whose end_date has arrived';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle() {

        // Suspended is 30 for both banner types (20 means deleted there), but 20 for pop announcements.
        $suspendedStatuses = [
            Banner::class => 30,
            WebsiteBanner::class => 30,
            PopAnnouncement::class => 20,
        ];

        foreach ( $suspendedStatuses as $model => $suspendedStatus ) {

            $ended = $model::where( 'status', 10 )
                ->whereNotNull( 'end_date' )
                ->where( 'end_date', '<=', Carbon::now( 'Asia/Kuala_Lumpur' ) )
                ->get();

            foreach ( $ended as $record ) {
                try {
                    $record->status = $suspendedStatus;
                    $record->save();

                    Log::channel( 'cronjob' )->info( class_basename( $model ) . ' suspended after end date', [
                        'id' => $record->id,
                        'end_date' => $record->end_date,
                    ] );
                } catch ( \Exception $e ) {
                    Log::channel( 'cronjob' )->error( 'Failed to suspend ended ' . class_basename( $model ), [
                        'id' => $record->id,
                        'error' => $e->getMessage(),
                    ] );
                }
            }
        }

        $this->info( 'Ended banners check completed.' );

        return 0;
    }
}
