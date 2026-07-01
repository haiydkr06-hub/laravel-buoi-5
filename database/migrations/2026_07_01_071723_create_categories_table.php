<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Hàm up(): Chạy lệnh nạp thiết kế vào CSDL
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();                                    // Cột id tự tăng
            $table->string('name');                          // Cột name kiểu chuỗi
            $table->string('slug')->unique();                // Cột slug kiểu chuỗi và không được trùng (unique)
            $table->boolean('is_active')->default(true);     // Cột trạng thái kiểu boolean, mặc định là true
            $table->timestamps();                            // Tự sinh 2 cột created_at và updated_at
        });
    }

    /**
     * Hàm down(): Chạy lệnh hủy, đảo ngược lại cấu trúc
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');                  // Xóa bảng categories nếu tồn tại
    }
};