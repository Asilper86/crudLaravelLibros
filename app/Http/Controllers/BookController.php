<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = Book::with('authors')->orderByDesc('id')->paginate(10);
        return view('books.index', compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $authors = Author::all();
        return view('books.create', compact('authors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(self::validaciones());
        Book::create($request->all());
        return redirect()->route('books.index')->with('mensaje', 'Libro Guardado');
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book)
    {
        $authors = Author::select('id', 'nombre', 'apellidos')->orderBy('nombre')->get();
        return view('books.update', compact('authors','book'));
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        $request->validate(self::validaciones($book->id));
        $book->update($request->all());
        return redirect()->route('books.index')->with('mensaje', 'Libro Actualizado');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('books.index')->with('mensaje', 'Libro Borrado');
    }

    private static function validaciones(?int $id=null):array{
        return[
            'titulo'=>['required', 'min:5', 'max:30', 'unique:books,titulo'.$id],
            'resumen'=>['required', 'string', 'min:10', 'max:500'],
            'editorial'=>['required', 'in:Editorial 1,Editorial 2,Editorial 3'],
            'valoracion'=>['required', 'in:Buena,Regular,Mala'],
            'autor_id'=>['required', 'exists:authors,id']
        ];
        
        
    
    }
}
