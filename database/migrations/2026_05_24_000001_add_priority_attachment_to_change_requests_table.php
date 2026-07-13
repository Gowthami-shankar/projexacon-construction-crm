<?php

use App\Models\ChangeRequest;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('change_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('change_requests', 'priority')) {
                $table->string('priority')->default('Medium')->after('description');
            }

            if (!Schema::hasColumn('change_requests', 'attachment_path')) {
                $table->string('attachment_path')->nullable()->after('priority');
            }
        });
    }

    public function down(): void
    {
        Schema::table('change_requests', function (Blueprint $table) {
            if (Schema::hasColumn('change_requests', 'attachment_path')) {
                $table->dropColumn('attachment_path');
            }

            if (Schema::hasColumn('change_requests', 'priority')) {
                $table->dropColumn('priority');
            }
        });
    }
};
