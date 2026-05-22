<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('journeys', function (Blueprint $table) {
            $table->id();

            $table->date('travel_date');

            $table->time('departure_time')
                ->nullable();

            $table->time('arrival_time')
                ->nullable();

            $table->foreignId('from_location_id')
                ->constrained('locations')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('to_location_id')
                ->constrained('locations')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->string('transport_type')
                ->nullable();

            $table->string('payment_mode')
                ->nullable();

            $table->decimal('amount', 10, 2)
                ->nullable();

            $table->integer('distance_km')
                ->nullable();

            $table->text('notes')
                ->nullable();

            $table->boolean('counts_arrival_day_as_destination')
                ->default(false);

            $table->timestamps();

            $table->softDeletes();

            $table->index('travel_date');

            $table->index([
                'from_location_id',
                'to_location_id'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('journeys');
    }
};
