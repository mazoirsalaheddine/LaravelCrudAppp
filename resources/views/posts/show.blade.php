@extends('layout')

@section('content')
<div>
    <h1>Show Poste</h1>
    <div>
        <table border="1">
            <thead>
                <tr>
                    <th>title</th>
                    <th>Content</th>
                    <th>Salary</th>
                    <th colSpan="2">Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $poste['title'] }}</td>
                    <td>{{ $poste['content'] }}</td>
                    <td>{{ $poste['salary'] }} </td>
                    <td>
                        <button>
                            <a href="{{ route('posts.edit', $poste -> id) }}">
                                UPDATE
                            </a>
                        </button>
                    </td>
                    <td>                        
                        <form  action="{{ route('posts.destroy', $poste->id) }}" method="post">  
                        @csrf
                        @method('DELETE')                          
                            <input type="submit" value="DELETE" style="color: white;border: none;padding: 10px 20px;font-size: 16px;font-weight: bold;border-radius: 5px;cursor: pointer;transition: 0.3s ease-in-out;background-color: #3498db;margin-top:10px" >
                        </form>                      
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <style>
        button {
            background-color: #3498db; 
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            font-weight: bold;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s ease-in-out;
        }

        button:hover {
            background-color: #2980b9;
            transform: scale(1.05);
        }

        button a {
            text-decoration: none;
            color: white;
            display: block;
            width: 100%;
            height: 100%;
        }

        button:active {
            transform: scale(0.95);
        }
    </style>


    <style>
        table {
            width: 50%;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            border: 1px solid black;
            text-align: left;
            text-align: center
        }
        th {
            background-color: #f2f2f2;
        }
    </style>

</div>
@endsection