<?php

namespace App\Http\Controllers;

use App\Models\Mueble;
use App\Models\Proveedor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MuebleController extends Controller
{
    public function index()
    {
        $muebles = Mueble::with('proveedor')->paginate(10);
        return view('muebles.index', compact('muebles'));
    }

    public function create()
    {
        $proveedores = Proveedor::all();
        return view('muebles.create', compact('proveedores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'material' => 'required|string|max:255',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'proveedor_id' => 'required|exists:proveedores,id',
            'imagen' => 'nullable|image|mimes:jpeg,jpg,png|max:2048', // ← CAMBIO AQUÍ
        ]);

        $data = $request->except('imagen');

        if ($request->hasFile('imagen')) {
            $path = $request->file('imagen')->store('muebles', 'public');
            $data['imagen'] = $path;
        }

        Mueble::create($data);

        return redirect()->route('muebles.index')->with('success', 'Mueble creado exitosamente.');
    }

    public function show(Mueble $mueble)
    {
        return view('muebles.show', compact('mueble'));
    }

    public function edit(Mueble $mueble)
    {
        $proveedores = Proveedor::all();
        return view('muebles.edit', compact('mueble', 'proveedores'));
    }

    public function update(Request $request, Mueble $mueble)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'material' => 'required|string|max:255',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'proveedor_id' => 'required|exists:proveedores,id',
            'imagen' => 'nullable|image|mimes:jpeg,jpg,png|max:2048', // ← CAMBIO AQUÍ
        ]);

        $data = $request->except('imagen');

        if ($request->hasFile('imagen')) {
            // Eliminar imagen anterior si existe
            if ($mueble->imagen) {
                Storage::disk('public')->delete($mueble->imagen);
            }
            $path = $request->file('imagen')->store('muebles', 'public');
            $data['imagen'] = $path;
        }

        $mueble->update($data);

        return redirect()->route('muebles.index')->with('success', 'Mueble actualizado exitosamente.');
    }

    public function destroy(Mueble $mueble)
    {
        if ($mueble->imagen) {
            Storage::disk('public')->delete($mueble->imagen);
        }
        $mueble->delete();

        return redirect()->route('muebles.index')->with('success', 'Mueble eliminado exitosamente.');
    }
}