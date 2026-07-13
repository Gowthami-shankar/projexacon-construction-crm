<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_updates', function (Blueprint $table) {
            if (!Schema::hasColumn('site_updates', 'approval_status')) {
                $table->string('approval_status')->default('Pending');
            }
            if (!Schema::hasColumn('site_updates', 'remarks')) {
                $table->text('remarks')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('site_updates', function (Blueprint $table) {
            if (Schema::hasColumn('site_updates', 'approval_status')) {
                $table->dropColumn('approval_status');
            }
            if (Schema::hasColumn('site_updates', 'remarks')) {
                $table->dropColumn('remarks');
            }
        });
    }
};
