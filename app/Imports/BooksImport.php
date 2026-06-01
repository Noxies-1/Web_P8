<?php

namespace App\Imports;

use App\Models\Book;
use App\Models\Bookshelf;
use App\Models\Category;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class BooksImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
{
    public function collection(Collection $rows): void
    {
        foreach ($rows as $index => $row) {
            $data = $this->normalizeRow($row);

            Validator::make($data, [
                'title' => ['required', 'string', 'max:255'],
                'author' => ['required', 'string', 'max:255'],
                'year' => ['required', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
                'publisher' => ['required', 'string', 'max:255'],
                'city' => ['required', 'string', 'max:255'],
                'bookshelf_name' => ['required', 'string', 'max:255'],
                'bookshelf_code' => ['nullable', 'string', 'max:10'],
                'category_name' => ['nullable', 'string', 'max:255'],
            ], [], [
                'title' => 'judul baris ' . ($index + 2),
                'author' => 'penulis baris ' . ($index + 2),
                'year' => 'tahun baris ' . ($index + 2),
                'publisher' => 'penerbit baris ' . ($index + 2),
                'city' => 'kota baris ' . ($index + 2),
                'bookshelf_name' => 'nama rak baris ' . ($index + 2),
                'bookshelf_code' => 'kode rak baris ' . ($index + 2),
                'category_name' => 'kategori baris ' . ($index + 2),
            ])->validate();

            $bookshelf = $this->findOrCreateBookshelf(
                $data['bookshelf_code'],
                $data['bookshelf_name']
            );

            $category = null;
            if ($data['category_name'] !== '') {
                $category = Category::firstOrCreate([
                    'category' => $data['category_name'],
                ]);
            }

            $book = Book::firstOrNew([
                'title' => $data['title'],
                'author' => $data['author'],
            ]);

            $book->year = $data['year'];
            $book->publisher = $data['publisher'];
            $book->city = $data['city'];
            $book->bookshelf_id = $bookshelf->id;
            $book->category_id = $category?->id;

            if (! $book->exists || ! $book->cover) {
                $book->cover = 'covers/default.jpg';
            }

            $book->save();
        }
    }

    private function normalizeRow(Collection $row): array
    {
        return [
            'title' => $this->value($row, ['judul', 'title']),
            'author' => $this->value($row, ['penulis', 'author']),
            'year' => (int) $this->value($row, ['tahun', 'year']),
            'publisher' => $this->value($row, ['penerbit', 'publisher']),
            'city' => $this->value($row, ['kota', 'city']),
            'bookshelf_code' => $this->value($row, ['kode_rak', 'bookshelf_code', 'code']),
            'bookshelf_name' => $this->value($row, ['nama_rak', 'rak', 'bookshelf', 'bookshelf_name']),
            'category_name' => $this->value($row, ['kategori', 'category', 'category_name']),
        ];
    }

    private function value(Collection $row, array $keys): string
    {
        foreach ($keys as $key) {
            if ($row->has($key) && $row[$key] !== null) {
                return trim((string) $row[$key]);
            }
        }

        return '';
    }

    private function findOrCreateBookshelf(string $code, string $name): Bookshelf
    {
        if ($code !== '') {
            return Bookshelf::firstOrCreate(
                ['code' => strtoupper($code)],
                ['name' => $name]
            );
        }

        $bookshelf = Bookshelf::where('name', $name)->first();

        if ($bookshelf) {
            return $bookshelf;
        }

        return Bookshelf::create([
            'code' => $this->generateBookshelfCode($name),
            'name' => $name,
        ]);
    }

    private function generateBookshelfCode(string $name): string
    {
        $baseCode = strtoupper(Str::limit(
            preg_replace('/[^A-Za-z0-9]/', '', $name),
            8,
            ''
        ));

        if ($baseCode === '') {
            $baseCode = 'RAK';
        }

        $code = $baseCode;
        $counter = 1;

        while (Bookshelf::where('code', $code)->exists()) {
            $suffix = (string) $counter;
            $code = substr($baseCode, 0, 10 - strlen($suffix)) . $suffix;
            $counter++;
        }

        return $code;
    }
}
