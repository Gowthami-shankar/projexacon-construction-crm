<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agreements', function (Blueprint $table) {
            if (!Schema::hasColumn('agreements', 'signed_date')) {
                $table->date('signed_date')->nullable()->after('is_signed');
            }
            if (!Schema::hasColumn('agreements', 'signed_by')) {
                $table->string('signed_by')->nullable()->after('signed_date');
            }
            if (!Schema::hasColumn('agreements', 'description')) {
                $table->text('description')->nullable()->after('title');
            }
        });
    }

    public function down(): void
    {
        Schema::table('agreements', function (Blueprint $table) {
            $table->dropColumnIfExists(['signed_date', 'signed_by', 'description']);
        });
    }
};
