<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            ['title' => 'Clean Code', 'author' => 'Robert C. Martin', 'year' => 2008],
            ['title' => 'The Pragmatic Programmer', 'author' => 'Andrew Hunt', 'year' => 1999],
            ['title' => 'Refactoring', 'author' => 'Martin Fowler', 'year' => 1999],
            ['title' => 'Design Patterns', 'author' => 'Erich Gamma', 'year' => 1994],
            ['title' => 'You Don’t Know JS', 'author' => 'Kyle Simpson', 'year' => 2015],
        ];

        foreach ($books as $b) {
            Book::create($b);
        }
    }
}
