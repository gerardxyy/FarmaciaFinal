<?php

namespace App\Http\Controllers;

use App\Models\Medicamento;
use Illuminate\Http\Request;

class MedicamentoController extends Controller
{
    public function index()
    {
        $medicamentos = Medicamento::all();
        return view('medicamentos.index', compact('medicamentos'));
    }

    public function create()
    {
        return view('medicamentos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'             => 'required',
            'fabricante'         => 'required',
            'gramaje'            => 'required',
            'tipo_administracion'=> 'required',
            'proveedor'          => 'required',
            'lote'               => 'required',
            'fecha_expiracion'   => 'required|date',
        ]);

        Medicamento::create($request->only([
            'nombre','fabricante','gramaje',
            'tipo_administracion','proveedor','lote','fecha_expiracion',
        ]));

        return redirect()->route('medicamentos.index')
            ->with('success', 'Medicamento registrado correctamente.');
    }

    public function show(string $id)
    {
        $medicamento = Medicamento::findOrFail($id);
        return view('medicamentos.show', compact('medicamento'));
    }

    public function edit(string $id)
    {
        $medicamento = Medicamento::findOrFail($id);
        return view('medicamentos.edit', compact('medicamento'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nombre'             => 'required',
            'fabricante'         => 'required',
            'gramaje'            => 'required',
            'tipo_administracion'=> 'required',
            'proveedor'          => 'required',
            'lote'               => 'required',
            'fecha_expiracion'   => 'required|date',
        ]);

        Medicamento::findOrFail($id)->update($request->only([
            'nombre','fabricante','gramaje',
            'tipo_administracion','proveedor','lote','fecha_expiracion',
        ]));

        return redirect()->route('medicamentos.index')
            ->with('success', 'Medicamento actualizado correctamente.');
    }

    public function destroy(string $id)
    {
        // Solo el gerente puede eliminar
        if (auth()->user()->role !== 'gerente') {
            return redirect()->route('medicamentos.index')
                ->with('warning', 'No tienes permisos para eliminar medicamentos.');
        }

        Medicamento::findOrFail($id)->delete();

        return redirect()->route('medicamentos.index')
            ->with('success', 'Medicamento eliminado correctamente.');
    }
}
