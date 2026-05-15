<?php

namespace App\Services;

class GreetingService
{
    private string $defaultPhrase;

    public function __construct(string $default = '')
    {
        // primitive constructor values example
        $this->defaultPhrase = $default;
    }

    public function getGreeting($user)
    {
        if ($user->role === 'admin') {
            return "$this->defaultPhrase Admin 👑";
        }

        return "$this->defaultPhrase User 👋";
    }
}
