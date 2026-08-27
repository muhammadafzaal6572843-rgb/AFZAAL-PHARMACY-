<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('designation')->default('Staff'); // Pharmacist, Cashier, Salesman, Helper, Manager
            $table->string('phone')->nullable();
            $table->string('cnic')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->decimal('salary', 12, 2)->default(0); // Base Monthly Salary
            $table->date('joining_date')->nullable();
            $table->string('status')->default('active'); // active, inactive
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null'); // Optional link to login user account
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
