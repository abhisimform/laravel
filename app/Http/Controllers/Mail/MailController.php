<?php

namespace App\Http\Controllers\Mail;

use App\Http\Controllers\Controller;
use App\Services\MailService;
use Illuminate\Http\Request;

class MailController extends Controller
{
    public function index(MailService $mail)
    {
        return $mail->send();
    }
}
