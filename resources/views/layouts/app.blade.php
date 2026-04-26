<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Folio — Book Review Community')</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>
:root{--ink:#1a1208;--paper:#faf6ef;--cream:#f2ead8;--amber:#b87333;--amber-hover:#c8852a;--burgundy:#6d2323;--sage:#4a5e3a;--mist:#e8e2d4;--text-muted:#7a6a50;--border:#ddd6c4;--shadow:0 2px 12px rgba(26,18,8,0.10);--shadow-lg:0 8px 32px rgba(26,18,8,0.14);--radius:8px;}
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'DM Sans',sans-serif;background:var(--paper);color:var(--ink);line-height:1.6;min-height:100vh;display:flex;flex-direction:column;}
a{color:var(--amber);text-decoration:none;}a:hover{color:var(--amber-hover);text-decoration:underline;}
img{max-width:100%;}
nav{background:var(--ink);color:var(--paper);padding:0 2rem;position:sticky;top:0;z-index:100;box-shadow:0 2px 16px rgba(0,0,0,0.3);}
.nav-inner{max-width:1200px;margin:0 auto;display:flex;align-items:center;gap:2rem;height:64px;}
.nav-brand{font-family:'Playfair Display',serif;font-size:1.5rem;font-weight:900;color:var(--paper);letter-spacing:-0.5px;text-decoration:none;flex-shrink:0;}
.nav-brand span{color:var(--amber);}
.nav-links{display:flex;align-items:center;gap:0.25rem;flex:1;}
.nav-links a{color:rgba(250,246,239,0.75);padding:0.4rem 0.75rem;border-radius:var(--radius);font-size:0.9rem;font-weight:500;transition:all 0.2s;}
.nav-links a:hover{color:var(--paper);background:rgba(255,255,255,0.1);text-decoration:none;}
.nav-right{display:flex;align-items:center;gap:0.5rem;margin-left:auto;}
.nav-right a{color:rgba(250,246,239,0.75);font-size:0.9rem;padding:0.4rem 0.75rem;border-radius:var(--radius);transition:all 0.2s;}
.nav-right a:hover{color:var(--paper);text-decoration:none;}
.btn-nav{background:var(--amber);color:var(--paper)!important;padding:0.4rem 1rem!important;font-weight:500;}
.btn-nav:hover{background:var(--amber-hover)!important;}
.container{max-width:1200px;margin:0 auto;padding:0 1.5rem;}
main{flex:1;padding:2.5rem 0;}
.btn{display:inline-flex;align-items:center;gap:0.4rem;padding:0.55rem 1.25rem;border-radius:var(--radius);font-size:0.9rem;font-weight:500;cursor:pointer;border:none;transition:all 0.2s;text-decoration:none;font-family:inherit;}
.btn-primary{background:var(--amber);color:var(--paper);}
.btn-primary:hover{background:var(--amber-hover);color:var(--paper);text-decoration:none;}
.btn-secondary{background:var(--mist);color:var(--ink);}
.btn-secondary:hover{background:var(--cream);text-decoration:none;color:var(--ink);}
.btn-danger{background:#c0392b;color:#fff;}
.btn-danger:hover{background:#e74c3c;color:#fff;text-decoration:none;}
.btn-outline{background:transparent;color:var(--amber);border:1.5px solid var(--amber);}
.btn-outline:hover{background:var(--amber);color:var(--paper);text-decoration:none;}
.btn-sm{padding:0.35rem 0.85rem;font-size:0.82rem;}
.card{background:#fff;border-radius:12px;box-shadow:var(--shadow);overflow:hidden;transition:transform 0.2s,box-shadow 0.2s;}
.card:hover{transform:translateY(-2px);box-shadow:var(--shadow-lg);}
.card-body{padding:1.25rem;}
.book-cover{aspect-ratio:2/3;background:var(--cream);display:flex;align-items:center;justify-content:center;overflow:hidden;}
.book-cover img{width:100%;height:100%;object-fit:cover;}
.book-cover-placeholder{width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:2.5rem;background:linear-gradient(135deg,var(--cream),var(--mist));}
.book-title{font-family:'Playfair Display',serif;font-weight:700;font-size:1.05rem;color:var(--ink);line-height:1.3;margin-bottom:0.2rem;}
.book-author{font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;}
.stars{display:inline-flex;gap:1px;color:var(--amber);}
.star-empty{color:var(--border);}
.genre-badge{background:var(--cream);color:var(--text-muted);padding:0.2rem 0.6rem;border-radius:20px;font-size:0.75rem;font-weight:500;}
.form-group{margin-bottom:1.25rem;}
label{display:block;font-size:0.88rem;font-weight:500;margin-bottom:0.4rem;color:var(--ink);}
input[type=text],input[type=email],input[type=password],input[type=number],input[type=url],textarea,select{width:100%;padding:0.6rem 0.85rem;border:1.5px solid var(--border);border-radius:var(--radius);font-family:inherit;font-size:0.92rem;background:#fff;color:var(--ink);transition:border-color 0.2s;}
input:focus,textarea:focus,select:focus{outline:none;border-color:var(--amber);}
.error-msg{color:#c0392b;font-size:0.82rem;margin-top:0.3rem;}
.alert{padding:0.85rem 1.1rem;border-radius:var(--radius);margin-bottom:1rem;font-size:0.9rem;}
.alert-success{background:#d4edda;color:#155724;border:1px solid #c3e6cb;}
.alert-error{background:#f8d7da;color:#721c24;border:1px solid #f5c6cb;}
.page-header{margin-bottom:2rem;}
.page-header h1{font-family:'Playfair Display',serif;font-size:2rem;font-weight:900;margin-bottom:0.3rem;}
.page-header p{color:var(--text-muted);}
.grid-4{display:grid;grid-template-columns:repeat(auto-fill,minmax(210px,1fr));gap:1.5rem;}
.grid-3{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:1.5rem;}
.avatar{width:48px;height:48px;border-radius:50%;background:var(--cream);display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-weight:700;font-size:1.1rem;color:var(--amber);overflow:hidden;}
.avatar img{width:100%;height:100%;object-fit:cover;}
.avatar-sm{width:36px;height:36px;font-size:0.9rem;}
.avatar-lg{width:80px;height:80px;font-size:1.6rem;}
.section-title{font-family:'Playfair Display',serif;font-size:1.5rem;font-weight:700;margin-bottom:1.25rem;display:flex;align-items:center;justify-content:space-between;}
.section-title a{font-family:'DM Sans',sans-serif;font-size:0.85rem;font-weight:500;}
.review-card{background:#fff;border-radius:12px;padding:1.25rem;box-shadow:var(--shadow);border-left:4px solid var(--amber);}
.stat-box{text-align:center;padding:1.5rem;background:#fff;border-radius:12px;box-shadow:var(--shadow);}
.stat-num{font-family:'Playfair Display',serif;font-size:2.5rem;font-weight:900;color:var(--amber);line-height:1;}
.stat-label{font-size:0.85rem;color:var(--text-muted);margin-top:0.3rem;}
.progress-bar-wrap{height:8px;background:var(--mist);border-radius:4px;overflow:hidden;}
.progress-bar-fill{height:100%;background:var(--amber);border-radius:4px;}
.empty-state{text-align:center;padding:3rem 1rem;color:var(--text-muted);}
.empty-state .empty-icon{font-size:3rem;margin-bottom:1rem;}
.search-bar{display:flex;gap:0.75rem;flex-wrap:wrap;align-items:flex-end;background:#fff;padding:1.25rem;border-radius:12px;box-shadow:var(--shadow);margin-bottom:1.75rem;}
.search-bar .form-group{margin:0;flex:1;min-width:180px;}
.breadcrumb{font-size:0.85rem;color:var(--text-muted);margin-bottom:1.5rem;}
.star-rating-widget{display:flex;flex-direction:row-reverse;gap:4px;width:fit-content;}
.star-rating-widget input[type=radio]{display:none;}
.star-rating-widget label{font-size:2rem;color:var(--border);cursor:pointer;transition:color 0.15s;line-height:1;}
.star-rating-widget input:checked~label,.star-rating-widget label:hover,.star-rating-widget label:hover~label{color:var(--amber);}
hr{border:none;border-top:1px solid var(--border);margin:1.5rem 0;}
footer{background:var(--ink);color:rgba(250,246,239,0.6);text-align:center;padding:2rem;font-size:0.85rem;margin-top:auto;}
footer a{color:var(--amber);}
@media(max-width:640px){.grid-4,.grid-3{grid-template-columns:1fr 1fr;}.nav-links{display:none;}main{padding:1.5rem 0;}}
</style>
@yield('extra_css')
</head>
<body>
<nav>
  <div class="nav-inner">
    <a href="{{ route('home') }}" class="nav-brand">Fo<span>l</span>io</a>
    <div class="nav-links">
      <a href="{{ route('books.index') }}">Browse Books</a>
      <a href="{{ route('community') }}">Community</a>
      @auth<a href="{{ route('books.create') }}">+ Add Book</a>@endauth
    </div>
    <div class="nav-right">
      @auth
        <a href="{{ route('profile.show', auth()->user()->username) }}">{{ auth()->user()->username }}</a>
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
          @csrf
          <button type="submit" style="background:none;border:none;color:rgba(250,246,239,0.75);font-size:0.9rem;padding:0.4rem 0.75rem;cursor:pointer;font-family:inherit;">Sign Out</button>
        </form>
      @else
        <a href="{{ route('login') }}">Sign In</a>
        <a href="{{ route('register') }}" class="btn btn-nav">Join Free</a>
      @endauth
    </div>
  </div>
</nav>

<main>
  <div class="container">
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="alert alert-error">{{ session('error') }}</div>
    @endif
    @yield('content')
  </div>
</main>

<footer>
  <p>© {{ date('Y') }} <strong>Folio</strong> — A community for book lovers &nbsp;·&nbsp;
  <a href="{{ route('home') }}">Home</a> &nbsp;·&nbsp;
  <a href="{{ route('books.index') }}">Books</a> &nbsp;·&nbsp;
  <a href="{{ route('community') }}">Community</a></p>
</footer>
</body>
</html>
