<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Project;
use App\Models\Subscriber;
use Illuminate\Http\Request;

class DashboardController extends Controller
{

    public function index()
    {
        // 1. Thống kê số lượng
        $totalServices = Service::count();
        $totalProjects = Project::count();
        $totalSubscribers = Subscriber::count();

        // 2. Lấy dữ liệu mới nhất
        // Lấy 5 dự án mới nhất
        $recentProjects = Project::latest()->take(5)->get();

        // Lấy 5 người đăng ký mới nhất
        $recentSubscribers = Subscriber::latest()->take(5)->get();

        return view(
            'admin.dashboard',
            compact(
                'totalServices',
                'totalProjects',
                'totalSubscribers',
                'recentProjects',
                'recentSubscribers'
            )
        );
    }

}
