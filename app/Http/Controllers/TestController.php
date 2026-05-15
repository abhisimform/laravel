<?php

namespace App\Http\Controllers;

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
}
