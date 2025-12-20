<?php

declare(strict_types=1);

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
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('facility_id')->nullable()->constrained('facilities')->restrictOnDelete();
            $table->string('role', 20)->default('learner');
            $table->string('login_id', 64)->nullable();
            $table->string('learner_code', 32)->nullable();
            $table->boolean('is_active')->default(true);
            $table->datetime('last_login_at')->nullable();
            
            // Constraints and indexes
            $table->unique(['facility_id', 'login_id']);
            $table->index(['facility_id', 'role', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['facility_id', 'login_id']);
            $table->dropIndex(['facility_id', 'role', 'is_active']);
            $table->dropForeign(['facility_id']);
            $table->dropColumn([
                'facility_id',
                'role',
                'login_id',
                'learner_code',
                'is_active',
                'last_login_at',
            ]);
        });
    }
};

