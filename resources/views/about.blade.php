@extends('layout')
@section('title', 'About')

@section('content')
    <div style="text-align: center; margin-top: 200px">
        <div>
            <!-- <h1 style="font-size: 50px">ABOUT ME</h1> -->
        </div>
        <div class="animated-text">
           مرحبا بكم 
        </div> 
        <style>
            .animated-text {
                font-size: 100px;
                font-weight: bold;
                font-family: 'Courier New', Courier, monospace;
                text-align: center;
                animation: colorChange 3s infinite alternate;
            }
        </style>
    </div>
@endsection

