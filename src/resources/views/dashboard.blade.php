@extends('layout')@section('title','Mon espace')@section('content')
<h1>Mon espace<span class="dot">.</span></h1>
@if(auth()->user()->role==='company')
<a class="btn" href="{{ route('offers.create') }}">Publier une offre</a>
@forelse($offers as $offer)
<article class="card">
<h2>{{ $offer->title }}</h2>
<p class="meta">{{ $offer->city }} · deadline {{ $offer->deadline->format('d/m/Y') }} · {{ $offer->status }}</p>
<a href="{{ route('offers.edit',$offer) }}">Modifier</a>
<form class="inline" method="post" action="{{ route('offers.destroy',$offer) }}">@csrf @method('delete')
<button>Supprimer</button></form>
@forelse($offer->applications as $app)
<p>{{ $app->student->name }} — {{ $app->student->formation }} — <span class="status">{{ $app->status }}</span>
<form class="inline" method="post" action="{{ route('applications.status',$app) }}">@csrf @method('patch')
<select name="status">@foreach(\App\Models\Application::STATUSES as $s)
<option value="{{ $s }}" @selected($app->status===$s)>{{ $s }}</option>@endforeach</select>
<button>OK</button></form></p>
@empty<p>Aucune candidature.</p>@endforelse
</article>
@empty<p>Aucune offre publiée.</p>@endforelse
@else
@forelse($applications as $app)
<article class="card">
<h2><a href="{{ route('offers.show',$app->offer) }}">{{ $app->offer->title }}</a></h2>
<p>{{ $app->offer->company->company_name ?? $app->offer->company->name }} · {{ $app->offer->city }}
· deadline {{ $app->offer->deadline->format('d/m/Y') }}</p>
<p>Envoyée → Vue → Entretien → Acceptée/Refusée : <span class="status">{{ $app->status }}</span></p>
</article>
@empty<p>Aucune candidature. <a href="{{ route('offers.index') }}">Voir les offres</a></p>@endforelse
@endif
@endsection
