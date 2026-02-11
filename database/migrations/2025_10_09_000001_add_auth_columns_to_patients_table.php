<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patients', function (Blueprint $table): void {
            if (! Schema::hasColumn('patients', 'email')) {
                $table->string('email')->nullable()->unique()->after('fiscal_code');
            }

            if (! Schema::hasColumn('patients', 'email_verified_at')) {
                $table->timestamp('email_verified_at')->nullable()->after('email');
            }

            if (! Schema::hasColumn('patients', 'password')) {
                $table->string('password')->nullable()->after('email_verified_at');
            }

            if (! Schema::hasColumn('patients', 'remember_token')) {
                $table->rememberToken()->after('password');
            }
        });
    }

    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table): void {
            if (Schema::hasColumn('patients', 'remember_token')) {
                $table->dropColumn('remember_token');
            }

            if (Schema::hasColumn('patients', 'password')) {
                $table->dropColumn('password');
            }

            if (Schema::hasColumn('patients', 'email_verified_at')) {
                $table->dropColumn('email_verified_at');
            }

            if (Schema::hasColumn('patients', 'email')) {
                $table->dropColumn('email');
            }
        });
    }
};
