@extends('layout')@section('content')
<h1>{{ $offer->exists ? 'Modifier' : 'Publier' }} une offre<span class="dot">.</span></h1>
@if($errors->any())<p class="err">{{ $errors->first() }}</p>@endif
<form method="post" action="{{ $offer->exists ? route('offers.update',$offer) : route('offers.store') }}">
@csrf @if($offer->exists)@method('put')@endif
<label>Titre</label><input name="title" value="{{ old('title',$offer->title) }}" required>
<label>Description</label><textarea name="description" required>{{ old('description',$offer->description) }}</textarea>
<label>Domaine</label><input name="domain" value="{{ old('domain',$offer->domain) }}" required>
<label>Ville</label><input name="city" value="{{ old('city',$offer->city) }}" required>
<label>Durée</label><input name="duration" value="{{ old('duration',$offer->duration) }}" placeholder="2 mois" required>
<label>Compétences</label><input name="skills_required" value="{{ old('skills_required',$offer->skills_required) }}">
<label>Deadline</label><input type="date" name="deadline" value="{{ old('deadline',$offer->deadline?->format('Y-m-d')) }}" required>
<label>Statut</label><select name="status">
<option value="open" @selected($offer->status==='open')>Ouverte</option>
<option value="closed" @selected($offer->status==='closed')>Fermée</option></select>
<button class="btn">Enregistrer</button>
</form>
@endsection
