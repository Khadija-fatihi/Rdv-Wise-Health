<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('symptoms', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // اسم العرض
            $table->timestamps();
        });

        // Pivot table للأمراض و الأعراض
        Schema::create('disease_symptom', function (Blueprint $table) {
            $table->id();
            $table->foreignId('disease_id')->constrained('diseases')->onDelete('cascade');
            $table->foreignId('symptom_id')->constrained('symptoms')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('disease_symptom');
        Schema::dropIfExists('symptoms');
    }
};