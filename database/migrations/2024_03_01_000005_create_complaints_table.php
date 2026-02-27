<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('complaints', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('reference_number')->unique();
            $table->uuid('citizen_id')->nullable(); // Can be null if captured by clerk for unregistered
            $table->uuid('clerk_id')->nullable(); // Null if self-submitted
            
            $table->uuid('department_id');
            $table->uuid('subdivision_id')->nullable();
            
            $table->string('title');
            $table->text('description');
            
            $table->string('status')->default('Pending'); // Pending, Assigned, In Progress, Resolved, Closed, Rejected
            $table->string('priority')->default('Low'); // Low, Medium, High, Critical
            
            $table->uuid('assigned_to')->nullable(); // User ID of the officer
            
            $table->dateTime('eta')->nullable();
            $table->dateTime('sla_breach_at')->nullable();
            $table->string('sla_status')->default('on-track'); // on-track, approaching, breached
            
            $table->string('closure_reason')->nullable();
            $table->dateTime('resolved_at')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('citizen_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('clerk_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('department_id')->references('id')->on('departments')->onDelete('cascade');
            $table->foreign('subdivision_id')->references('id')->on('subdivisions')->onDelete('set null');
            $table->foreign('assigned_to')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
