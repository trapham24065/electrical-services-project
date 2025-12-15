<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{

    public function index()
    {
        $services = Service::where('is_active', true)
            ->orderBy('created_at', 'desc') // Hoặc order_column
            ->paginate(6); // Chỉ lấy 6 cái mỗi trang

        return view('client.services.index', compact('services'));
    }

    public function show($id)
    {
        // 1. Lấy dịch vụ hiện tại
        $service = Service::findOrFail($id);

        // 2. Lấy danh sách các dịch vụ khác (để hiện ở Sidebar)
        $otherServices = Service::where('id', '!=', $id)
            ->where('is_active', true)
            ->limit(5)
            ->get();

        return view('client.services.show', compact('service', 'otherServices'));
    }

}
