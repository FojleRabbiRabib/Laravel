<?php

use App\Documentation;
use App\Http\Controllers\DocsController;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

if (! defined('DEFAULT_VERSION')) {
    define('DEFAULT_VERSION', '12.x');
}

Route::get('docs', [DocsController::class, 'showRootPage']);

Route::get('docs/cashier', function () {
    return redirect(trim('/docs/'.DEFAULT_VERSION.'/billing/'), 301);
});

Route::get('docs/{version}/cashier', function ($version) {
    return redirect(trim('/docs/'.$version.'/billing/'), 301);
});

Route::get('docs/6.0/{page?}', function ($page = null) {
    $page = $page ?: 'installation';
    $page = $page == DEFAULT_VERSION ? 'installation' : $page;

    return redirect(trim('/docs/'.DEFAULT_VERSION.'/'.$page, '/'), 301);
});

Route::get('docs/{version}/index.json', [DocsController::class, 'index']);
Route::get('docs/{version}/{page?}', [DocsController::class, 'show'])->name('docs.version');

Route::redirect('partners', 'https://partners.laravel.com');

Route::get('partner/{partner}', function ($partner) {
    return redirect('https://partners.laravel.com/partners/'.$partner, 301);
});

Route::get('/', function () {
    return view('marketing', [
        'logos' => collect([
            [
                'company' => 'Bankrate',
                'logo-height' => 24,
            ],
            [
                'company' => 'WWE',
                'logo-height' => 42,
            ],
            [
                'company' => 'twitch',
                'logo-height' => 32,
            ],
            [
                'company' => 'The New York Times',
                'logo-height' => 31,
            ],
            [
                'company' => 'Disney',
                'logo-height' => 39,
            ],
            [
                'company' => 'Warner Bros',
                'logo-height' => 37,
            ],
            [
                'company' => 'About You',
                'logo-height' => 28,
            ],
            [
                'company' => 'St. Jude',
                'logo-height' => 61,
            ],
        ])->shuffle(),
    ]);
})->name('marketing');

Route::view('frontend', 'frontend')->name('frontend');

Route::view('trademark', 'trademark')->name('trademark');

Route::get('careers', function () {
    $jobs = Cache::remember('jobs', 3600, function () {
        return Http::withToken(
            config('services.workable.token')
        )->get('https://laravel.workable.com/spi/v3/jobs')['jobs'];
    });

    $jobs = collect($jobs)->filter(fn ($job) => $job['state'] === 'published')->all();

    return view('careers', ['jobs' => $jobs]);
})->name('careers');

Route::get('meetups', function () {
    return redirect('https://forms.reform.app/laravel/meetups/5UQs6l', 302);
});