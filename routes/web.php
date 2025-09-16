<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Notification page route
Route::get('/notifications', function () {
    return view('notifications');
})->name('notifications');

// Server-Sent Events endpoint for real-time notifications
Route::get('/api/notifications/stream', function () {
    return response()->stream(function () {
        echo "data: {\"type\": \"connected\", \"message\": \"Connexion établie\"}\n\n";
        ob_flush();
        flush();
        
        // Keep connection alive
        while (true) {
            $timestamp = now()->toISOString();
            echo "data: {\"type\": \"heartbeat\", \"timestamp\": \"$timestamp\"}\n\n";
            ob_flush();
            flush();
            sleep(30); // Send heartbeat every 30 seconds
        }
    }, 200, [
        'Content-Type' => 'text/event-stream',
        'Cache-Control' => 'no-cache',
        'Connection' => 'keep-alive',
        'Access-Control-Allow-Origin' => '*',
        'Access-Control-Allow-Headers' => 'Cache-Control'
    ]);
});
