<?php

namespace App\Http\Controllers;

use App\Models\Lote;
use Illuminate\Http\Request;

class LoteController extends Controller
{
    public function index()
    {
        $lotes = Lote::all();
        return view('lotes.index', compact('lotes'));
    }

    public function create()
    {
        return view('lotes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'codigo' => 'required',
            'descripcion' => 'nullable',
        ]);

        Lote::create([
            'codigo' => $request->codigo,
            'descripcion' => $request->descripcion,
        ]);

        return redirect()->route('lotes.index')
            ->with('success', 'Lote registrado correctamente');
    }

    public function edit(string $id)
    {
        $lote = Lote::findOrFail($id);
        return view('lotes.edit', compact('lote'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'codigo' => 'required',
            'descripcion' => 'nullable',
        ]);

        $lote = Lote::findOrFail($id);

        $lote->update([
            'codigo' => $request->codigo,
            'descripcion' => $request->descripcion,
        ]);

        return redirect()->route('lotes.index')
            ->with('success', 'Lote actualizado correctamente');
    }

    public function destroy(string $id)
    {
        Lote::findOrFail($id)->delete();

        return redirect()->route('lotes.index')
            ->with('success', 'Lote eliminado correctamente');
    }
}