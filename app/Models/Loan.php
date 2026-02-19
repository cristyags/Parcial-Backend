<?php

namespace App\Models;

<<<<<<< HEAD
use Illuminate\Database\Eloquent\Factories\HasFactory;
=======
>>>>>>> a53added1940a65d0c1b897bc25baf4565c0e15d
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
<<<<<<< HEAD
    use HasFactory;

    protected $fillable = [
        'borrower_name',
        'loan_date',
        'return_date',
        'book_id',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }
=======
    //
>>>>>>> a53added1940a65d0c1b897bc25baf4565c0e15d
}
