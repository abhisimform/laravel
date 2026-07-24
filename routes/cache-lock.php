<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cache;

Route::get('/cache-lock', function () {
    return "
    <h2>Laravel Cache Lock Example</h2>

    <ul>
        <li><a href='/start-process'>Start Process</a></li>
        <li><a href='/check-lock'>Check Lock Status</a></li>
        <li><a href='/force-release'>Force Release Lock</a></li>
    </ul>
    ";
});

/*
|--------------------------------------------------------------------------
| START PROCESS
|--------------------------------------------------------------------------
|
| This route tries to acquire a lock.
| If another request already has the lock,
| second request will fail.
|
*/

Route::get('/start-process', function () {

    // Create lock for 10 seconds
    $lock = Cache::lock('payment-processing', 10);

    // Try to get lock
    if ($lock->get()) {

        try {

            echo "<h3>Lock Acquired</h3>";
            echo "Processing started...<br><br>";

            // Simulate long process
            sleep(10);

            echo "Process completed successfully.";
        } finally {

            // Always release lock
            $lock->release();

            echo "<br><br>Lock Released";
        }
    } else {

        return "
            <h3>Another process is already running.</h3>
            <p>Please wait...</p>
        ";
    }
});

/*
|--------------------------------------------------------------------------
| CHECK LOCK
|--------------------------------------------------------------------------
*/

Route::get('/check-lock', function () {

    $lock = Cache::lock('payment-processing', 10);

    if ($lock->get()) {

        // Means no one was holding it
        $lock->release();

        return "
            <h3>Lock is FREE</h3>
        ";
    }

    return "
        <h3>Lock is CURRENTLY ACTIVE</h3>
    ";
});

/*
|--------------------------------------------------------------------------
| FORCE RELEASE
|--------------------------------------------------------------------------
|
| Dangerous in real apps.
| Used only for learning/testing.
|
*/

Route::get('/force-release', function () {

    Cache::lock('payment-processing')->forceRelease();

    return "
        <h3>Lock Force Released</h3>
    ";
});
