<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('satisfaction_responses')) {
            return;
        }

        if (Schema::hasIndex('satisfaction_responses', ['visitor_session_id', 'prototype_case_id'], 'unique')) {
            return;
        }

        Schema::table('satisfaction_responses', function (Blueprint $table) {
            $table->unique(
                ['visitor_session_id', 'prototype_case_id'],
                'sat_resp_session_case_uq',
            );
        });
    }

    public function down(): void
    {
        if (Schema::hasIndex('satisfaction_responses', 'sat_resp_session_case_uq')) {
            Schema::table('satisfaction_responses', function (Blueprint $table) {
                $table->dropUnique('sat_resp_session_case_uq');
            });
        }
    }
};
