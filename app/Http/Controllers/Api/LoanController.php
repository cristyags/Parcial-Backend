<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLoanRequest;
use App\Http\Requests\StoreReturnRequest;
use App\Models\Book;
use App\Models\Loan;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    public function index()
    {
        return response()->json(
            Loan::with('book')->orderByDesc('id')->get()
        );
    }

    public function show(Loan $loan)
    {
        return response()->json(
            $loan->load('book')
        );
    }

    public function store(StoreLoanRequest $request)
    {
        $result = DB::transaction(function () use ($request) {

            $book = Book::lockForUpdate()->findOrFail($request->book_id);

            // Validar disponibilidad
            if ($book->copies_available <= 0) {
                return response()->json(['message' => 'No hay existencias disponibles'], 422);
            }

            // Crear préstamo
            $loan = Loan::create([
                'borrower_name' => $request->borrower_name,
                'loan_date' => now(),
                'book_id' => $book->id,
            ]);

            // Actualizar inventario
            $book->copies_available -= 1;

            if ($book->copies_available === 0) {
                $book->status = false;
            }

            $book->save();

            return $loan;
        });

        // Si transaction devolvió JSON error (422), retornarlo
        if ($result instanceof \Illuminate\Http\JsonResponse) {
            return $result;
        }

        return response()->json($result, 201);
    }

    public function return(StoreReturnRequest $request, Loan $loan)
    {
        $result = DB::transaction(function () use ($loan) {

            // Si ya fue devuelto
            if ($loan->return_date !== null) {
                return response()->json(['message' => 'Este préstamo ya fue devuelto'], 422);
            }

            // Bloquear libro para evitar condiciones de carrera
            $book = Book::lockForUpdate()->findOrFail($loan->book_id);

            // Marcar devolución
            $loan->return_date = now();
            $loan->save();

            // Sumar inventario
            $book->copies_available += 1;

            // No permitir pasarse del total
            if ($book->copies_available > $book->copies_total) {
                $book->copies_available = $book->copies_total;
            }

            // Si ya hay al menos 1 disponible, status debe ser true
            if ($book->copies_available > 0) {
                $book->status = true;
            }

            $book->save();

            return response()->json([
                'message' => 'Devolución registrada',
                'loan' => $loan->load('book'),
            ], 200);
        });

        // Si transaction devolvió JSON error (422), retornarlo
        if ($result instanceof \Illuminate\Http\JsonResponse) {
            return $result;
        }

        return $result;
    }
}
