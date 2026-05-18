<?php

namespace App\Services;

class MailService
{
    public function __construct(
        protected string $apiKey
    ) {}

    public function send()
    {
        return "Mail Sent Using API KEY: " . $this->apiKey;
    }
}
