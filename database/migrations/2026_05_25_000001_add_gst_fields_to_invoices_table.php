<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            if (!Schema::hasColumn('invoices', 'subtotal')) {
                $table->decimal('subtotal', 15, 2)->nullable()->after('invoice_number');
            }

            if (!Schema::hasColumn('invoices', 'gst_percentage')) {
                $table->decimal('gst_percentage', 5, 2)->default(0)->after('subtotal');
            }

            if (!Schema::hasColumn('invoices', 'gst_amount')) {
                $table->decimal('gst_amount', 15, 2)->default(0)->after('gst_percentage');
            }

            if (!Schema::hasColumn('invoices', 'final_total_amount')) {
                $table->decimal('final_total_amount', 15, 2)->nullable()->after('gst_amount');
            }
        });

        DB::table('invoices')->whereNull('subtotal')->update([
            'subtotal' => DB::raw('amount'),
            'final_total_amount' => DB::raw('amount'),
        ]);
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            foreach (['subtotal', 'gst_percentage', 'gst_amount', 'final_total_amount'] as $column) {
                if (Schema::hasColumn('invoices', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
