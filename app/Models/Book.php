<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'isbn',
        'copies_total',
        'copies_available',
        'status',
    ];
<<<<<<< HEAD

    public function loans()
{
    return $this->hasMany(Loan::class);
}

=======
>>>>>>> a53added1940a65d0c1b897bc25baf4565c0e15d
}
