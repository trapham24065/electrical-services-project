<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{

    // Hiển thị danh sách dự án
    public function index()
    {
        // Lấy danh sách dự án, sắp xếp mới nhất, phân trang 6 cái/trang
        $projects = Project::where('is_active', true)
            ->orderBy('completion_date', 'desc')
            ->paginate(6);

        return view('client.projects.index', compact('projects'));
    }

    // Hiển thị chi tiết 1 dự án
    public function show($id)
    {
        $project = Project::where('is_active', true)->findOrFail($id);

        // Lấy thêm các dự án khác để gợi ý ở sidebar hoặc bên dưới (tùy chọn)
        $relatedProjects = Project::where('is_active', true)
            ->where('id', '!=', $id)
            ->take(3)
            ->get();

        return view('client.projects.show', compact('project', 'relatedProjects'));
    }

}
