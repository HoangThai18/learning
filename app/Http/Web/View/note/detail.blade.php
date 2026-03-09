@extends('web::layouts.app')
@section('title', $note->title)
@section('breadcrumb')learning / {{ $note->language }} / <span>{{ Str::slug($note->title) }}</span>@endsection

@section('topbar-right')
<div class="topbar-actions">
  <a href="{{ route('note.edit', $note->id) }}" class="btn btn-ghost">Sửa</a>
  <form action="{{ route('note.delete', $note->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Xóa ghi chú này?')">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-red">Xóa</button>
  </form>
</div>
@endsection

@section('content')
<div class="hero" data-watermark="{{ strtoupper($note->language) }}">
  <div class="hero-label">{{ $note->language }}</div>
  <h1>{{ $note->icon }} {{ $note->title }}</h1>
  <p class="hero-desc">Cập nhật lần cuối: {{ \Carbon\Carbon::parse($note->updated_at)->format('d/m/Y H:i') }}</p>
</div>

<div class="content">
  <div class="section">
    <div class="note-frame">
      <div class="note-frame-header">
        <div class="note-frame-dots">
          <span></span><span></span><span></span>
        </div>
        <span class="note-frame-title">{{ $note->title }}.html</span>
      </div>
      <iframe src="{{ route('note.raw', $note->id) }}"></iframe>
    </div>

    @if($nav->prev || $nav->next)
    <div class="note-nav">
      @if($nav->prev)
      <a href="{{ route('note.detail', $nav->prev->id) }}" class="note-nav-link note-nav-prev">
        <span class="note-nav-dir">← Trước</span>
        <span class="note-nav-title">{{ $nav->prev->icon }} {{ $nav->prev->title }}</span>
      </a>
      @else
      <div></div>
      @endif

      @if($nav->next)
      <a href="{{ route('note.detail', $nav->next->id) }}" class="note-nav-link note-nav-next">
        <span class="note-nav-dir">Tiếp theo →</span>
        <span class="note-nav-title">{{ $nav->next->icon }} {{ $nav->next->title }}</span>
      </a>
      @else
      <div></div>
      @endif
    </div>
    @endif
  </div>
</div>
@endsection

@section('styles')
<style>
  .note-nav {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.2rem;
    margin-top: 2rem;
  }

  .note-nav-link {
    display: flex;
    flex-direction: column;
    gap: 0.4rem;
    padding: 1.2rem 1.5rem;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 10px;
    text-decoration: none;
    transition: all 0.3s;
  }

  .note-nav-link:hover {
    border-color: var(--accent);
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.3);
  }

  .note-nav-next { text-align: right; }

  .note-nav-dir {
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.68rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--accent);
  }

  .note-nav-title {
    font-family: 'Fraunces', serif;
    font-size: 1.05rem;
    font-weight: 600;
    color: var(--text-bright);
    line-height: 1.3;
  }
</style>
@endsection
