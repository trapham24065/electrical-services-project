<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SubscriberController extends Controller
{

    public function index()
    {
        $subscribers = Subscriber::orderBy('created_at', 'desc')->paginate(10);

        return view('admin.subscribers.index', compact('subscribers'));
    }

    public function destroy($id)
    {
        Subscriber::findOrFail($id)->delete();
        return back()->with('success', 'Đã xóa email thành công.');
    }

    public function export()
    {
        $fileName = 'danh-sach-email-'.date('d-m-Y').'.csv';

        // Lấy toàn bộ dữ liệu (không phân trang)
        $subscribers = Subscriber::all();

        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0",
        ];

        $callback = function () use ($subscribers) {
            $file = fopen('php://output', 'w');

            // Thêm BOM để Excel đọc được tiếng Việt không bị lỗi font
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // 1. Tạo dòng tiêu đề cột
            fputcsv($file, ['ID', 'Email', 'Ngày đăng ký']);

            // 2. Duyệt qua dữ liệu và ghi vào file
            foreach ($subscribers as $row) {
                fputcsv($file, [
                    $row->id,
                    $row->email,
                    $row->created_at->format('d/m/Y H:i'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

}
