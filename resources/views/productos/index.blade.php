@extends('layouts.app')

@section('title', 'Catálogo de Productos')

@section('content')

    <style>
        .encabezado-catalogo {
            display: flex;
            flex-direction: column;
            width: 100%;
            padding-top: 18px;
            margin-bottom: 20px;
        }

        .titulo-catalogo {
            width: 100%;
            margin: 0 0 6px 0;
            color: #000000;
            font-size: 30px;
            font-weight: 800;
            line-height: 1.2;
            text-align: center;
        }

        .boton-agregar {
            align-self: flex-start;
            display: inline-block;
            margin-left: 20px;
            background-color: #2563eb;
            color: white;
            padding: 11px 16px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 700;
            transition: background-color 0.2s ease;
        }

        .boton-agregar:hover {
            background-color: #1d4ed8;
        }

        .tabla-contenedor {
            width: 100%;
            overflow-x: auto;
        }

        .tabla-productos {
            width: 100%;
            border-collapse: collapse;
        }

        .tabla-productos th {
            padding: 12px;
            text-align: left;
            color: #334155;
            font-weight: 700;
        }

        .tabla-productos td {
            padding: 12px;
            border-bottom: 1px solid #e2e8f0;
        }

        @media (max-width: 700px) {
            .encabezado-catalogo {
                padding-top: 14px;
                margin-bottom: 16px;
            }

            .titulo-catalogo {
                font-size: 24px;
                margin-bottom: 6px;
            }

            .boton-agregar {
                margin-left: 10px;
            }
        }
    </style>

    <div class="encabezado-catalogo">

        <h1 class="titulo-catalogo">
            Catálogo de Productos
        </h1>

        <a href="{{ route('productos.create') }}" class="boton-agregar">
            + Agregar Producto
        </a>

    </div>

    <div class="tabla-contenedor">

        <table class="tabla-productos">

            <thead>
                <tr style="background-color: #f1f5f9; border-bottom: 2px solid #cbd5e1;">

                    <th>ID</th>

                    <th>Nombre</th>

                    <th>Descripción</th>

                    <th>Precio</th>

                    <th style="text-align: center;">
                        Acciones
                    </th>

                </tr>
            </thead>

            <tbody>

                @forelse($productos as $producto)

                    <tr>

                        <td style="color: #334155;">
                            {{ $producto->id }}
                        </td>

                        <td style="font-weight: bold; color: #0f172a;">
                            {{ $producto->nombre }}
                        </td>

                        <td style="color: #64748b;">
                            {{ $producto->descripcion }}
                        </td>

                        <td style="color: #0f172a; font-weight: bold;">
                            S/ {{ $producto->precio }}
                        </td>

                        <td style="text-align: center;">

                            <a href="{{ route('productos.edit', $producto->id) }}"
                               style="color: #d97706;
                                      margin-right: 15px;
                                      text-decoration: none;
                                      font-weight: bold;">
                                Editar
                            </a>

                            <form action="{{ route('productos.destroy', $producto->id) }}"
                                  method="POST"
                                  style="display: inline;"
                                  onsubmit="return confirm('¿Estás seguro de eliminar este producto?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        style="color: #dc2626;
                                               background: none;
                                               border: none;
                                               cursor: pointer;
                                               font-size: 16px;
                                               font-weight: bold;
                                               padding: 0;">
                                    Eliminar
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5"
                            style="padding: 30px;
                                   text-align: center;
                                   color: #64748b;">
                            No hay productos registrados aún.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

@endsection