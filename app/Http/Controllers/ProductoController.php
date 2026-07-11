<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Trae todos los productos de la base de datos
        $productos = Producto::all(); 
        
        // Envía los productos a la vista
        return view('productos.index', compact('productos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Muestra el formulario para crear un producto
        return view('productos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validación básica de los campos
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
        ]);

        // Guarda el producto en la base de datos con los datos del formulario
        Producto::create($request->all());

        // Redirecciona a la lista de productos CON MENSAJE DE ÉXITO
        return redirect()->route('productos.index')->with('success', '¡Producto creado exitosamente!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // Busca el producto por su ID
        $producto = Producto::findOrFail($id);
        
        // Muestra el formulario de edición pasando el producto encontrado
        return view('productos.edit', compact('producto'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Validación básica
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
        ]);

        // Busca el producto y lo actualiza
        $producto = Producto::findOrFail($id);
        $producto->update($request->all());

        // Redirecciona a la lista CON MENSAJE DE ÉXITO
        return redirect()->route('productos.index')->with('success', '¡Producto actualizado exitosamente!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // Busca el producto por su ID y lo borra
        $producto = Producto::findOrFail($id);
        $producto->delete();

        // Redirecciona a la lista CON MENSAJE DE ÉXITO
        return redirect()->route('productos.index')->with('success', '¡Producto eliminado correctamente!');
    }
}