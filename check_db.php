<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

use Illuminate\Support\Facades\Schema;
if (Schema::hasColumn('agreements', 'agreement_type')) {
    echo "COLUMNS_EXIST";
} else {
    echo "COLUMNS_MISSING";
}
