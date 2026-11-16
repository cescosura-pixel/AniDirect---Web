<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Guard so we never create a duplicate column.
            if (! Schema::hasColumn('users', 'role')) {
                // Safe default: every new account is a non-privileged role.
                $table->string('role', 20)->default('buyer');
            }

            if (! Schema::hasColumn('users', 'organization')) {
                $table->string('organization')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'role')) {
                $table->dropColumn('role');
            }

            if (Schema::hasColumn('users', 'organization')) {
                $table->dropColumn('organization');
            }
        });
    }
};
