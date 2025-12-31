@extends('layout')

@section('content')
<div>
    <nav>
        <ul>
            <a href="{{ route('home.about') }}" >About</a>
            <a href="{{ route('home.index') }}" >Posts</a>
            <a href="{{ route('create.posts') }}" >Add Posts</a>
        </ul>
        <ul>
        <form action="{{ route('logout') }}" method="POST" class="d-flex" role="search">
            @csrf
            @method('DELETE')
                <button class="btn btn-danger" type="submit">Logout</button>
        </form>
        </ul>

    </nav>
    <div class="">
        <h1> Welcome, {{ Auth::user()->name }}</h1>
    </div>
</div>
    
    <style>
        nav {
            background-color: #343a40;
            padding: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        nav ul {
            list-style: none;
            display: flex;
            margin: 0;
            padding: 0;
        }

        nav ul a {
            text-decoration: none;
            color: white;
            padding: 10px 15px;
            transition: background 0.3s ease;
        }

        nav ul a:hover {
            background-color: #495057;
            border-radius: 5px;
        }

        nav ul form {
            margin: 0;
        }

        .container {
            text-align: center;
            margin-top: 20px;
        }

        h1 {
            color: #343a40;
            margin-top: 30px;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 100%;
    
    max-width: 350px;
        }

        .btn-danger {
            background-color: #dc3545;
            border: none;
            margin-bottom: 4px;
            padding: 8px 15px;
            cursor: pointer;
            border-radius: 5px;
            color: white;
            font-weight: bold;
            transition: background 0.3s ease;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

    </style>
</div>
@endsection