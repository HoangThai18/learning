@extends('web::layouts.app')
@section('title', 'Tạo ghi chú mới')
@section('breadcrumb', 'learning / <span>create</span>')

@section('topbar-right')
<a href="{{ route('home') }}" class="btn btn-ghost">Quay lại</a>
@endsection

@section('content')
<div class="hero" data-watermark="NEW">
  <div class="hero-label">Tạo mới</div>
  <h1>Ghi chú <em>mới</em></h1>
  <p class="hero-desc">Viết nội dung HTML trực tiếp để tạo ghi chú học tập.</p>
</div>

<div class="content">
  <div class="section">
    <form action="{{ route('note.store') }}" method="POST">
      @csrf
      <div class="form-group">
        <label for="title">Tiêu đề</label>
        <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" placeholder="VD: Học Java Từ Đầu" required>
        @error('title') <div class="form-error">{{ $message }}</div> @enderror
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="language">Ngôn ngữ</label>
          <input type="text" name="language" id="language" class="form-control" value="{{ old('language') }}" placeholder="java, php, python..." required>
          @error('language') <div class="form-error">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
          <label for="icon">Icon</label>
          <input type="text" name="icon" id="icon" class="form-control" value="{{ old('icon', '📝') }}">
        </div>
        <div class="form-group">
          <label for="sort_order">Thứ tự</label>
          <input type="number" name="sort_order" id="sort_order" class="form-control" value="{{ old('sort_order', 0) }}">
        </div>
      </div>

      <div class="form-group">
        <label for="content">Nội dung HTML</label>
        <textarea name="content" id="content" class="form-control" placeholder="Dán nội dung HTML vào đây..." required>{{ old('content') }}</textarea>
        @error('content') <div class="form-error">{{ $message }}</div> @enderror
      </div>

      <button type="submit" class="btn btn-accent">Lưu ghi chú</button>
    </form>
  </div>
</div>
@endsection
