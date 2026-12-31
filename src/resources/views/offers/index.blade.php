@extends('layout')@section('content')
<h1>Trouve ton stage<span class="dot">.</span></h1>
<p>Fini les CV perdus dans les groupes WhatsApp. Les offres, les deadlines, le suivi — au même endroit.</p>
<form class="filters" method="get">
<div><label>Recherche</label><input name="q" value="{{ request('q') }}" placeholder="Rechercher"></div>
<div><label>Domaine</label><select name="domain"><option value="">Tous</option>
@foreach($domains as $d)<option @selected(request('domain')===$d)>{{ $d }}</option>@endforeach</select></div>
<div><label>Ville</label><select name="city"><option value="">Toutes</option>
@foreach($cities as $c)<option @selected(request('city')===$c)>{{ $c }}</option>@endforeach</select></div>
<button class="btn">Filtrer</button>
</form>
@forelse($offers as $offer)
<article class="card">
<p class="meta">{{ $offer->domain }} · {{ $offer->city }} · {{ $offer->duration }}</p>
<h2><a href="{{ route('offers.show',$offer) }}">{{ $offer->title }}</a></h2>
<p>{{ $offer->company->company_name ?? $offer->company->name }} — deadline {{ $offer->deadline->format('d/m/Y') }}
· {{ $offer->applications_count }} candidature(s)</p>
</article>
@empty<p>Aucune offre ne correspond.</p>@endforelse
@endsection
