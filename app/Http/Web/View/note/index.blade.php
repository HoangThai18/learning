@extends('web::layouts.app')
@section('title', 'Learning Notes')
@section('breadcrumb', 'learning / <span>trang-chu</span>')

@section('topbar-right')
<div class="topbar-meta">
  <span><span class="dot"></span>{{ count($notes) }} ghi chú</span>
  <span>{{ count($languages) }} ngôn ngữ</span>
</div>
@endsection

@section('content')
<div class="hero" data-watermark="LEARN">
  <div class="hero-label">Ghi chú cá nhân</div>
  <h1>Learning<br><em>Notes</em></h1>
  <p class="hero-desc">Tổng hợp kiến thức lập trình. Ghi chú, syntax guide, và tài liệu học tập cá nhân.</p>
  <div class="hero-stats">
    <div class="stat">
      <div class="stat-num">{{ count($notes) }}</div>
      <div class="stat-label">Ghi chú</div>
    </div>
    <div class="stat">
      <div class="stat-num">{{ count($languages) }}</div>
      <div class="stat-label">Ngôn ngữ</div>
    </div>
  </div>
</div>

<div class="content">
  @if(count($notes))
  <div class="section">
    <div class="filter-bar">
      <button class="filter-btn active" data-lang="all">Tất cả</button>
      @foreach($languages as $lang)
        <button class="filter-btn" data-lang="{{ $lang }}">{{ ucfirst($lang) }}</button>
      @endforeach
    </div>

    <div class="notes-grid">
      @foreach($notes as $note)
        @php
          $badgeClass = match(strtolower($note->language)) {
              'java' => 'badge-java',
              'php' => 'badge-php',
              'javascript', 'js' => 'badge-javascript',
              'python' => 'badge-python',
              default => 'badge-default',
          };
        @endphp
        <a href="{{ route('note.detail', $note->id) }}" class="note-card" data-lang="{{ $note->language }}">
          <div class="note-card-header">
            <span class="note-card-icon">{{ $note->icon }}</span>
            <span class="note-card-badge {{ $badgeClass }}">{{ $note->language }}</span>
          </div>
          <div class="note-card-title">{{ $note->title }}</div>
          <div class="note-card-date">{{ \Carbon\Carbon::parse($note->updated_at)->format('d/m/Y H:i') }}</div>
        </a>
      @endforeach
    </div>
  </div>
  @else
  <div class="empty-state">
    <div class="empty-icon">📚</div>
    <h3>Chưa có ghi chú nào</h3>
    <p>Bắt đầu bằng cách tạo ghi chú mới.</p>
    <div style="display: flex; gap: 0.8rem; justify-content: center;">
      <a href="{{ route('note.create') }}" class="btn btn-accent">+ Tạo mới</a>
    </div>
  </div>
  @endif
</div>
@endsection

@section('scripts')
<script>
document.querySelectorAll('.filter-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    const lang = btn.dataset.lang;
    document.querySelectorAll('.note-card').forEach(card => {
      card.style.display = (lang === 'all' || card.dataset.lang === lang) ? '' : 'none';
    });
  });
});
</script>
@endsection
