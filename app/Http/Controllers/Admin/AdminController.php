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

        return view('admin.layouts.dashboard', compact('greeting'));
    }
}
