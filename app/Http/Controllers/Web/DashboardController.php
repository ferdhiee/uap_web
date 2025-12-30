<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\WellnessArticle;
use App\Models\WellnessService;
use App\Models\ServiceBooking;

class DashboardController extends Controller
{
    public function index()
    {
        $articlesCount = WellnessArticle::count();
        $servicesCount = WellnessService::count();
        $bookingsCount = ServiceBooking::count();
        $usersCount = \App\Models\User::count();

        $recentArticles = WellnessArticle::latest()->take(5)->get();
        $recentServices = WellnessService::latest()->take(5)->get();

        return view('dashboard.index', compact('articlesCount', 'servicesCount', 'bookingsCount', 'usersCount', 'recentArticles', 'recentServices'));
    }
}