<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Notifications\NewExhibitionNotification;
use App\Models\Exhibition;
use App\Models\Artist;
use App\Models\User;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    // protected function schedule(Schedule $schedule): void
    // {
    //     $schedule->call(function () {
    //         // UPCOMING → ONGOING
    //         $toOngoing = Exhibition::where('status', 'upcoming')
    //             ->where('start_date', '<=', now())->get();

    //         foreach ($toOngoing as $exhibition) {
    //             $exhibition->update(['status' => 'ongoing']);

    //             // Send notification
    //             $this->sendExhibitionNotification(
    //                 $exhibition,
    //                 'Exhibition Started',
    //                 "Exhibition '{$exhibition->title}' is now LIVE!",
    //             );
    //         }

    //         // ONGOING → ENDED
    //         $toEnded = Exhibition::where('status', 'ongoing')
    //             ->where('end_date', '<', now())->get();

    //         foreach ($toEnded as $exhibition) {
    //             $exhibition->update(['status' => 'ended']);

    //             // Send notification
    //             $this->sendExhibitionNotification(
    //                 $exhibition,
    //                 'Exhibition Ended',
    //                 "Exhibition '{$exhibition->title}' has ended.",
    //             );
    //         }
    //     })->everyMinute(); // adjust to ->hourly() if preferred

    //     parent::schedule($schedule);
    // }

    protected function sendExhibitionNotification($exhibition, $title, $message)
    {
        $users = User::all();
        $artists = Artist::all();

        foreach ($users as $user) {
            $user->notify(new NewExhibitionNotification($title, $message, $exhibition->id));
        }

        foreach ($artists as $artist) {
            $artist->notify(new NewExhibitionNotification($title, $message, $exhibition->id));
        }
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
