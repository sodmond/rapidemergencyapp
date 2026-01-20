<?php

use App\Models\City;
use App\Models\State;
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
        Schema::create('medi_swifts', function (Blueprint $table) {
            $table->id();
            $table->string('hospital_name');
            $table->bigInteger('emergency_phone');
            $table->string('hospital_email')->nullable();
            $table->string('team_name');
            $table->bigInteger('team_phone')->nullable();
            $table->foreignIdFor(State::class)->constrained()->restrictOnDelete();
            $table->foreignIdFor(City::class)->constrained()->restrictOnDelete();
            $table->string('address');
            $table->string('agreement')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medi_swifts');
    }
};
