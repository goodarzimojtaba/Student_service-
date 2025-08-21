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
        Schema::create('payment_stus', function (Blueprint $table) {
            $table->id();
            $table->foreignid('student_id')->constrained()->onDelete('Cascade');
            $table->string('darkhast')->nullable();
            $table->string('transaction_id')->nullable();
            $table->biginteger('price');
            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_stus');
    }
};
