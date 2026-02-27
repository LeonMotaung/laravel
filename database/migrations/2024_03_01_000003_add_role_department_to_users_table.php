<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->uuid('id')->change();
            
            // RBAC Enums / Strings
            $table->string('role')->default('citizen'); 
            // Roles: super_admin, department_admin, supervisor, officer, clerk, auditor, citizen
            
            // Scope
            $table->uuid('department_id')->nullable();
            $table->uuid('subdivision_id')->nullable();

            $table->boolean('is_active')->default(true);
            $table->softDeletes();

            $table->foreign('department_id')->references('id')->on('departments')->onDelete('set null');
            $table->foreign('subdivision_id')->references('id')->on('subdivisions')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
            $table->dropForeign(['subdivision_id']);
            $table->dropColumn(['role', 'department_id', 'subdivision_id', 'is_active', 'deleted_at']);
            // Changing ID back is complex depending on DB, ignoring for simple down
        });
    }
};
