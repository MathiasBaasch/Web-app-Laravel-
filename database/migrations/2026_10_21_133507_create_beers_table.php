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
        Schema::create('beers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('average_rating', 3, 2)->nullable();
            $table->decimal('alc_percent', 4, 2);
            $table->string('country');
            $table->enum('type', [
                'Pilsner',
                'Lager',
                'IPA',
                'Stout',
                'Ale',
                'Other',
            ]);
            $table->enum('pitching_type', [
                'Bottomfermented',
                'Topfermented',
                'Spontaneouslyfermented',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('beers');
    }
};
