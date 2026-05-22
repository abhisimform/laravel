<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Services\GreetingService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request, GreetingService $greetingService)
    {
        $user = auth()->user();
        $greeting = $greetingService->getGreeting($user);

        $query = Post::with('user');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('body', 'like', "%{$search}%");
            });
        }
 
        $posts = $query->latest()->paginate(9)->withQueryString();
        $myPostsCount = $user->posts()->count();
        $myAddressesCount = $user->addresses()->count();

        return view('user.home', compact('greeting', 'posts', 'myPostsCount', 'myAddressesCount'));
    }
}
