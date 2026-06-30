<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['pengguna', 'pelapors', 'admins'] as $table) {
            if (Schema::hasTable($table)) {
                Schema::table($table, function (Blueprint $blueprint) use ($table) {
                    if (Schema::hasColumn($table, 'email')) {
                        $blueprint->dropColumn('email');
                    }
                    if ($table === 'pengguna' && Schema::hasColumn($table, 'email_verified_at')) {
                        $blueprint->dropColumn('email_verified_at');
                    }
                });
            }
        }

        if (Schema::hasTable('password_reset_tokens')) {
            Schema::dropIfExists('password_reset_tokens');
        }

        if (Schema::hasTable('users')) {
            Schema::dropIfExists('users');
        }
    }

    public function down(): void
    {
        // Intentionally left blank: restoring email-based auth would require a broader data migration.
    }
};
