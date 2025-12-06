@extends('plantillas.base')
@section('titulo')
    Listado de Autores
@endsection
@section('cabecera')
    Listado de Autores
@endsection
@section('contenido')
    <div class="flex flex-row-reverse">
        <a href="{{ route('authors.create') }}" class="text-white font-bold p-2 bg-green-500 hover:bg-green-700 rounded mb-2">
            <i class="fas fa-add"></i>NUEVO
        </a>
    </div>
    <div class="w-full overflow-x-auto shadow-xl rounded-lg border border-gray-200">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        ID
                    </th>
                    <th scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Nombre
                    </th>
                    <th scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Apellidos
                    </th>
                    <th scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        País
                    </th>
                    <th scope="col"
                        class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Acciones
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach ($authors as $item)
                    <tr class="hover:bg-indigo-50 transition duration-150 ease-in-out">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ $item->id }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $item->nombre }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $item->apellidos }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $item->pais }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                            <form action="{{ route('authors.destroy', $item) }}" method="POST">
                                @csrf
                                @method("DELETE")
                                <a href="{{ route('authors.edit', $item) }}">
                                    <i class="fas fa-edit text-blue-500 hover:text-lg"></i>
                                </a>
                                <button onclick="confirm('Quieres eliminarlo definitivamente?')">
                                    <i class="fas fa-trash text-blue-500 hover:text-lg"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{ $authors->links() }}
    </div>
@endsection
@section('misAlertas')
<x-mensajes/>
@endsection
