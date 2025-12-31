@extends('layout')

@section('content')
<div class="container"  >
    <h2>Authentification</h2>
    @if(Session::has('error'))
        <div class="alert alert-danger" role="alert">
            {{ Session::get('error') }}
        </div>
    @endif
    <form method="POST" action="{{ route('login.login.post') }}">
        @csrf
        <div class="form-group">
            <label>Email address</label>
            <input type="text" name="email" required>
        </div>
        <div class="form-group">
            <label>Mot de passe</label>
            <input type="password" name="password" required>
        </div>
        <div class="connecter" >
            <button class= "connecter"> <a href="" ><a href="{{ route('login.register') }}" >Se connecter</a></button>
        </div>
        <button type="submit" class="btn">Login</button>
    </form>
</div>
@endsection
