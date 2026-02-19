<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $classics = [
            [
                'title' => 'Don Quijote de la Mancha',
                'description' => 'Aventuras de un caballero loco',
                'isbn' => '9788424115531',
                'copies_total' => 5,
                'copies_available' => 5,
                'status' => true,
            ],
            [
                'title' => 'Cien años de soledad',
                'description' => 'Historia de la familia Buendía',
                'isbn' => '9780307350435',
                'copies_total' => 3,
                'copies_available' => 3,
                'status' => true,
            ],
            [
                'title' => 'Orgullo y Prejuicio',
                'description' => 'Novela de costumbres y amor',
                'isbn' => '9788467040418',
                'copies_total' => 4,
                'copies_available' => 4,
                'status' => true,
            ],
            [
                'title' => 'Crimen y Castigo',
                'description' => 'Dilemas morales y justicia',
                'isbn' => '9788420651330',
                'copies_total' => 2,
                'copies_available' => 2,
                'status' => true,
            ],
            [
                'title' => 'El Principito',
                'description' => 'Relato corto sobre la vida',
                'isbn' => '9780156013987',
                'copies_total' => 10,
                'copies_available' => 10,
                'status' => true,
            ],
            [
                'title' => '1984',
                'description' => 'Distopía política y vigilancia',
                'isbn' => '9788466332514',
                'copies_total' => 6,
                'copies_available' => 6,
                'status' => true,
            ],
            [
                'title' => 'La Odisea',
                'description' => 'Viaje épico de Ulises',
                'isbn' => '9788424924515',
                'copies_total' => 3,
                'copies_available' => 3,
                'status' => true,
            ],
            [
                'title' => 'El Gran Gatsby',
                'description' => 'El sueño americano en los años 20',
                'isbn' => '9788467036411',
                'copies_total' => 4,
                'copies_available' => 4,
                'status' => true,
            ],
            [
                'title' => 'Rayuela',
                'description' => 'Novela experimental de Cortázar',
                'isbn' => '9788420431321',
                'copies_total' => 2,
                'copies_available' => 2,
                'status' => true,
            ],
            [
                'title' => 'Hamlet',
                'description' => 'Tragedia de venganza y duda',
                'isbn' => '9788437600123',
                'copies_total' => 5,
                'copies_available' => 5,
                'status' => true,
            ],
        ];

        foreach ($classics as $book) {
            Book::create($book);
        }

        Book::factory()->count(90)->create();
    }
}
