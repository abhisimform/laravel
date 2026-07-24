<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class TestController extends Controller
{

    //   Request
    //      |
    //   Middleware A (before)
    //      |
    //   Middleware B (before)
    //      |
    //   Middleware C (before)
    //      |
    //   Controller / Route
    //      |
    //   Middleware C (after)
    //      |
    //   Middleware B (after)
    //      |
    //   Middleware A (after)
    //      |
    //   Response to Browser
    public function index(Request $request)
    {
        echo "Inside Controller <br>";

        // dd($request);
        // $posts = Post::all();

        return response("Controller Response");
    }

    public function form()
    {
        return view('forms.test');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|min:5'
        ]);

        Post::create([
            'title' => $request->title
        ]);
    }
}
