<!DOCTYPE html>
<html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>StageLink — @yield('title','Trouve ton stage')</title>
<style>
:root{--green:#0B3D2E;--sand:#F6EFE3;--terra:#C8502E;--ink:#1C1A16}
*{box-sizing:border-box}body{margin:0;background:var(--sand);color:var(--ink);font-family:system-ui,sans-serif}
header{background:var(--green);color:var(--sand);padding:16px 5vw;display:flex;gap:24px;align-items:center;flex-wrap:wrap}
header a{color:var(--sand);text-decoration:none;font-weight:600}
.logo{font-size:28px;font-weight:900;text-transform:uppercase;letter-spacing:-.02em}.logo b{color:var(--terra)}
main{max-width:1100px;margin:0 auto;padding:40px 5vw 80px}
h1{font-size:clamp(40px,7vw,84px);line-height:.95;text-transform:uppercase;margin:0 0 24px}
h1 .dot{color:var(--terra)}
.btn{display:inline-block;background:var(--terra);color:#fff;border:2px solid var(--ink);box-shadow:4px 4px 0 var(--ink);
 padding:10px 20px;font-weight:700;text-decoration:none;cursor:pointer}
.btn:active{transform:translate(2px,2px);box-shadow:2px 2px 0 var(--ink)}
.card{background:#FFFDF7;border:2px solid var(--ink);box-shadow:6px 6px 0 var(--ink);padding:24px;margin:0 0 24px}
.card h2{margin:0 0 8px;text-transform:uppercase}
.meta{opacity:.75;font-size:14px}
input,select,textarea{width:100%;padding:10px;border:2px solid var(--ink);background:#fff;margin:4px 0 16px;font:inherit}
label{font-weight:700}
.filters{display:grid;grid-template-columns:2fr 1fr 1fr auto;gap:12px;align-items:end;margin-bottom:32px}
@media(max-width:700px){.filters{grid-template-columns:1fr}}
.ok{background:var(--green);color:var(--sand);padding:12px 16px;margin-bottom:24px;font-weight:700}
.err{color:#9B2C2C;font-weight:700}
.status{font-weight:900;text-transform:uppercase;color:var(--terra)}
form.inline{display:inline}form.inline select{width:auto;margin:0}
footer{padding:24px 5vw;opacity:.7;font-size:14px}
</style></head><body>
<header>
<a class="logo" href="{{ route('offers.index') }}">StageLink<b>.</b></a>
<a href="{{ route('offers.index') }}">Offres</a>
@auth
<a href="{{ route('dashboard') }}">Mon espace</a>
@if(auth()->user()->role==='company')<a href="{{ route('offers.create') }}">Publier une offre</a>@endif
<form class="inline" method="post" action="{{ route('logout') }}">@csrf<button class="btn">Déconnexion</button></form>
@else
<a href="{{ route('login') }}">Connexion</a><a href="{{ route('register') }}">Inscription</a>
@endauth
</header>
<main>
@if(session('ok'))<div class="ok">{{ session('ok') }}</div>@endif
@yield('content')
</main>
<footer>StageLink — équipe hacknate, SOLIWAYS 2027. Données de démonstration.</footer>
</body></html>
