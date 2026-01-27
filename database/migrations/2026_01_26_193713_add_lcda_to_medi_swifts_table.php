<?php

use App\Models\Lcda;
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
        Schema::table('medi_swifts', function (Blueprint $table) {
            $table->foreignIdFor(Lcda::class)->after('city_id')->default(1)->constrained()->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('medi_swifts', function (Blueprint $table) {
            //
        });
    }
};
