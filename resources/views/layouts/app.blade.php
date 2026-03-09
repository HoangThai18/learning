<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Learning Notes')</title>
<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:ital,wght@0,300;0,500;0,700;1,300&family=Fraunces:ital,wght@0,300;0,600;0,900;1,300&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>
  :root {
    --bg: #0d0f14;
    --surface: #13161e;
    --surface2: #1a1e2a;
    --border: #252b3b;
    --accent: #f0a500;
    --accent2: #e05c5c;
    --accent3: #4fc1e9;
    --accent4: #a8e6a3;
    --text: #d4d8e8;
    --text-dim: #6b7494;
    --text-bright: #f0f2fa;
  }

  * { margin: 0; padding: 0; box-sizing: border-box; }
  html { scroll-behavior: smooth; }

  body {
    background: var(--bg);
    color: var(--text);
    font-family: 'DM Sans', sans-serif;
    font-size: 15px;
    line-height: 1.7;
    min-height: 100vh;
  }

  /* SIDEBAR */
  .sidebar {
    position: fixed;
    left: 0; top: 0;
    width: 260px;
    height: 100vh;
    background: var(--surface);
    border-right: 1px solid var(--border);
    overflow-y: auto;
    z-index: 100;
    padding: 0 0 2rem 0;
  }

  .sidebar-logo {
    padding: 2rem 1.5rem 1.5rem;
    border-bottom: 1px solid var(--border);
    margin-bottom: 1rem;
    text-decoration: none;
    display: block;
  }

  .sidebar-logo .lang-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: var(--accent);
    color: #0d0f14;
    font-family: 'JetBrains Mono', monospace;
    font-weight: 700;
    font-size: 0.75rem;
    letter-spacing: 0.1em;
    padding: 0.25rem 0.75rem;
    border-radius: 2px;
    margin-bottom: 0.75rem;
  }

  .sidebar-logo h2 {
    font-family: 'Fraunces', serif;
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--text-bright);
    line-height: 1.3;
  }

  .sidebar-logo p {
    font-size: 0.75rem;
    color: var(--text-dim);
    margin-top: 0.3rem;
  }

  .sidebar-section-title {
    font-size: 0.62rem;
    text-transform: uppercase;
    letter-spacing: 0.12em;
    color: var(--text-dim);
    padding: 1rem 1.5rem 0.4rem;
    opacity: 0.6;
  }

  .sidebar nav ul {
    list-style: none;
    padding: 0 0.75rem;
  }

  .sidebar nav ul li { margin: 0.1rem 0; }

  .sidebar nav ul li a {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    padding: 0.5rem 0.75rem;
    color: var(--text-dim);
    text-decoration: none;
    font-size: 0.82rem;
    border-radius: 6px;
    transition: all 0.2s;
  }

  .sidebar nav ul li a:hover,
  .sidebar nav ul li a.active {
    background: var(--surface2);
    color: var(--text-bright);
  }

  .sidebar nav ul li a.active {
    background: rgba(240,165,0,0.1);
    color: var(--accent);
    border-left: 2px solid var(--accent);
  }

  .sidebar nav ul li a .num {
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.65rem;
    color: var(--accent);
    min-width: 1.4rem;
  }

  .sidebar nav ul li a .icon {
    font-size: 1rem;
    min-width: 1.4rem;
    text-align: center;
  }

  /* MAIN */
  .main {
    margin-left: 260px;
    min-height: 100vh;
  }

  .topbar {
    position: sticky;
    top: 0;
    background: rgba(13,15,20,0.92);
    backdrop-filter: blur(12px);
    border-bottom: 1px solid var(--border);
    padding: 0.9rem 3rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    z-index: 50;
  }

  .topbar-breadcrumb {
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.78rem;
    color: var(--text-dim);
  }

  .topbar-breadcrumb span { color: var(--accent); }

  .topbar-actions {
    display: flex;
    gap: 0.6rem;
    align-items: center;
  }

  .topbar-meta {
    font-size: 0.75rem;
    color: var(--text-dim);
    display: flex;
    gap: 1.5rem;
  }

  .topbar-meta .dot {
    display: inline-block;
    width: 6px; height: 6px;
    border-radius: 50%;
    background: var(--accent4);
    margin-right: 0.4rem;
    vertical-align: middle;
  }

  /* HERO */
  .hero {
    padding: 5rem 3rem 3rem;
    border-bottom: 1px solid var(--border);
    background: linear-gradient(135deg, rgba(240,165,0,0.03) 0%, transparent 50%);
    position: relative;
    overflow: hidden;
  }

  .hero::before {
    content: attr(data-watermark);
    position: absolute;
    right: -1rem;
    top: 50%;
    transform: translateY(-50%);
    font-family: 'Fraunces', serif;
    font-size: 14rem;
    font-weight: 900;
    color: rgba(240,165,0,0.04);
    line-height: 1;
    pointer-events: none;
    user-select: none;
  }

  .hero-label {
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.72rem;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: var(--accent);
    margin-bottom: 1.2rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
  }

  .hero-label::before {
    content: '';
    display: inline-block;
    width: 2rem;
    height: 1px;
    background: var(--accent);
  }

  .hero h1 {
    font-family: 'Fraunces', serif;
    font-size: 3.8rem;
    font-weight: 900;
    color: var(--text-bright);
    line-height: 1.05;
    margin-bottom: 1.2rem;
    letter-spacing: -0.02em;
  }

  .hero h1 em {
    font-style: italic;
    color: var(--accent);
  }

  .hero-desc {
    font-size: 1.05rem;
    color: var(--text-dim);
    max-width: 520px;
    line-height: 1.65;
  }

  .hero-stats {
    display: flex;
    gap: 2.5rem;
    margin-top: 2.5rem;
  }

  .stat { display: flex; flex-direction: column; gap: 0.2rem; }

  .stat-num {
    font-family: 'Fraunces', serif;
    font-size: 2rem;
    font-weight: 900;
    color: var(--text-bright);
    line-height: 1;
  }

  .stat-label {
    font-size: 0.72rem;
    color: var(--text-dim);
    text-transform: uppercase;
    letter-spacing: 0.1em;
  }

  /* CONTENT */
  .content { padding: 0 3rem 5rem; }

  /* BUTTONS */
  .btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.45rem 1rem;
    border-radius: 6px;
    text-decoration: none;
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.72rem;
    font-weight: 500;
    letter-spacing: 0.05em;
    transition: all 0.2s;
    border: 1px solid var(--border);
    cursor: pointer;
    text-transform: uppercase;
  }

  .btn-accent {
    background: var(--accent);
    color: #0d0f14;
    border-color: var(--accent);
  }
  .btn-accent:hover { background: #ffb820; }

  .btn-ghost {
    background: transparent;
    color: var(--text-dim);
  }
  .btn-ghost:hover { background: var(--surface2); color: var(--text-bright); }

  .btn-blue {
    background: rgba(79,193,233,0.1);
    color: var(--accent3);
    border-color: rgba(79,193,233,0.3);
  }
  .btn-blue:hover { background: rgba(79,193,233,0.2); }

  .btn-red {
    background: rgba(224,92,92,0.1);
    color: var(--accent2);
    border-color: rgba(224,92,92,0.3);
  }
  .btn-red:hover { background: rgba(224,92,92,0.2); }

  .btn-green {
    background: rgba(168,230,163,0.1);
    color: var(--accent4);
    border-color: rgba(168,230,163,0.3);
  }
  .btn-green:hover { background: rgba(168,230,163,0.2); }

  /* CARDS GRID */
  .notes-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
    gap: 1.2rem;
    margin-top: 2rem;
  }

  .note-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 1.5rem;
    text-decoration: none;
    color: var(--text);
    display: block;
    transition: all 0.3s;
    position: relative;
    overflow: hidden;
  }

  .note-card:hover {
    border-color: var(--accent);
    transform: translateY(-3px);
    box-shadow: 0 12px 40px rgba(0,0,0,0.4);
  }

  .note-card::after {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 2px;
    background: var(--accent);
    opacity: 0;
    transition: opacity 0.3s;
  }

  .note-card:hover::after { opacity: 1; }

  .note-card-header {
    display: flex;
    align-items: center;
    gap: 0.8rem;
    margin-bottom: 1rem;
  }

  .note-card-icon { font-size: 1.8rem; line-height: 1; }

  .note-card-badge {
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.65rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    padding: 0.2rem 0.6rem;
    border-radius: 3px;
    font-weight: 500;
  }

  .badge-java { background: rgba(240,165,0,0.15); color: var(--accent); }
  .badge-php { background: rgba(79,193,233,0.12); color: var(--accent3); }
  .badge-javascript, .badge-js { background: rgba(240,165,0,0.15); color: #f7df1e; }
  .badge-python { background: rgba(168,230,163,0.12); color: var(--accent4); }
  .badge-default { background: rgba(107,116,148,0.15); color: var(--text-dim); }

  .note-card-title {
    font-family: 'Fraunces', serif;
    font-size: 1.15rem;
    font-weight: 600;
    color: var(--text-bright);
    line-height: 1.3;
    margin-bottom: 0.5rem;
  }

  .note-card-date {
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.68rem;
    color: var(--text-dim);
  }

  /* SECTION */
  .section {
    padding: 3.5rem 0 0;
    scroll-margin-top: 5rem;
  }

  .section-header {
    display: flex;
    align-items: flex-start;
    gap: 1.2rem;
    margin-bottom: 2rem;
    padding-bottom: 1.2rem;
    border-bottom: 1px solid var(--border);
  }

  .section-num {
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.7rem;
    color: var(--accent);
    background: rgba(240,165,0,0.1);
    border: 1px solid rgba(240,165,0,0.2);
    padding: 0.3rem 0.5rem;
    border-radius: 4px;
    margin-top: 0.3rem;
    white-space: nowrap;
  }

  .section-title {
    font-family: 'Fraunces', serif;
    font-size: 1.9rem;
    font-weight: 600;
    color: var(--text-bright);
    line-height: 1.2;
  }

  .section-subtitle {
    font-size: 0.85rem;
    color: var(--text-dim);
    margin-top: 0.3rem;
  }

  /* FORM */
  .form-group { margin-bottom: 1.5rem; }

  .form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.72rem;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    color: var(--text-dim);
  }

  .form-control {
    width: 100%;
    padding: 0.75rem 1rem;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 8px;
    color: var(--text);
    font-size: 0.95rem;
    font-family: 'DM Sans', sans-serif;
    transition: border-color 0.2s;
  }

  .form-control:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(240,165,0,0.08);
  }

  textarea.form-control {
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.835rem;
    line-height: 1.75;
    min-height: 400px;
    resize: vertical;
  }

  .form-row {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 1rem;
  }

  .form-error {
    color: var(--accent2);
    font-size: 0.78rem;
    margin-top: 0.3rem;
    font-family: 'JetBrains Mono', monospace;
  }

  /* ALERT */
  .alert-success {
    border-radius: 8px;
    padding: 1rem 1.3rem;
    margin: 1.5rem 3rem;
    font-size: 0.88rem;
    display: flex;
    gap: 0.9rem;
    align-items: center;
    background: rgba(168,230,163,0.07);
    border-left: 3px solid var(--accent4);
    color: #b8e6b4;
  }

  /* EMPTY STATE */
  .empty-state {
    text-align: center;
    padding: 5rem 0;
  }

  .empty-state .empty-icon {
    font-size: 4rem;
    margin-bottom: 1.5rem;
    opacity: 0.6;
  }

  .empty-state h3 {
    font-family: 'Fraunces', serif;
    font-size: 1.5rem;
    color: var(--text-bright);
    margin-bottom: 0.5rem;
  }

  .empty-state p { color: var(--text-dim); margin-bottom: 2rem; }
  .empty-state a { color: var(--accent); }

  /* NOTE VIEWER */
  .note-frame {
    border-radius: 10px;
    overflow: hidden;
    border: 1px solid var(--border);
    background: var(--surface);
  }

  .note-frame-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.65rem 1.2rem;
    background: var(--surface2);
    border-bottom: 1px solid var(--border);
  }

  .note-frame-dots { display: flex; gap: 0.4rem; }

  .note-frame-dots span {
    width: 10px; height: 10px;
    border-radius: 50%;
  }
  .note-frame-dots span:nth-child(1) { background: #ff6b6b; }
  .note-frame-dots span:nth-child(2) { background: #ffa500; }
  .note-frame-dots span:nth-child(3) { background: #a8e6a3; }

  .note-frame-title {
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.65rem;
    color: var(--text-dim);
    letter-spacing: 0.08em;
  }

  .note-frame iframe {
    width: 100%;
    height: 85vh;
    border: none;
    background: #0d0f14;
  }

  /* FILTER */
  .filter-bar { display: flex; gap: 0.5rem; flex-wrap: wrap; }

  .filter-btn {
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.68rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    padding: 0.35rem 0.9rem;
    border-radius: 4px;
    background: transparent;
    border: 1px solid var(--border);
    color: var(--text-dim);
    cursor: pointer;
    transition: all 0.2s;
  }

  .filter-btn:hover, .filter-btn.active {
    border-color: var(--accent);
    color: var(--accent);
    background: rgba(240,165,0,0.08);
  }

  /* FOOTER */
  .footer {
    border-top: 1px solid var(--border);
    padding: 2rem 3rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 0.78rem;
    color: var(--text-dim);
  }

  .footer .logo-small {
    font-family: 'JetBrains Mono', monospace;
    font-weight: 700;
    color: var(--accent);
    font-size: 0.85rem;
  }

  /* SCROLLBAR */
  ::-webkit-scrollbar { width: 6px; height: 6px; }
  ::-webkit-scrollbar-track { background: transparent; }
  ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 3px; }
  ::-webkit-scrollbar-thumb:hover { background: #3a4260; }

  /* ANIMATION */
  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(16px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .section, .note-card { animation: fadeUp 0.4s ease both; }
  .note-card:nth-child(2) { animation-delay: 0.05s; }
  .note-card:nth-child(3) { animation-delay: 0.1s; }
  .note-card:nth-child(4) { animation-delay: 0.15s; }
  .note-card:nth-child(5) { animation-delay: 0.2s; }
  .note-card:nth-child(6) { animation-delay: 0.25s; }
</style>
@yield('styles')
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
  <a href="{{ route('home') }}" class="sidebar-logo">
    <div class="lang-badge">📚 NOTES</div>
    <h2>Learning Notes</h2>
    <p>Ghi chú học tập cá nhân</p>
  </a>
  <nav>
    <div class="sidebar-section-title">Quản lý</div>
    <ul>
      <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') || request()->routeIs('notes.index') ? 'active' : '' }}"><span class="icon">🏠</span> Trang chủ</a></li>
      <li><a href="{{ route('notes.create') }}" class="{{ request()->routeIs('notes.create') ? 'active' : '' }}"><span class="icon">✏️</span> Tạo ghi chú</a></li>
      <li><a href="{{ route('notes.import') }}" class="{{ request()->routeIs('notes.import') ? 'active' : '' }}"><span class="icon">📥</span> Import HTML</a></li>
    </ul>

    @if(isset($sidebarNotes) && $sidebarNotes->count())
    <div class="sidebar-section-title">Ghi chú</div>
    <ul>
      @foreach($sidebarNotes as $i => $sNote)
      <li><a href="{{ route('notes.show', $sNote) }}" class="{{ request()->is('notes/'.$sNote->id) ? 'active' : '' }}"><span class="num">{{ str_pad($i+1, 2, '0', STR_PAD_LEFT) }}</span> {{ Str::limit($sNote->title, 22) }}</a></li>
      @endforeach
    </ul>
    @endif
  </nav>
</aside>

<!-- MAIN -->
<main class="main">
  <div class="topbar">
    <div class="topbar-breadcrumb">@yield('breadcrumb', 'learning / <span>notes</span>')</div>
    <div class="topbar-actions">
      @yield('topbar-right')
    </div>
  </div>

  @if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
  @endif

  @yield('content')

  <div class="footer">
    <span class="logo-small">// learning_notes</span>
    <span>Built with Laravel {{ app()->version() }}</span>
  </div>
</main>

@yield('scripts')
</body>
</html>
