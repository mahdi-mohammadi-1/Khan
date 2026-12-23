<?php

use App\Http\Controllers\AdminSessionController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\MediaController;
use Illuminate\Support\Facades\Route;

require __DIR__.'/cms_v2.php';

Route::prefix('api')->group(function () {
    Route::get('admin/session', [AdminSessionController::class, 'show']);
    Route::post('admin/session', [AdminSessionController::class, 'login'])->middleware('throttle:content-login');
    Route::delete('admin/session', [AdminSessionController::class, 'logout'])->middleware('auth');
    Route::post('messages', [ContactMessageController::class, 'store'])->middleware('throttle:contact-messages')->withoutMiddleware('web');
    Route::middleware(['auth','can:manage-content'])->group(function () {
        Route::get('media', [MediaController::class, 'index']);
        Route::post('media', [MediaController::class, 'store']);
        Route::delete('media/{media}', [MediaController::class, 'destroy'])->whereNumber('media');
    });
});

Route::get('/storage/media/{path}', [MediaController::class, 'show'])->where('path', '.*')->withoutMiddleware('web');

Route::get('/{path?}', function (string $path = '') {
    $root = realpath(base_path('../dist'));
    abort_unless($root, 503, 'Build the React frontend first.');
    $file = realpath($root.'/'.$path);
    if ($file && str_starts_with($file, $root.DIRECTORY_SEPARATOR) && is_file($file) && basename($file) !== 'index.html') {
        $contentType = match (pathinfo($file, PATHINFO_EXTENSION)) {
            'js', 'mjs' => 'text/javascript', 'css' => 'text/css', default => null,
        };
        return response()->file($file, $contentType ? ['Content-Type' => $contentType] : []);
    }
    return response()->file($root.'/index.html', ['Cache-Control' => 'no-cache, no-store, must-revalidate']);
})->where('path', '^(?!api(?:/|$)|storage/media(?:/|$)).*');
