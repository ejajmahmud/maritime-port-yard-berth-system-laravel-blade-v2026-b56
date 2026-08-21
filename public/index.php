<?php
declare(strict_types=1);

header('Content-Type: application/json');
echo json_encode([
    'app' => 'maritime-port-yard-berth-system-laravel-blade-v2026-b56',
    'category' => 'Maritime Port Container Yard & Berth Scheduling System',
    'tech' => 'PHP 8.3 / Laravel 11 & Blade Dynamic Template Engine',
    'source' => 'Codeberg Web Systems (codeberg.org/laravel-blade-core/enterprise)',
    'status' => 'OPERATIONAL',
    'timestamp' => time()
]);
