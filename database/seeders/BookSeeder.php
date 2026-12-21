<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BookSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed categories and dummy books for CV KMO Indonesia.
     */
    public function run(): void
    {
        $categoryNames = [
            'Teknologi & Komputer',
            'Bisnis & Ekonomi',
            'Sastra & Fiksi',
            'Pendidikan',
            'Desain & Seni',
        ];

        $categories = [];
        foreach ($categoryNames as $name) {
            $categories[$name] = Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name],
            );
        }

        $books = [
            [
                'category_id' => $categories['Teknologi & Komputer']->id,
                'code' => 'BK-0001',
                'title' => 'Analisis & Perancangan Sistem Informasi',
                'author' => 'Dr. Andi Wijaya, M.Kom.',
                'isbn' => '978-623-1001-01-1',
                'pages' => 320,
                'synopsis' => 'Panduan komprehensif analisis dan perancangan sistem informasi modern.',
                'print_type' => 'reguler',
                'price' => 95000,
                'stock' => 128,
                'min_stock' => 30,
            ],
            [
                'category_id' => $categories['Teknologi & Komputer']->id,
                'code' => 'BK-0002',
                'title' => 'Pemrograman Web Modern',
                'author' => 'Budi Santoso, S.T., M.T.',
                'isbn' => '978-623-1001-02-8',
                'pages' => 280,
                'synopsis' => 'Membangun aplikasi web fullstack dengan arsitektur API modern.',
                'print_type' => 'reguler',
                'price' => 110000,
                'stock' => 84,
                'min_stock' => 30,
            ],
            [
                'category_id' => $categories['Bisnis & Ekonomi']->id,
                'code' => 'BK-0003',
                'title' => 'Manajemen Operasional Modern',
                'author' => 'Prof. Siti Rahayu, M.M.',
                'isbn' => '978-623-1001-03-5',
                'pages' => 256,
                'synopsis' => 'Strategi efisiensi rantai pasok dan operasional perusahaan.',
                'print_type' => 'reguler',
                'price' => 87000,
                'stock' => 22,
                'min_stock' => 25,
            ],
            [
                'category_id' => $categories['Desain & Seni']->id,
                'code' => 'BK-0004',
                'title' => 'Prinsip Desain Grafis Kontemporer',
                'author' => 'Rina Kusuma, M.Ds.',
                'isbn' => '978-623-1001-04-2',
                'pages' => 210,
                'synopsis' => 'Eksplorasi tipografi, komposisi visual, dan identitas merek.',
                'print_type' => 'pod',
                'price' => 135000,
                'stock' => 30,
                'min_stock' => 10,
            ],
            [
                'category_id' => $categories['Desain & Seni']->id,
                'code' => 'BK-0005',
                'title' => 'UI/UX Design untuk Pemula',
                'author' => 'Dimas Pratama, S.Ds.',
                'isbn' => '978-623-1001-05-9',
                'pages' => 195,
                'synopsis' => 'Langkah praktis merancang antarmuka dan pengalaman pengguna digital.',
                'print_type' => 'pod',
                'price' => 120000,
                'stock' => 18,
                'min_stock' => 8,
            ],
        ];

        foreach ($books as $bookData) {
            Book::updateOrCreate(
                ['code' => $bookData['code']],
                $bookData,
            );
        }
    }
}
