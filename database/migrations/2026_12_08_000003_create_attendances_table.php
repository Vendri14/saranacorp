<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->date('attendance_date');
            $table->time('clock_in_time');
            $table->time('clock_out_time')->nullable();
            $table->timestamps();

            
            
            $table->unique(['employee_id', 'attendance_date'], 'attendances_employee_date_unique');

            $table->index(['attendance_date', 'clock_out_time']);
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
