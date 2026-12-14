<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->string('module')->nullable()->after('action');
            $table->text('description')->nullable()->after('module');

            $table->string('ip_address')
                ->nullable()
                ->after('description');

            $table->text('user_agent')
                ->nullable()
                ->after('ip_address');

            $table->json('old_values')
                ->nullable()
                ->after('user_agent');

            $table->json('new_values')
                ->nullable()
                ->after('old_values');
        });
    }

    public function down(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropColumn([
                'module',
                'description',
                'ip_address',
                'user_agent',
                'old_values',
                'new_values',
            ]);
        });
    }
};