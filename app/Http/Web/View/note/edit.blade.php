@extends('web::layouts.app')
@section('title', 'Sửa: ' . $note->title)
@section('breadcrumb')learning / {{ $note->language }} / <span>edit</span>@endsection

@section('topbar-right')
<a href="{{ route('note.detail', $note->id) }}" class="btn btn-ghost">Quay lại</a>
@endsection

@section('content')
<div class="hero" data-watermark="EDIT">
  <div class="hero-label">Chỉnh sửa</div>
  <h1>{{ $note->icon }} <em>{{ $note->title }}</em></h1>
</div>

<div class="content">
  <div class="section">
    <form action="{{ route('note.update', $note->id) }}" method="POST">
      @csrf
      @method('PUT')
      <div class="form-group">
        <label for="title">Tiêu đề</label>
        <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $note->title) }}" required>
        @error('title') <div class="form-error">{{ $message }}</div> @enderror
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="language">Ngôn ngữ</label>
          <input type="text" name="language" id="language" class="form-control" value="{{ old('language', $note->language) }}" required>
          @error('language') <div class="form-error">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
          <label for="icon">Icon</label>
          <input type="text" name="icon" id="icon" class="form-control" value="{{ old('icon', $note->icon) }}">
        </div>
        <div class="form-group">
          <label for="sort_order">Thứ tự</label>
          <input type="number" name="sort_order" id="sort_order" class="form-control" value="{{ old('sort_order', $note->sort_order) }}">
        </div>
      </div>

      <div class="form-group">
        <label for="content">Nội dung HTML</label>
        <textarea name="content" id="content" class="form-control" required>{{ old('content', $note->content) }}</textarea>
        @error('content') <div class="form-error">{{ $message }}</div> @enderror
      </div>

      <button type="submit" class="btn btn-accent">Cập nhật</button>
    </form>
  </div>
</div>
@endsection
