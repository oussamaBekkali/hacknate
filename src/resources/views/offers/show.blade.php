@extends('layout')@section('title',$offer->title)@section('content')
<p class="meta">{{ $offer->domain }} · {{ $offer->city }} · {{ $offer->duration }}</p>
<h1>{{ $offer->title }}<span class="dot">.</span></h1>
<div class="card">
<p><strong>{{ $offer->company->company_name ?? $offer->company->name }}</strong></p>
<p>{{ $offer->description }}</p>
<p>Compétences : {{ $offer->skills_required }}</p>
<p>Deadline : <strong>{{ $offer->deadline->format('d/m/Y') }}</strong> — statut {{ $offer->status }}</p>
@auth
@if(auth()->user()->role==='student')
@if($applied)<p class="status">Candidature envoyée</p>
@elseif($offer->isOpen())
<form method="post" action="{{ route('apply',$offer) }}">@csrf
<label>Message (optionnel)</label><textarea name="message"></textarea>
<button class="btn">Postuler</button></form>
@else<p class="err">Offre fermée ou deadline passée.</p>@endif
@endif
@else<a class="btn" href="{{ route('login') }}">Se connecter pour postuler</a>@endauth
</div>
@endsection
