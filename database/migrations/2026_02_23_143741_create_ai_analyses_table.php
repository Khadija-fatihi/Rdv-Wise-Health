<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('ai_analyses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('users')->onDelete('cascade');
            $table->text('symptoms');
            $table->string('result'); // disease name
            $table->string('suggested_specialty');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ai_analyses');
    }
};