<?php

require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

Illuminate\Support\Facades\Schema::dropIfExists('comments');
Illuminate\Support\Facades\Schema::dropIfExists('likes');
Illuminate\Support\Facades\Schema::dropIfExists('works');

Illuminate\Support\Facades\DB::table('migrations')
    ->where('migration', 'like', '2026_12_06_06460%')
    ->delete();

echo "Dropped leftover tables and migration records\n";
