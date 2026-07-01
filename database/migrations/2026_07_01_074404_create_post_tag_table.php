<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('post_tag', function (Blueprint $table) {
            // Khóa ngoại nối tới bảng posts, bài viết mất thì dòng liên kết này mất
            $table->foreignId('post_id')->constrained()->onDelete('cascade');
            
            // Khóa ngoại nối tới bảng tags, tag mất thì dòng liên kết này mất
            $table->foreignId('tag_id')->constrained()->onDelete('cascade');
            
            // Tạo khóa chính kép (Primary Key) từ cặp post_id và tag_id theo đúng yêu cầu
            $table->primary(['post_id', 'tag_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('post_tag');                    // Đập bảng post_tag nếu hủy lệnh
    }
};