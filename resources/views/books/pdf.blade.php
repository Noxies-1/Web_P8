<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Buku</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #111827;
        }

        h1 {
            margin: 0;
            text-align: center;
            font-size: 18px;
        }

        .subtitle {
            margin-top: 6px;
            margin-bottom: 18px;
            text-align: center;
            font-size: 11px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #9ca3af;
            padding: 6px;
            vertical-align: top;
        }

        th {
            background: #e5e7eb;
            font-weight: bold;
            text-align: left;
        }

        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
    <h1>Laporan Data Buku</h1>
    <div class="subtitle">
        Dicetak pada {{ now()->format('d-m-Y H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="22%">Judul</th>
                <th width="16%">Penulis</th>
                <th width="8%">Tahun</th>
                <th width="16%">Penerbit</th>
                <th width="12%">Kota</th>
                <th width="12%">Rak</th>
                <th width="10%">Kategori</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($books as $book)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->author }}</td>
                    <td class="text-center">{{ $book->year }}</td>
                    <td>{{ $book->publisher }}</td>
                    <td>{{ $book->city }}</td>
                    <td>{{ $book->bookshelf->name ?? '-' }}</td>
                    <td>{{ $book->category->category ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Tidak ada data buku.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
