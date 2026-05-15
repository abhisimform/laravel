<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\GreetingService;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index(GreetingService $greetingService)
    {
        $user = auth()->user();

        $greeting = $greetingService->getGreeting($user);

        // $this->check_diff_between_bind_and_singleton($greetingService);

        return view('admin.layouts.dashboard', compact('greeting'));
    }

    public function check_diff_between_bind_and_singleton($greetingService)
    {
        $instance1 = app(GreetingService::class);
        $instance2 = app(GreetingService::class);

        $isSameObject = ($instance1 === $instance2);

        dd([
            'instance_1_greeting' => $instance1->getGreeting(auth()->user()),
            'instance_2_greeting' => $instance2->getGreeting(auth()->user()),
            'are_they_the_same_instance' => $isSameObject ? 'YES (Singleton)' : 'NO (Bind)'
        ]);
    }
}
