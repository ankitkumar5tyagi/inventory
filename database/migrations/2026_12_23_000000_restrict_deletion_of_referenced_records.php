<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const FOREIGN_KEYS = [
        'parties' => [
            'party_group_id' => ['party_groups', 'cascade'],
        ],
        'voucher_entries' => [
            'party_id' => ['parties', 'cascade'],
            'authorized_by_user_id' => ['users', 'null'],
            'project_id' => ['projects', 'null'],
        ],
        'voucher_items' => [
            'voucher_entry_id' => ['voucher_entries', 'cascade'],
            'received_by_user_id' => ['users', 'null'],
        ],
        'bom_items' => [
            'bom_id' => ['boms', 'cascade'],
        ],
        'items' => [
            'main_supplier_id' => ['parties', 'null'],
        ],
    ];

    public function up(): void
    {
        foreach (self::FOREIGN_KEYS as $tableName => $foreignKeys) {
            Schema::table($tableName, function (Blueprint $table) use ($foreignKeys) {
                foreach (array_keys($foreignKeys) as $column) {
                    $table->dropForeign([$column]);
                }
            });

            Schema::table($tableName, function (Blueprint $table) use ($foreignKeys) {
                foreach ($foreignKeys as $column => [$referencedTable]) {
                    $table->foreign($column)
                        ->references('id')
                        ->on($referencedTable)
                        ->restrictOnDelete();
                }
            });
        }
    }

    public function down(): void
    {
        foreach (self::FOREIGN_KEYS as $tableName => $foreignKeys) {
            Schema::table($tableName, function (Blueprint $table) use ($foreignKeys) {
                foreach (array_keys($foreignKeys) as $column) {
                    $table->dropForeign([$column]);
                }
            });

            Schema::table($tableName, function (Blueprint $table) use ($foreignKeys) {
                foreach ($foreignKeys as $column => [$referencedTable, $deleteAction]) {
                    $foreignKey = $table->foreign($column)->references('id')->on($referencedTable);
                    if ($deleteAction === 'cascade') {
                        $foreignKey->cascadeOnDelete();
                    } else {
                        $foreignKey->nullOnDelete();
                    }
                }
            });
        }
    }
};
