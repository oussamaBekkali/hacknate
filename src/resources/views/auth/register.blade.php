@extends('layout')@section('title','Inscription')@section('content')
<h1>Inscription<span class="dot">.</span></h1>
@if($errors->any())<p class="err">{{ $errors->first() }}</p>@endif
<form method="post" action="{{ route('register') }}">@csrf
<label>Je suis</label><select name="role"><option value="student">Étudiant</option><option value="company">Entreprise</option></select>
<label>Nom</label><input name="name" value="{{ old('name') }}" required>
<label>Email</label><input type="email" name="email" value="{{ old('email') }}" required>
<label>Mot de passe</label><input type="password" name="password" required>
<label>Confirmer</label><input type="password" name="password_confirmation" required>
<label>Ville</label><input name="city" value="{{ old('city') }}">
<label>Formation (étudiant)</label><input name="formation" value="{{ old('formation') }}">
<label>Compétences (étudiant)</label><input name="skills" value="{{ old('skills') }}">
<label>Lien CV (étudiant)</label><input type="url" name="cv_url" value="{{ old('cv_url') }}">
<label>Nom entreprise (entreprise)</label><input name="company_name" value="{{ old('company_name') }}">
<button class="btn">Créer mon compte</button></form>
@endsection
