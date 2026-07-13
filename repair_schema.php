<?php
include 'vendor/autoload.php';
$app = include_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle($request = Illuminate\Http\Request::capture());

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

try {
    echo "Checking meetings table...\n";
    if (!Schema::hasColumn('meetings', 'project_id')) {
        echo "Adding project_id column...\n";
        DB::statement('ALTER TABLE meetings ADD COLUMN project_id BIGINT UNSIGNED NULL AFTER client_id');
        DB::statement('ALTER TABLE meetings ADD CONSTRAINT meetings_project_id_foreign FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE');
    }
    if (!Schema::hasColumn('meetings', 'topic')) {
        echo "Adding topic column...\n";
        DB::statement('ALTER TABLE meetings ADD COLUMN topic VARCHAR(255) NULL AFTER project_id');
    }
    if (!Schema::hasColumn('meetings', 'minutes')) {
        echo "Adding minutes column...\n";
        DB::statement('ALTER TABLE meetings ADD COLUMN minutes TEXT NULL AFTER topic');
    }
    if (!Schema::hasColumn('meetings', 'status')) {
        echo "Adding status column...\n";
        DB::statement('ALTER TABLE meetings ADD COLUMN status VARCHAR(255) DEFAULT "Scheduled" AFTER minutes');
    }
    echo "Schema repair complete!\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
