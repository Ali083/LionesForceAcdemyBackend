<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseBuy;
use App\Models\User;
use Illuminate\Http\Request;

class StaticController extends Controller
{
    public function index()
    {
        // Total counts
        $userCount = User::count();
        $courseCount = Course::count();
        $totalSaleCount = CourseBuy::count();

        // Sales within specific timeframes
        $todaySaleCount = CourseBuy::whereDate('created_at', today())->count();
        $yesterdaySaleCount = CourseBuy::whereDate('created_at', today()->subDay())->count();
        $thisMonthSaleCount = CourseBuy::whereMonth('created_at', now()->month)->count();
        $lastMonthSaleCount = CourseBuy::whereMonth('created_at', now()->subMonth()->month)->count();

        // Return all statistics in a single object
        $data = [
            'total_user' => $userCount,
            'total_course' => $courseCount,
            'total_sale' => $totalSaleCount,
            'today_sale' => $todaySaleCount,
            'yesterday_sale' => $yesterdaySaleCount,
            'this_month_sale' => $thisMonthSaleCount,
            'last_month_sale' => $lastMonthSaleCount,
        ];

        return apiResponse(true, "All Statistics", $data, 200);
    }



}
