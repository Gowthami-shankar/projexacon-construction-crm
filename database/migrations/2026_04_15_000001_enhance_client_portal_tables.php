<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('clients', 'user_id')) {
            Schema::table('clients', function (Blueprint $table) {
                $table->foreignId('user_id')->nullable()->unique()->after('id')->constrained('users')->nullOnDelete();
            });
        }

        if (!Schema::hasColumn('clients', 'company_name')) {
            Schema::table('clients', function (Blueprint $table) {
                $table->string('company_name')->nullable()->after('name');
            });
        }

        if (!Schema::hasColumn('clients', 'portal_access_status')) {
            Schema::table('clients', function (Blueprint $table) {
                $table->string('portal_access_status')->default('Active')->after('address');
            });
        }

        if (!Schema::hasColumn('projects', 'last_client_update_at')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->timestamp('last_client_update_at')->nullable()->after('status');
            });
        }

        if (!Schema::hasColumn('projects', 'document_path')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->string('document_path')->nullable()->after('description');
            });
        }

        if (!Schema::hasColumn('agreements', 'title')) {
            Schema::table('agreements', function (Blueprint $table) {
                $table->string('title')->nullable()->after('project_id');
            });
        }

        if (!Schema::hasColumn('agreements', 'is_signed')) {
            Schema::table('agreements', function (Blueprint $table) {
                $table->boolean('is_signed')->default(false)->after('status');
            });
        }

        if (!Schema::hasColumn('agreements', 'file_path')) {
            Schema::table('agreements', function (Blueprint $table) {
                $table->string('file_path')->nullable()->after('document');
            });
        }

        if (!Schema::hasColumn('invoices', 'invoice_number')) {
            Schema::table('invoices', function (Blueprint $table) {
                $table->string('invoice_number')->nullable()->after('id');
            });
        }

        if (!Schema::hasColumn('invoices', 'due_date')) {
            Schema::table('invoices', function (Blueprint $table) {
                $table->date('due_date')->nullable()->after('invoice_date');
            });
        }

        if (!Schema::hasColumn('invoices', 'file_path')) {
            Schema::table('invoices', function (Blueprint $table) {
                $table->string('file_path')->nullable()->after('due_date');
            });
        }

        if (!Schema::hasColumn('handovers', 'checklist_status')) {
            Schema::table('handovers', function (Blueprint $table) {
                $table->string('checklist_status')->default('Pending')->after('handover_date');
            });
        }

        if (!Schema::hasColumn('handovers', 'certificate_issued')) {
            Schema::table('handovers', function (Blueprint $table) {
                $table->boolean('certificate_issued')->default(false)->after('checklist_status');
            });
        }

        if (!Schema::hasColumn('handovers', 'completion_summary')) {
            Schema::table('handovers', function (Blueprint $table) {
                $table->text('completion_summary')->nullable()->after('certificate_issued');
            });
        }

        if (!Schema::hasColumn('handovers', 'final_document_path')) {
            Schema::table('handovers', function (Blueprint $table) {
                $table->string('final_document_path')->nullable()->after('completion_summary');
            });
        }

        if (!Schema::hasColumn('handovers', 'checklist_items')) {
            Schema::table('handovers', function (Blueprint $table) {
                $table->text('checklist_items')->nullable()->after('final_document_path');
            });
        }

        if (!Schema::hasTable('project_documents')) {
            Schema::create('project_documents', function (Blueprint $table) {
                $table->id();
                $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
                $table->string('title');
                $table->string('document_type')->nullable();
                $table->string('file_path')->nullable();
                $table->date('uploaded_on')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('project_documents');

        Schema::table('handovers', function (Blueprint $table) {
            $table->dropColumn([
                'checklist_status',
                'certificate_issued',
                'completion_summary',
                'final_document_path',
                'checklist_items',
            ]);
        });

        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn(['invoice_number', 'due_date', 'file_path']);
        });

        Schema::table('agreements', function (Blueprint $table) {
            $table->dropColumn(['title', 'is_signed', 'file_path']);
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['last_client_update_at', 'document_path']);
        });

        Schema::table('clients', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn(['user_id', 'company_name', 'portal_access_status']);
        });
    }
};
