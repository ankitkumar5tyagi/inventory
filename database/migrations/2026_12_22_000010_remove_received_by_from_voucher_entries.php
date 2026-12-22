<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('voucher_entries', function (Blueprint $table) {
            $table->dropForeign(['received_by_user_id']);
            $table->dropColumn('received_by_user_id');
        });
    }

    public function down(): void
    {
        Schema::table('voucher_entries', function (Blueprint $table) {
            $table->foreignId('received_by_user_id')->nullable()->constrained('users')->nullOnDelete();
        });
    }
};
