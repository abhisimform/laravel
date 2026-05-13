<?php

namespace App\Services;

class GreetingService
{
  public function getGreeting($user)
  {
    if ($user->role === 'admin') {
      return "Hello Admin 👑";
    }

    return "Hello User 👋";
  }
}
