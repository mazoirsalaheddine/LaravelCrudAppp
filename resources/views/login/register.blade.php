@extends('layout')

@section('content')
<div class="container">
    <h2>Inscription</h2>
    @if(Session::has('success'))
        <div class="alert alert-success" role="alert">
            {{ Session::get('success') }}
        </div>
    @endif
    <form method="POST" action="{{ route('login.register') }}">
        @csrf
        <div class="form-group">
            <label>Nom</label>
            <input type="text" name="name" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Mot de passe</label>
            <input type="password" name="password" required>
        </div>
        <div class="form-group">
            <label>Confirmer mot de passe</label>
            <input type="password" name="password_confirmation" required>
        </div>
        <button type="submit" class="btn">S'inscrire</button>
    </form>
</div>
@endsection
