<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StorePostRequest;
class PostController extends Controller
{
    public function index()
    {
        // Khởi tạo mảng dữ liệu giả cho Lab 2
        $posts = collect([
            (object)[
                'id' => 1, 
                'title' => 'Học Laravel cơ bản', 
                'author' => 'Hải Ý', 
                'content' => 'Nội dung bài viết số 1...',
                'created_at' => '24/06/2026'
            ],
            (object)[
                'id' => 2, 
                'title' => 'Tìm hiểu Resource Controller', 
                'author' => 'Thầy Bình', 
                'content' => 'Nội dung bài viết số 2...',
                'created_at' => '25/06/2026'
            ],
            (object)[
                'id' => 3, 
                'title' => 'Làm chủ Blade Template', 
                'author' => 'Hải Ý', 
                'content' => 'Nội dung bài viết số 3...',
                'created_at' => '26/06/2026'
            ]
        ]);

        return view('posts.index', compact('posts'));
    }

    /**
     * Hiển thị Form tạo bài viết mới
     */
    public function create()
    {
        return view('posts.create');
    }

    /**
     * Xử lý dữ liệu gửi lên và tiến hành Validate lỗi
     */
    public function store(StorePostRequest $request)
    {
        $request->validate([
            'title'   => 'required|string|min:5|max:255',
            'content' => 'required|string|min:10',
        ]);

        return redirect()->route('posts.index')->with('success', 'Tạo thành công!');
    }
}