<?php

use App\Jobs\DailyProcessJob;
use App\Jobs\ReserveExpiredJob;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

// Artisan::command('inspire', function () {
//     $this->comment(Inspiring::quote());
// })->purpose('Display an inspiring quote');

if(env('APP_ENV') == 'production'){
    Schedule::job(new ReserveExpiredJob)->dailyAt('03:00');
//    Schedule::job(new DailyProcessJob)->dailyAt('03:00');
}else{
//    Schedule::job(new DailyProcessJob)->hourly();
//    Schedule::job(new ReserveExpiredJob)->hourly();
    Schedule::job(new ReserveExpiredJob)->everyFiveMinutes();
}
//Schedule::job(new DailyProcessJob)->everyFiveMinutes()->runInBackground();
