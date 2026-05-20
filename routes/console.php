<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('say:hello {name?}', function ($name = 'Stranger') {
    $this->info("Hello, $name! 👋 Welcome to Laravel console commands.");
})->describe('Say hello to someone');

Artisan::command('roll:dice {sides=6}', function ($sides) {
    $roll = rand(1, $sides);
    $this->info("You rolled a $roll on a $sides-sided dice 🎲");
})->describe('Roll a dice with a number of sides (default 6)');

Artisan::command('greet {name} {--times=1}', function ($name, $times) {
    for ($i = 0; $i < $times; $i++) {
        $this->info("Hello, $name!");
    }
})->describe('Greet someone multiple times');

Artisan::command('ask:favorite-color', function () {
    $color = $this->ask('What is your favorite color?');
    $this->info("Your favorite color is $color!");
});

Artisan::command('styled-output', function () {
    $this->line('Normal line');
    $this->info('Green info');
    $this->comment('Yellow comment');
    $this->error('Red error');
    $this->warn('Orange warning');
});
