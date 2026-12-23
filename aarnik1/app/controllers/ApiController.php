<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Services\PublicData;

final class ApiController
{
    public function health(): void
    {
        $dbOk = Database::isAvailable();
        json_response([
            'ok' => true,
            'database' => $dbOk ? 'connected' : 'unavailable_using_fallback',
            'data_mode' => $dbOk ? 'live_mysql' : 'readonly_fallback',
            'app' => 'Aarnik Technology PHP',
            'timestamp' => date('c'),
        ], $dbOk ? 200 : 200);
    }

    public function services(): void
    {
        $services = PublicData::services(true);
        json_response(['ok' => true, 'count' => count($services), 'data' => $services]);
    }

    public function internships(): void
    {
        $items = PublicData::internships();
        json_response(['ok' => true, 'count' => count($items), 'data' => $items]);
    }

    public function trainingCourses(): void
    {
        $items = PublicData::trainingPrograms();
        json_response(['ok' => true, 'count' => count($items), 'data' => $items]);
    }
}
