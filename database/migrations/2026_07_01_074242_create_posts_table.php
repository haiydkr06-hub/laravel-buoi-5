<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();                                    // Khóa chính id
            
            // Khóa ngoại liên kết với bảng users, nếu user bị xóa thì xóa luôn bài viết
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
            
            // Khóa ngoại liên kết với bảng categories, có thể rỗng (nullable)
            // Nếu danh mục bị xóa thì cột này chuyển về NULL chứ không xóa bài viết
            $table->foreignId('category_id')->nullable()->constrained()->onDelete('set null'); 
            
            $table->string('title');                         // Tiêu đề bài viết
            $table->string('slug')->unique();                // Slug đường dẫn không trùng
            $table->text('content');                         // Nội dung bài viết (kiểu text dài)
            $table->string('thumbnail')->nullable();         // Ảnh đại diện (được phép trống)
            
            // Trạng thái bài viết bằng Enum (nháp, xuất bản, lưu trữ), mặc định là draft
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft'); 
            
            $table->timestamp('published_at')->nullable();   // Ngày xuất bản (được phép trống)
            $table->timestamps();                            // created_at và updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');                       // Đập bảng posts nếu hủy lệnh
    }
};