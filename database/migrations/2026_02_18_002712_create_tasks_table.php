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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->string('task');
            $table->longtext('description')->nullable();
            $table->foreignId('assign_to_user')->nullable()->constrained('trainees')->onDelete('cascade');
            $table->foreignId('assign_by_user')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('priority');
            $table->date('deadline')->nullable();
            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
