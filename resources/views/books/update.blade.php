@extends('plantillas.base')
@section('titulo')
    Añadir Nuevo Libro
@endsection
@section('cabecera')
@endsection
@section('contenido')
    <form method="POST" action="{{ route('books.update', $book) }}"
        class="max-w-xl mx-auto p-4 sm:p-6 bg-white shadow-xl rounded-lg mt-10">
        @csrf
        @method('PUT')
        <h2 class="text-2xl font-bold mb-6 text-gray-800 flex items-center">
            <i class="fas fa-book-medical mr-3 text-indigo-600"></i>
            Actualizar Libro
        </h2>

        <div class="mb-5">
            <label for="titulo" class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-heading mr-2 text-indigo-500"></i>
                Título del Libro
            </label>
            <input type="text" id="titulo" name="titulo" placeholder="Introduce el título aquí" value="{{ @old('titulo', $book->titulo) }}"
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out">
            <x-pintar-error nomError="titulo"/>
        </div>

        <div class="mb-5">
            <label for="resumen" class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-file-alt mr-2 text-indigo-500"></i>
                Resumen / Sinopsis
            </label>
            <textarea id="resumen" name="resumen" rows="4" placeholder="Escribe un breve resumen del contenido del libro"
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 resize-none transition duration-150 ease-in-out">{{ @old('resumen', $book->resumen) }}</textarea>
                <x-pintar-error nomError="resumen"/>
        </div>

        <div class="mb-5">
            <label class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-building mr-2 text-indigo-500"></i>
                Editorial
            </label>
            <div class="flex flex-wrap space-x-6">

                <div class="flex items-center">
                    <input id="editorial-a" name="editorial" type="radio" value="Editorial 1" @checked(@old('editorial', $book->editorial) == 'Editorial 1')
                        class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300">
                    <label for="editorial-a" class="ml-2 block text-sm text-gray-900">
                        Editorial 1
                    </label>
                </div>

                <div class="flex items-center">
                    <input id="editorial-b" name="editorial" type="radio" value="Editorial 2" @checked(@old('editorial', $book->editorial) == 'Editorial 2')
                        class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300">
                    <label for="editorial-b" class="ml-2 block text-sm text-gray-900">
                        Editorial 2
                    </label>
                </div>

                <div class="flex items-center">
                    <input id="editorial-c" name="editorial" type="radio" value="Editorial 3" @checked(@old('editorial', $book->editorial) == 'Editorial 3')
                        class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300">
                    <label for="editorial-c" class="ml-2 block text-sm text-gray-900">
                        Editorial 3
                    </label>
                </div>

            </div>
            <x-pintar-error nomError="editorial"/>
        </div>

        <div class="mb-5">
            <label class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-star mr-2 text-indigo-500"></i>
                Valoración
            </label>
            <div class="flex flex-wrap space-x-6">
                <div class="flex items-center">
                    <input id="valoracion-buena" name="valoracion" type="radio" value="Buena" @checked(@old('valoracion', $book->valoracion) == 'Buena')
                        class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300">
                    <label for="valoracion-buena" class="ml-2 block text-sm text-gray-900">
                        Buena
                    </label>
                </div>
                <div class="flex items-center">
                    <input id="valoracion-regular" name="valoracion" type="radio" value="Regular" @checked(@old('valoracion', $book->valoracion) == 'Regular')
                        class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300">
                    <label for="valoracion-regular" class="ml-2 block text-sm text-gray-900">
                        Regular
                    </label>
                </div>
                <div class="flex items-center">
                    <input id="valoracion-mala" name="valoracion" type="radio" value="Mala" @checked(@old('valoracion', $book->valoracion) == 'Mala')
                        class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300">
                    <label for="valoracion-mala" class="ml-2 block text-sm text-gray-900">
                        Mala
                    </label>
                </div>
            </div>
            <x-pintar-error nomError="valoracion"/>
        </div>

        <div class="mb-6">
            <label for="autor" class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-user-edit mr-2 text-indigo-500"></i>
                Autor
            </label>
            <select id="autor" name="autor_id"
                class="w-full px-3 py-2 border border-gray-300 bg-white rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out">
                <option value="" disabled selected>Selecciona un autor</option>
                @foreach ($authors as $item)
                    <option value="{{ $item->id }}" @selected(@old('autor_id', $book->autor_id)==$item->id)>{{ $item->nombre }} {{ $item->apellidos }}</option>
                @endforeach
            </select>
            <x-pintar-error nomError="autor_id"/>
        </div>

        <div>
            <button type="submit"
                class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150 ease-in-out">
                <i class="fas fa-feather-alt mr-2"></i>
                Guardar Libro
            </button>
        </div>
    </form>
@endsection
@section('misAlertas')
    <x-mensajes />
@endsection
