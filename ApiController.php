<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Services\PublicRead;
use App\Services\PublicData;

final class ApiController
{
    public function health(): void
    {
        $dbOk = Database::isAvailable();
        json_response([
            'ok' => $dbOk,
            'database' => $dbOk ? 'connected' : 'unavailable',
            'app' => 'Aarnik Technology PHP',
            'timestamp' => date('c'),
        ], $dbOk ? 200 : 503);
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
        $items = [];
        if (PublicRead::isAvailable()) {
            try {
                $items = PublicRead::fetchAll('SELECT * FROM training_programs WHERE status = "active" ORDER BY sort_order, title');
            } catch (\Throwable) {
                $items = [];
            }
        }
        json_response(['ok' => true, 'count' => count($items), 'data' => $items]);
    }
}
