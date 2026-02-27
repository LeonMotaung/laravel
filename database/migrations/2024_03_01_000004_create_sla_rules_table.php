<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sla_rules', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('subdivision_id');
            $table->string('priority'); // Low, Medium, High, Critical
            $table->integer('resolution_time_hours'); // e.g. 48 hours
            $table->integer('warning_threshold_hours')->nullable(); // e.g. 12 hours prior
            $table->timestamps();

            $table->foreign('subdivision_id')->references('id')->on('subdivisions')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sla_rules');
    }
};
