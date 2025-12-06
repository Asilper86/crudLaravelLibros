@extends('plantillas.base')
@section('titulo')
    Editar Autores
@endsection
@section('cabecera')
    Editar Autor
@endsection
@section('contenido')
    <div class="max-w-4xl mx-auto p-8 bg-white shadow-2xl rounded-xl">
        <h2 class="text-3xl font-extrabold text-gray-900 mb-8 border-b pb-4">
             Editar Autor
        </h2>

        <form action="{{ route('authors.update', $author) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <label for="nombre" class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-user text-indigo-500 mr-2"></i>Nombre
                    </label>
                    <div class="relative rounded-md shadow-sm">
                        <input type="text" name="nombre" id="nombre" value="{{ @old('nombre', $author->nombre) }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 transition duration-150">
                    </div>
                    <x-pintar-error nomError="nombre"/>

                </div>

                <div>
                    <label for="apellidos" class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-users text-indigo-500 mr-2"></i>Apellidos
                    </label>
                    <div class="relative rounded-md shadow-sm">
                        <input type="text" name="apellidos" id="apellidos" value="{{ @old('apellidos', $author->apellidos) }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 transition duration-150">
                    </div>
                    <x-pintar-error nomError="apellidos"/>

                </div>

            </div>

            <div>
                <label for="pais" class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-globe-americas text-indigo-500 mr-2"></i>País
                </label>
                <div class="relative rounded-md shadow-sm">
                    <input type="text" name="pais" id="pais" value="{{ @old('pais', $author->pais) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 transition duration-150">
                </div>
                <x-pintar-error nomError="pais"/>

            </div>

            <div class="pt-4 flex justify-end space-x-4">

                <a href="{{ route('authors.index') }}" {{-- Reemplazar # con la ruta de la página de listado --}}
                    class="flex justify-center items-center px-6 py-3 border border-gray-300 text-base font-medium rounded-lg shadow-sm text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150 ease-in-out">
                    <i class="fas fa-times mr-2"></i>
                    Cancelar
                </a>

                <button type="submit"
                    class="flex justify-center items-center px-6 py-3 border border-transparent text-base font-medium rounded-lg shadow-lg text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150 ease-in-out">
                    <i class="fas fa-plus mr-2"></i>
                    Guardar Autor
                </button>
            </div>
        </form>
    </div>
@endsection
