<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\WellnessArticle;
use App\Models\WellnessService;
use App\Models\ServiceBooking;

class DashboardController extends Controller
{
    public function index()
    {
        return response()->json([
            'status' => true,
            'data' => [
                'total_users'    => User::count(),
                'total_articles' => WellnessArticle::count(),
                'total_services' => WellnessService::count(),
                'total_bookings' => ServiceBooking::count(),
            ]
        ]);
    }
}
