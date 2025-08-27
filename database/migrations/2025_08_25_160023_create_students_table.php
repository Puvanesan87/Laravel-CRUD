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
            $table->string('full_name'); // Required
            $table->enum('gender', ['male', 'female']);
            $table->date('dob');
            $table->string('grade');
            $table->integer('age');
            $table->string('photo')->nullable(); // optional
            $table->text('address');
            $table->string('phone_no')->unique()->nullable(); // optional + unique
            $table->string('email')->unique(); // required + unique
            $table->enum('medium', ['tamil', 'english'])->nullable(); // optional
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
