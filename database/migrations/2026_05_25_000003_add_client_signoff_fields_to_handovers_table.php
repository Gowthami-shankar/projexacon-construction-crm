<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('handovers', function (Blueprint $table) {
            if (!Schema::hasColumn('handovers', 'client_approval_status')) {
                $table->string('client_approval_status')->default('Pending Approval')->after('checklist_items');
            }

            if (!Schema::hasColumn('handovers', 'approved_by')) {
                $table->foreignId('approved_by')->nullable()->after('client_approval_status')->constrained('users')->nullOnDelete();
            }

            if (!Schema::hasColumn('handovers', 'approval_date')) {
                $table->timestamp('approval_date')->nullable()->after('approved_by');
            }

            if (!Schema::hasColumn('handovers', 'client_remarks')) {
                $table->text('client_remarks')->nullable()->after('approval_date');
            }

            if (!Schema::hasColumn('handovers', 'signature_path')) {
                $table->string('signature_path')->nullable()->after('client_remarks');
            }
        });
    }

    public function down(): void
    {
        Schema::table('handovers', function (Blueprint $table) {
            if (Schema::hasColumn('handovers', 'approved_by')) {
                $table->dropConstrainedForeignId('approved_by');
            }

            foreach (['client_approval_status', 'approval_date', 'client_remarks', 'signature_path'] as $column) {
                if (Schema::hasColumn('handovers', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
