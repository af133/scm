<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule)
    {
        // 1️⃣ Jalankan pertama kali jam 17:00 untuk create data forecasting
        $schedule->call(function () {
            $controller = new \App\Http\Controllers\ForecastingController();
            $controller->index(request()->merge(['mode' => 'create']));
        })->dailyAt('15:00');

        // 2️⃣ Update setiap jam antara 18:00 hingga 23:00 (hingga tengah malam)
        $schedule->call(function () {
            $controller = new \App\Http\Controllers\ForecastingController();
            $controller->index(request()->merge(['mode' => 'update']));
        })->hourly()->between('18:00', '23:59');
    }

    protected function commands()
    {
        $this->load(__DIR__.'/Commands');
        require base_path('routes/console.php');
    }
}
