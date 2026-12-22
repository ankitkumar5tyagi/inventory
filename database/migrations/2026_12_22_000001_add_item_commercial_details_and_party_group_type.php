<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('party_groups', function (Blueprint $table) {
            $table->string('type')->nullable();
        });

        Schema::table('items', function (Blueprint $table) {
            $table->decimal('sales_price', 10, 2)->nullable();
            $table->date('physical_stock_verified_on')->nullable();
            $table->decimal('gst_rate', 5, 2)->nullable();
            $table->string('hsn_number', 20)->nullable();
            $table->foreignId('main_supplier_id')->nullable()->constrained('parties')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('main_supplier_id');
            $table->dropColumn([
                'sales_price',
                'physical_stock_verified_on',
                'gst_rate',
                'hsn_number',
            ]);
        });

        Schema::table('party_groups', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }
};
