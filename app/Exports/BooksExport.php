<?php

namespace App\Exports;

use App\Models\Book;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BooksExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    public function collection()
    {
        return Book::with(['bookshelf', 'category'])
            ->orderBy('title')
            ->get();
    }

    public function headings(): array
    {
        return [
            'judul',
            'penulis',
            'tahun',
            'penerbit',
            'kota',
            'kode_rak',
            'nama_rak',
            'kategori',
        ];
    }

    public function map($book): array
    {
        return [
            $book->title,
            $book->author,
            $book->year,
            $book->publisher,
            $book->city,
            $book->bookshelf->code ?? '-',
            $book->bookshelf->name ?? '-',
            $book->category->category ?? '',
        ];
    }
}
