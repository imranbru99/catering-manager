<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0114_cash', function (Blueprint $table) {
            $table->id();
            $table->string('money_title');
            $table->date('due_on')->nullable();
            $table->string('reference_code');
            $table->date('chase_on')->nullable();
            $table->decimal('late_fee', 12, 2)->default(0);
            $table->boolean('approved_flag')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0114_cash');
    }
};
