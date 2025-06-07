<?php

use App\Models\Newsletter;
use App\Models\Subscriber;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;


Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function () {
    $now = now();
    $subscribers = Subscriber::all();
    echo $now;

    $newsletter = Newsletter::with('categories')
        ->where('send_at', '=', $now)
        ->where('status', '=', 'READY')
        ->first();

    $featuredNewsitem = Cache::remember('featured_news_item', now()->addHours(6), function () {
        return \App\Models\Newsitem::inRandomOrder()->first();
    });

    foreach ($subscribers as $subscriber) {
        Mail::to($subscriber->email)->send(new \App\Mail\Newsletter($newsletter->categories, $featuredNewsitem, $subscriber->token));
    }


})->everyFifteenSeconds();
