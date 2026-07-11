@extends('layouts.app')

@section('content')
<div class="w-full mx-auto my-6 px-4 sm:px-6 lg:px-8"
     style="max-width: 850px;">

    <h2 class="text-2xl font-bold text-gray-800 mb-2">
        Crear Nuevo Producto
    </h2>

    <div class="mb-6">
        <a href="{{ route('productos.index') }}"
           class="text-blue-600 hover:text-blue-800 font-medium inline-flex items-center gap-1">
            ← Volver a la lista
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 md:p-8">

        <form action="{{ route('productos.store') }}" method="POST">
            @csrf

            <div class="mb-5">
                <label for="nombre"
                       class="block text-sm font-semibold text-gray-700 mb-2">
                    Nombre del Producto:
                </label>

                <input
                    type="text"
                    name="nombre"
                    id="nombre"
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    required
                >
            </div>

            <div class="mb-5">
                <label for="descripcion"
                       class="block text-sm font-semibold text-gray-700 mb-2">
                    Descripción:
                </label>

                <textarea
                    name="descripcion"
                    id="descripcion"
                    rows="4"
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                ></textarea>
            </div>

            <div class="mb-6">
                <label for="precio"
                       class="block text-sm font-semibold text-gray-700 mb-2">
                    Precio:
                </label>

                <input
                    type="number"
                    name="precio"
                    id="precio"
                    step="0.01"
                    min="0"
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    required
                >
            </div>

            <div class="flex justify-end">
                <button
                    type="submit"
                    class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 px-6 rounded-md transition duration-150 ease-in-out shadow-sm"
                >
                    Guardar Producto
                </button>
            </div>

        </form>
    </div>
</div>
@endsection