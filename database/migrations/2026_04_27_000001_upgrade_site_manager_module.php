<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('materials') && !Schema::hasTable('material_usages')) {
            Schema::rename('materials', 'material_usages');
        }

        if (Schema::hasTable('site_updates')) {
            Schema::table('site_updates', function (Blueprint $table) {
                if (!Schema::hasColumn('site_updates', 'engineer_id')) {
                    $table->foreignId('engineer_id')->nullable()->after('project_id')->constrained('users')->nullOnDelete();
                }
            });
        }

        if (Schema::hasTable('material_usages')) {
            Schema::table('material_usages', function (Blueprint $table) {
                if (!Schema::hasColumn('material_usages', 'user_id')) {
                    $table->foreignId('user_id')->nullable()->after('project_id')->constrained('users')->nullOnDelete();
                }
            });
        }

        if (Schema::hasTable('issues')) {
            Schema::table('issues', function (Blueprint $table) {
                if (!Schema::hasColumn('issues', 'engineer_id')) {
                    $table->foreignId('engineer_id')->nullable()->after('project_id')->constrained('users')->nullOnDelete();
                }

                if (!Schema::hasColumn('issues', 'issue_date')) {
                    $table->date('issue_date')->nullable()->after('status');
                }
            });
        }

        if (!Schema::hasTable('progress_updates')) {
            Schema::create('progress_updates', function (Blueprint $table) {
                $table->id();
                $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
                $table->foreignId('engineer_id')->nullable()->constrained('users')->nullOnDelete();
                $table->unsignedTinyInteger('progress');
                $table->text('remarks')->nullable();
                $table->date('progress_date');
                $table->timestamps();
            });
        }

        if (Schema::hasColumn('site_updates', 'engineer') && Schema::hasColumn('site_updates', 'engineer_id')) {
            $users = DB::table('users')->select('id', 'name')->get()->keyBy('name');
            foreach (DB::table('site_updates')->whereNull('engineer_id')->get() as $update) {
                $user = $users->get($update->engineer);
                if ($user) {
                    DB::table('site_updates')->where('id', $update->id)->update(['engineer_id' => $user->id]);
                }
            }
        }

        if (Schema::hasColumn('material_usages', 'used_by') && Schema::hasColumn('material_usages', 'user_id')) {
            $users = DB::table('users')->select('id', 'name')->get()->keyBy('name');
            foreach (DB::table('material_usages')->whereNull('user_id')->get() as $materialUsage) {
                $user = $users->get($materialUsage->used_by);
                if ($user) {
                    DB::table('material_usages')->where('id', $materialUsage->id)->update(['user_id' => $user->id]);
                }
            }
        }

        if (Schema::hasColumn('issues', 'reported_by') && Schema::hasColumn('issues', 'engineer_id')) {
            $users = DB::table('users')->select('id', 'name')->get()->keyBy('name');
            foreach (DB::table('issues')->whereNull('engineer_id')->get() as $issue) {
                $user = $users->get($issue->reported_by);
                $payload = [];

                if ($user) {
                    $payload['engineer_id'] = $user->id;
                }

                if (!$issue->issue_date && $issue->created_at) {
                    $payload['issue_date'] = date('Y-m-d', strtotime($issue->created_at));
                }

                if ($payload) {
                    DB::table('issues')->where('id', $issue->id)->update($payload);
                }
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('progress_updates')) {
            Schema::dropIfExists('progress_updates');
        }

        if (Schema::hasTable('issues')) {
            Schema::table('issues', function (Blueprint $table) {
                if (Schema::hasColumn('issues', 'engineer_id')) {
                    $table->dropConstrainedForeignId('engineer_id');
                }

                if (Schema::hasColumn('issues', 'issue_date')) {
                    $table->dropColumn('issue_date');
                }
            });
        }

        if (Schema::hasTable('material_usages')) {
            Schema::table('material_usages', function (Blueprint $table) {
                if (Schema::hasColumn('material_usages', 'user_id')) {
                    $table->dropConstrainedForeignId('user_id');
                }
            });
        }

        if (Schema::hasTable('site_updates')) {
            Schema::table('site_updates', function (Blueprint $table) {
                if (Schema::hasColumn('site_updates', 'engineer_id')) {
                    $table->dropConstrainedForeignId('engineer_id');
                }
            });
        }

        if (Schema::hasTable('material_usages') && !Schema::hasTable('materials')) {
            Schema::rename('material_usages', 'materials');
        }
    }
};
