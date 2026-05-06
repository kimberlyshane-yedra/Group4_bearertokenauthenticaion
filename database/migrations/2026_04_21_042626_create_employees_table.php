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
       Schema::create('employees', function (Blueprint $table) {
        $table->id('employee_id'); // SERIAL PRIMARY KEY
        $table->string('employee_name', 50);
        $table->string('email', 100);
        $table->decimal('salary', 10, 2);
        $table->date('hire_date');
        // Foreign Key link sa departments
        $table->foreignId('department_id')->constrained('departments', 'department_id');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
