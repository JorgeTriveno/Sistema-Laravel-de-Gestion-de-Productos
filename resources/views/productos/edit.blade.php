@extends('layouts.app')

@section('title', 'Catálogo de Productos')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1 style="margin: 0; color: #1e293b;">Catálogo de Productos</h1>
        <a href="/productos/create" style="background: #2563eb; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; font-weight: bold;">+ Agregar Producto</a>
    </div>

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f1f5f9; border-bottom: 2px solid #cbd5e1;">
                <th style="padding: 12px; text-align: left; color: #475569;">ID</th>
                <th style="padding: 12px; text-align: left; color: #475569;">Nombre</th>
                <th style="padding: 12px; text-align: left; color: #475569;">Descripción</th>
                <th style="padding: 12px; text-align: left; color: #475569;">Precio</th>
                <th style="padding: 12px; text-align: center; color: #475569;">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($productos as $producto)
                <tr style="border-bottom: 1px solid #e2e8f0;">
                    <td style="padding: 12px; color: #334155;">{{ $producto->id }}</td>
                    <td style="padding: 12px; font-weight: bold; color: #0f172a;">{{ $producto->nombre }}</td>
                    <td style="padding: 12px; color: #64748b;">{{ $producto->descripcion }}</td>
                    <td style="padding: 12px; color: #0f172a; font-weight: bold;">S/ {{ $producto->precio }}</td>
                    <td style="padding: 12px; text-align: center;">
                        <a href="/productos/{{ $producto->id }}/edit" style="color: #d97706; margin-right: 15px; text-decoration: none; font-weight: bold;">Editar</a>
                        
                        <form action="/productos/{{ $producto->id }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="color: #dc2626; background: none; border: none; cursor: pointer; font-size: 16px; font-weight: bold; padding: 0;">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="padding: 30px; text-align: center; color: #64748b;">No hay productos registrados aún.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection