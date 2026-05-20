<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

// #[Signature('greet:user {name} {--times=1}')]
// #[Description('Greet a user multiple times')]
class GreetUser extends Command
{
    protected $signature = 'greet:user {name} {--times=1}';

    protected $description = 'Greet a user multiple times';

    public function handle()
    {
        $name = $this->argument('name');
        $times = $this->option('times');

        for ($i = 0; $i < $times; $i++) {
            $this->info("Hello, $name! 👋");
        }
    }
}
