<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('timeline_bars', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->date('start_on')->nullable();
            $table->date('end_on')->nullable();
            $table->boolean('slipped')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('timeline_bars');
    }
};
