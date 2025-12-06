@extends('plantillas.base')
@section('titulo')
    Listado de Libros
@endsection
@section('cabecera')
    Listado de Libros
@endsection
@section('contenido')
    <div class="flex flex-row-reverse">
        <a href="{{ route('books.create') }}" class="bg-indigo-600 rounded-lg text-bold text-white p-2 mb-2 hover:bg-indigo-800">
            <i class="fas fa-add"></i>NUEVO
        </a>
    </div>
    <div class="overflow-x-auto bg-white shadow-xl rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-indigo-600">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                        ID
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                        Título
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                        Resumen
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                        Editorial
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                        Autor
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                        Acciones
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach ($books as $book)
                    <tr class="hover:bg-indigo-50 transition duration-150">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ $book->id }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                            {{ $book->titulo }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate">
                            {{ $book->resumen }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                            {{ $book->editorial }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                            {{ $book->authors->nombre ?? '' }} {{ $book->authors->apellidos ?? '' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <form action="{{ route('books.destroy', $book) }} " method="POST">
                                @csrf
                                @method('DELETE')
                                <a href="{{ route('books.edit', $book) }}">
                                    <i class="fas fa-edit text-indigo-600 hover:text-xl"></i>
                                </a>
                                <button type="submit" onclick="confirm('Borrar definitivamente?')">
                                    <i class="fas fa-trash text-indigo-600 hover:text-xl"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach

            </tbody>
        </table>
        <div class="mt-1">
            {{ $books->links() }}
        </div>
    </div>
@endsection
@section('misAlertas')
    <x-mensajes />
@endsection
