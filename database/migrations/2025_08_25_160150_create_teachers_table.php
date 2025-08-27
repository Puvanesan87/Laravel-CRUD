<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up(): void
    {
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->string('full_name'); // Required
            $table->enum('gender', ['male', 'female']); 
            $table->date('dob');
            $table->text('address');
            $table->string('phone_no')->unique()->nullable(); // optional + unique
            $table->string('email')->unique(); // required + unique
            $table->string('subject');
            $table->string('photo')->nullable(); // optional
            $table->integer('age');
            $table->enum('medium', ['tamil', 'english'])->default('tamil')->nullable(); // optional
            $table->enum('status', ['active', 'inactive'])->default('active'); // default active
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};
