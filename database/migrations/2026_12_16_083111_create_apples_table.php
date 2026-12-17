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
        Schema::create('apples', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('color');
            $table->dateTime('grow_up');
            $table->dateTime('fall')->nullable()->default(null);
            $table->float('eat_percent', 2);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('apples');
    }
};
