<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id(); // Internal DB ID
            $table->string('student_id')->unique(); // School ID (e.g., 231002064)
            $table->string('name');
            $table->string('block'); // e.g., "A"
            $table->string('attendance_status')->default('Present'); 
            $table->date('attendance_date')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('students');
    }
};