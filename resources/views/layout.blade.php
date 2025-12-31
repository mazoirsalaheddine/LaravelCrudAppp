<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Laravel</title>

        <!-- Fonts -->
        <link href="https://fonts.bunny.net/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

        <!-- Styles -->
           

        <link rel="stylesheet" href="{{ url('css/style.css') }}">

    </head> 
    <body>
        
        <!-- <div> -->
            <!-- <nav>
                <ul>
                    <a href="{{ route('home.about') }}" >About</a>
                    <a href="{{ route('home.index') }}" >Posts</a>
                    <a href="{{ route('create.posts') }}" >Add Posts</a>
                    <a href="{{ route('login.register') }}" >Se connecter</a>
                </ul>
            </nav> -->
        <!-- </div> -->
        <div>
            @yield('content')
        </div>
    </body>
</html>
