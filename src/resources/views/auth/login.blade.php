@extends('layout')@section('title','Connexion')@section('content')
<h1>Connexion<span class="dot">.</span></h1>
@if($errors->any())<p class="err">{{ $errors->first() }}</p>@endif
<form method="post" action="{{ route('login') }}">@csrf
<label>Email</label><input type="email" name="email" value="{{ old('email') }}" required>
<label>Mot de passe</label><input type="password" name="password" required>
<button class="btn">Se connecter</button></form>
@endsection
