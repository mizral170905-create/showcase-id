<?php

require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

Illuminate\Support\Facades\Schema::dropIfExists('comments');
Illuminate\Support\Facades\Schema::dropIfExists('likes');
Illuminate\Support\Facades\Schema::dropIfExists('works');

echo "Dropped leftover tables\n";
