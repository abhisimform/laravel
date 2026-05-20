<?php

namespace App\Http\Controllers;

use App\Http\Requests\ValidationPracticeRequest;
use Illuminate\Http\Request;

class ValidationPracticeController extends Controller
{
    public function index()
    {
        return view('validation.playground');
    }

    public function store(ValidationPracticeRequest $request)
    {
        dd([
            'validated_data' => $request->validated(),
            'all_data' => $request->all(),
        ]);
    }
}
