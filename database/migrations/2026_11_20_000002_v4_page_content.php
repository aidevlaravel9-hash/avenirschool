<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** v4: Page master "description" + Terms & Conditions / Privacy Policy rows. Same as database/sql/v4_update.sql */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('page_metas', 'description')) {
            Schema::table('page_metas', function (Blueprint $table) {
                $table->longText('description')->nullable()->after('page_name');
            });
        }

        $now = now();
        foreach ([['terms-and-conditions', 'Terms & Conditions', 29], ['privacy-policy', 'Privacy Policy', 30]] as [$key, $name, $order]) {
            DB::table('page_metas')->insertOrIgnore([
                'page_key' => $key, 'page_name' => $name, 'sort_order' => $order,
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        DB::table('page_metas')->whereIn('page_key', ['terms-and-conditions', 'privacy-policy'])->delete();

        if (Schema::hasColumn('page_metas', 'description')) {
            Schema::table('page_metas', fn (Blueprint $table) => $table->dropColumn('description'));
        }
    }
};
