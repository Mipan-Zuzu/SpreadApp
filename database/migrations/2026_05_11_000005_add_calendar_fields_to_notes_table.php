<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notes', function (Blueprint $table) {
            $table->foreignId('authentication_id')->nullable()->after('id')->constrained('authentications')->nullOnDelete();
            $table->dateTime('scheduled_at')->nullable()->after('body')->index();
            $table->string('color', 30)->default('blue')->after('scheduled_at');
        });
    }

    public function down(): void
    {
        Schema::table('notes', function (Blueprint $table) {
            $table->dropConstrainedForeignId('authentication_id');
            $table->dropColumn(['scheduled_at', 'color']);
        });
    }
};
