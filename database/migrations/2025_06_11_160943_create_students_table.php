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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('paye_reshte')->nullable();
            $table->string('birth_date')->nullable();
             $table->string('code_melli')->nullable();
             $table->string('father_name')->nullable();
            $table->string('fullname')->nullable();
            $table->string('mobile');
             $table->string('role')->default('student');
             $table->string('price')->default('78500');
              $table->string('darkhast');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
