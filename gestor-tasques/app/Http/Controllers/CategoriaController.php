<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index()
    {
        $categories = Categoria::orderBy('name')->get();
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|max:150']);
        Categoria::create($request->only('name'));
        return redirect()->route('categories.index');
    }

    public function edit(Categoria $categoria)
    {
        return view('categories.edit', compact('categoria'));
    }

    public function update(Request $request, Categoria $categoria)
    {
        $request->validate(['name' => 'required|max:150']);
        $categoria->update($request->only('name'));
        return redirect()->route('categories.index');
    }

    public function destroy(Categoria $categoria)
    {
        $categoria->delete();
        return redirect()->route('categories.index');
    }
}
