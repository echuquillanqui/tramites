<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('satisfaction_responses', 'family_help')) {
            Schema::table('satisfaction_responses', function (Blueprint $table) {
                $table->boolean('family_help')->nullable()->after('age');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('satisfaction_responses', 'family_help')) {
            Schema::table('satisfaction_responses', function (Blueprint $table) {
                $table->dropColumn('family_help');
            });
        }
    }
};
