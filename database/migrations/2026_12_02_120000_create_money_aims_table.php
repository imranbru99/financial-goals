<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('money_aims', function (Blueprint $table) {
            $table->id();
            $table->string('aim');
            $table->decimal('amount', 12, 2)->default(0);
            $table->date('by_date')->nullable();
            $table->string('habit');
            $table->boolean('on_track')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('money_aims');
    }
};
