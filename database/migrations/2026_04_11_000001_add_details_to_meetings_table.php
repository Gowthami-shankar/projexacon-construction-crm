<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('meetings', 'project_id')) {
            Schema::table('meetings', function (Blueprint $table) {
                $table->foreignId('project_id')->after('client_id')->nullable()->constrained('projects')->onDelete('cascade');
            });
        }

        if (!Schema::hasColumn('meetings', 'topic')) {
            Schema::table('meetings', function (Blueprint $table) {
                $table->string('topic')->after('project_id')->nullable();
            });
        }

        if (!Schema::hasColumn('meetings', 'minutes')) {
            Schema::table('meetings', function (Blueprint $table) {
                $table->text('minutes')->after('topic')->nullable();
            });
        }

        if (!Schema::hasColumn('meetings', 'status')) {
            Schema::table('meetings', function (Blueprint $table) {
                $table->string('status')->after('minutes')->default('Scheduled');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('meetings', 'project_id')) {
            Schema::table('meetings', function (Blueprint $table) {
                try {
                    $table->dropForeign(['project_id']);
                } catch (\Throwable $e) {
                }
            });
        }

        $columns = array_values(array_filter([
            Schema::hasColumn('meetings', 'project_id') ? 'project_id' : null,
            Schema::hasColumn('meetings', 'topic') ? 'topic' : null,
            Schema::hasColumn('meetings', 'minutes') ? 'minutes' : null,
            Schema::hasColumn('meetings', 'status') ? 'status' : null,
        ]));

        if ($columns !== []) {
            Schema::table('meetings', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }
};
