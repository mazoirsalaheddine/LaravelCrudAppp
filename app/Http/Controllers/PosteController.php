<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Poste;


class PosteController extends Controller
{
    // -----------------------------------
    public function about(){
        return view('about');
    }

    // -----------------------------------
    public function index(){
        return view('posts.index',[
        'posts' => Poste::all()
        ]);
        if ($posts->isEmpty()) {
            return view('posts.index', ['message' => 'The table is empty. No posts available.']);
        }

    }
    // -----------------------------------
    public function create(){
        return view('posts.create');
    }
    // -----------------------------------
    public function store(Request $request){

        $request ->validate([
            'poste-title' => 'required',
            'poste-content' => 'required',
            'poste-salary' => ['required','integer'],
        ]);

        $poste = new Poste();
        $poste -> title = strip_tags($request->input('poste-title'));
        $poste -> content = strip_tags($request->input('poste-content'));
        $poste -> salary = strip_tags($request->input('poste-salary'));

        $poste -> save();

        return redirect()->route('home.index');
    }
    // -----------------------------------
    public function show($id){
        return view('posts.show',[
            'poste' => Poste::FindOrFail($id)
        ]);
    }
    // -----------------------------------
    public function edit($id){
        return view('posts.edit',[
            'poste' => Poste::findOrFail($id)
        ]);
    }
    // -----------------------------------
    public function update(Request $request, $id){

        $request ->validate([
            'poste-title' => 'required',
            'poste-content' => 'required',
            'poste-salary' => ['required','integer'],
        ]);


        $to_update = Poste::findOrFail($id);
        $to_update -> title = strip_tags($request->input('poste-title'));
        $to_update -> content = strip_tags($request->input('poste-content'));
        $to_update -> salary = strip_tags($request->input('poste-salary'));

        $to_update->save();

        // return redirect()->route('home.computer');
        return redirect()->route('posts.show', $id);
    }

    // -----------------------------------
    public function destroy($id){
        $to_delete = Poste::findOrFail($id);
        $to_delete->delete();
        return redirect()->route('home.index');
    }
    // -----------------------------------
    // -----------------------------------

}
