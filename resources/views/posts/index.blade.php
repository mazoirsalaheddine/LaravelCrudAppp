@extends('layout')

@section('content')
<div style="" >
    <h1 style="text-align: center; font-family: 'Courier New', Courier, monospace;" >Posts</h1>
    <div>
        @if (count($posts) > 0)       
        <ul>
            @foreach ($posts as $post)
            <a href="{{ route('posts.show', ['post' => $post['id']])}}" >
                <li>{{ $post['title']}}</li>
            </a>
            @endforeach
        </ul>
       
        @else
            <h2>There are no Computer</h2>
        @endif
    </div>
</div>
@endsection