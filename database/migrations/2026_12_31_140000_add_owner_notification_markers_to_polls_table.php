<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('polls', function (Blueprint $table) {
            $table->timestamp('end_notification_sent_at')->nullable()->after('closes_at');
            $table->timestamp('post_reminder_sent_at')->nullable()->after('end_notification_sent_at');
        });

        // Bereits beendete Umfragen als erledigt markieren, damit beim ersten Lauf keine Altlasten verschickt werden.
        DB::table('polls')->where('closes_at', '<=', now())->update(['end_notification_sent_at' => now()]);
        DB::table('polls')->where('closes_at', '<=', now()->subWeek())->update(['post_reminder_sent_at' => now()]);
    }

    public function down(): void
    {
        Schema::table('polls', function (Blueprint $table) {
            $table->dropColumn(['end_notification_sent_at', 'post_reminder_sent_at']);
        });
    }
};
