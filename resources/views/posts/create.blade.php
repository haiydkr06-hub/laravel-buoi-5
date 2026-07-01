@extends('layouts.app')

@section('title', 'Tạo bài viết mới - Lab 1 Buổi 4')

@section('content')
<div class="container py-4" style="max-width: 700px;">
    <div class="card shadow-sm border-0 bg-white p-4 rounded-3">
        <h2 class="fw-bold text-dark mb-4 text-center text-uppercase">Tạo Bài Viết Mới</h2>

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
                <div class="fw-bold mb-2">Vui lòng kiểm tra lại các thông tin:</div>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form action="{{ route('posts.store') }}" method="POST">
            @csrf <div class="mb-3">
                <label for="title" class="form-label fw-semibold text-secondary">Tiêu đề bài viết</label>
                <input type="text" 
                       name="title" 
                       id="title"
                       value="{{ old('title') }}" 
                       class="form-control @error('title') is-invalid @enderror" 
                       placeholder="Nhập tiêu đề ít nhất 5 ký tự...">
                
                @error('title') 
                    <span class="invalid-feedback fw-bold"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span> 
                @enderror
            </div>

            <div class="mb-4">
                <label for="content" class="form-label fw-semibold text-secondary">Nội dung bài viết</label>
                <textarea name="content" 
                          id="content"
                          rows="6" 
                          class="form-control @error('content') is-invalid @enderror" 
                          placeholder="Nhập nội dung bài viết ít nhất 10 ký tự...">{{ old('content') }}</textarea>
                
                @error('content') 
                    <span class="invalid-feedback fw-bold"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span> 
                @enderror
            </div>

            <div class="d-flex gap-2 justify-content-end border-top pt-3">
                <a href="{{ route('posts.index') }}" class="btn btn-light px-4 border">Hủy bỏ</a>
                <button type="submit" class="btn btn-primary px-4 fw-bold">Đăng bài viết</button>
            </div>
        </form>
    </div>
</div>
@endsection