-@extends('layout')
@section('title', 'Create Computer')

@section('content')
<div class="max-w-6xl mx-auto sm:px-6 lg:px-8" style="margin-top: 20px">
    <!-- <div class="flex justify-center-8">
        <h1>Create Computers</h1>
    </div> -->

    <div class="flex justify-center ">
        <form action="{{ route('posts.store') }}" method="POST" class="form bg-black py-6 border-1" >
            @csrf
        
            <div>
                <label for="poste-title">Poste Name
                    <input type="text" name="poste-title"  id="poste-title" value="{{old('poste-title')}}" >
                    @error('poste-title')
                        <div class="">
                            <span style="color:red; font-family: italic; font-size: .8rem">
                                {{$message}}
                            </span>
                        </div>
                    @enderror
                </label>
            </div>

            <div>
                <label for="poste-content">Poste Content 
                    <input type="text" name="poste-content"  id="poste-content" value="{{old('poste-content')}}" >
                    @error('poste-content')
                    <div class="">
                            <span style="color:red; font-family: italic; font-size: .8rem">
                                {{$message}}
                            </span>
                        </div>
                    @enderror
                </label>
            </div>

            <div>
                <label for="poste-salary"> Salary
                    <input type="text" name="poste-salary"  id="poste-salary" value="{{old('poste-salary')}}" >
                    @error('poste-salary')
                    <div class="">
                            <span style="color:red; font-family: italic; font-size: .8rem">
                                {{$message}}
                            </span>
                        </div>
                    @enderror
                </label>
            </div>
            <div>
                <button type="submit" >Submit</button>
            </div>
        </form>
    </div>
</div>
@endsection