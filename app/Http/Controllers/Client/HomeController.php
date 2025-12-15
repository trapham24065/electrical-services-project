<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{

    public function index()
    {
        $services = \App\Models\Service::where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        $projects = \App\Models\Project::where('is_active', true) // Giả sử bạn có cột is_active
        ->orderBy('completion_date', 'desc') // Sắp xếp theo ngày hoàn thành
        ->take(4)
            ->get();

        return view('client.home', compact('services', 'projects'));
    }

}
