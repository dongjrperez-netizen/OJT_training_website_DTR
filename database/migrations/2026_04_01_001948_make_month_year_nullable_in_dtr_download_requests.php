<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dtr_download_requests', function (Blueprint $table) {
            $table->unsignedTinyInteger('month')->nullable()->change();
            $table->unsignedSmallInteger('year')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('dtr_download_requests', function (Blueprint $table) {
            $table->unsignedTinyInteger('month')->nullable(false)->change();
            $table->unsignedSmallInteger('year')->nullable(false)->change();
        });
    }
};
