<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::query();

        if ($request->filled('title')) {
            $query->where('title', 'ilike', '%' . $request->title . '%'); // Postgres
        }

        if ($request->filled('isbn')) {
            $query->where('isbn', $request->isbn);
        }

        if ($request->has('status')) {
            // acepta 1/0, true/false, "1"/"0"
            $status = filter_var($request->status, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if (!is_null($status)) {
                $query->where('status', $status);
            }
        }

        return BookResource::collection($query->get());
    }
}
