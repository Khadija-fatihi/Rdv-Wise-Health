<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('doctor_availabilities', function (Blueprint $table) {
            $table->id();

            // العلاقة مع الطبيب
            $table->foreignId('doctor_id')
                  ->constrained('users') // إلا عندك table doctors خاص، بدلي 'users' بـ 'doctors'
                  ->onDelete('cascade');

            $table->string('day');       // monday, tuesday...
            $table->time('start_time');  // بداية الخدمة
            $table->time('end_time');    // نهاية الخدمة

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('doctor_availabilities');
    }
};