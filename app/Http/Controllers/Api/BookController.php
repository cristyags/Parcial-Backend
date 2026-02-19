<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
<<<<<<< HEAD
    /**
     * GET /api/books
     * Filtros: title, isbn, status
     */
=======
>>>>>>> a53added1940a65d0c1b897bc25baf4565c0e15d
    public function index(Request $request)
    {
        $query = Book::query();

<<<<<<< HEAD
        // 🔎 Filtro por título (PostgreSQL usa ILIKE)
        if ($request->filled('title')) {
            $query->where('title', 'ilike', '%' . $request->title . '%');
        }

        // 🔎 Filtro por ISBN (exacto)
=======
        if ($request->filled('title')) {
            $query->where('title', 'ilike', '%' . $request->title . '%'); // Postgres
        }

>>>>>>> a53added1940a65d0c1b897bc25baf4565c0e15d
        if ($request->filled('isbn')) {
            $query->where('isbn', $request->isbn);
        }

<<<<<<< HEAD
        // 🔎 Filtro por status (true/false/1/0)
        if ($request->has('status')) {
            $status = filter_var(
                $request->status,
                FILTER_VALIDATE_BOOLEAN,
                FILTER_NULL_ON_FAILURE
            );

=======
        if ($request->has('status')) {
            // acepta 1/0, true/false, "1"/"0"
            $status = filter_var($request->status, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
>>>>>>> a53added1940a65d0c1b897bc25baf4565c0e15d
            if (!is_null($status)) {
                $query->where('status', $status);
            }
        }

<<<<<<< HEAD
        // 📌 Ordenar por ID descendente (más nuevos primero)
        $query->orderByDesc('id');

        // 📄 Paginación (mejor práctica)
        $books = $query->paginate(10);

        return BookResource::collection($books);
    }

    /**
     * GET /api/books/{book}
     */
    public function show(Book $book)
    {
        return new BookResource($book);
=======
        return BookResource::collection($query->get());
>>>>>>> a53added1940a65d0c1b897bc25baf4565c0e15d
    }
}
