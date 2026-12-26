<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;

class DashboardController extends Controller
{
    public function __construct(protected DashboardService $service) {}

    public function index()
    {
        $overview = $this->service->getOverview();

        return $this->success($overview, 'Dashboard overview retrieved.');
    }
}