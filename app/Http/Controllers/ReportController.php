<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Borrowing;
use App\Models\Fine;
use App\Models\Member;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    private const TIMEZONE = 'Asia/Makassar';

    public function inventory(Request $request)
    {
        $books = Book::query()
            ->with(['category', 'author', 'publisher'])
            ->withCount([
                'copies',
                'copies as available_count' => fn (Builder $q) => $q->where('status', 'available'),
                'copies as borrowed_count' => fn (Builder $q) => $q->where('status', 'borrowed'),
                'copies as reserved_count' => fn (Builder $q) => $q->where('status', 'reserved'),
                'copies as maintenance_count' => fn (Builder $q) => $q->where('status', 'maintenance'),
                'copies as lost_count' => fn (Builder $q) => $q->where('status', 'lost'),
                'copies as good_condition_count' => fn (Builder $q) => $q->where('condition', 'good'),
                'copies as fair_condition_count' => fn (Builder $q) => $q->where('condition', 'fair'),
                'copies as damaged_condition_count' => fn (Builder $q) => $q->where('condition', 'damaged'),
            ])
            ->orderBy('title')
            ->get();

        if ($request->query('export') === 'csv') {
            return $this->streamCsv(
                'laporan-inventaris-buku.csv',
                ['No', 'Judul Buku', 'ISBN', 'Kategori', 'Penulis', 'Total Eksemplar', 'Tersedia', 'Dipinjam', 'Direservasi', 'Perawatan', 'Hilang', 'Kondisi Baik', 'Kondisi Cukup', 'Kondisi Rusak'],
                $books->values()->map(fn (Book $book, int $index) => [
                    $index + 1,
                    $book->title,
                    $book->isbn ?? '-',
                    $book->category?->name ?? '-',
                    $book->author?->name ?? '-',
                    $book->copies_count,
                    $book->available_count,
                    $book->borrowed_count,
                    $book->reserved_count,
                    $book->maintenance_count,
                    $book->lost_count,
                    $book->good_condition_count,
                    $book->fair_condition_count,
                    $book->damaged_condition_count,
                ])->all()
            );
        }

        $copySummary = [
            'total_books' => $books->count(),
            'total_copies' => BookCopy::count(),
            'available' => BookCopy::where('status', 'available')->count(),
            'borrowed' => BookCopy::where('status', 'borrowed')->count(),
            'damaged_or_lost' => BookCopy::where(function (Builder $q) {
                $q->where('condition', 'damaged')->orWhere('status', 'lost');
            })->count(),
        ];

        return view('reports.inventory', [
            'title' => 'Laporan Inventaris Buku & Eksemplar',
            'books' => $books,
            'summary' => $copySummary,
        ]);
    }

    public function circulations(Request $request)
    {
        $startDate = $request->query('start_date', now(self::TIMEZONE)->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', now(self::TIMEZONE)->toDateString());

        $start = Carbon::parse($startDate, self::TIMEZONE)->startOfDay();
        $end = Carbon::parse($endDate, self::TIMEZONE)->endOfDay();

        $borrowings = Borrowing::query()
            ->with(['member.user', 'bookCopy.book'])
            ->whereBetween('borrowed_at', [$start, $end])
            ->latest('borrowed_at')
            ->get();

        if ($request->query('export') === 'csv') {
            return $this->streamCsv(
                'laporan-sirkulasi.csv',
                ['No', 'Kode Peminjaman', 'Anggota', 'Kode Anggota', 'Judul Buku', 'Kode Eksemplar', 'Tanggal Pinjam', 'Jatuh Tempo', 'Tanggal Kembali', 'Status'],
                $borrowings->values()->map(fn (Borrowing $item, int $index) => [
                    $index + 1,
                    $item->borrowing_code,
                    $item->member?->user?->name ?? '-',
                    $item->member?->member_code ?? '-',
                    $item->bookCopy?->book?->title ?? '-',
                    $item->bookCopy?->inventory_code ?? '-',
                    $item->borrowed_at?->timezone(self::TIMEZONE)->format('Y-m-d H:i') ?? '-',
                    $item->due_date?->format('Y-m-d') ?? '-',
                    $item->returned_at?->timezone(self::TIMEZONE)->format('Y-m-d H:i') ?? '-',
                    $item->status_label,
                ])->all()
            );
        }

        $summary = [
            'total' => $borrowings->count(),
            'active' => $borrowings->whereIn('status', ['borrowed', 'overdue'])->count(),
            'returned' => $borrowings->where('status', 'returned')->count(),
            'overdue_or_lost' => $borrowings->whereIn('status', ['overdue', 'lost'])->count(),
        ];

        return view('reports.circulations', [
            'title' => 'Laporan Sirkulasi Peminjaman & Pengembalian',
            'borrowings' => $borrowings,
            'summary' => $summary,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ]);
    }

    public function fines(Request $request)
    {
        $status = $request->query('status', '');
        $startDate = $request->query('start_date', '');
        $endDate = $request->query('end_date', '');

        $fines = Fine::query()
            ->with(['member.user', 'borrowing.bookCopy.book'])
            ->when($status !== '', fn (Builder $q) => $q->where('status', $status))
            ->when($startDate !== '' && $endDate !== '', function (Builder $q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [
                    Carbon::parse($startDate, self::TIMEZONE)->startOfDay(),
                    Carbon::parse($endDate, self::TIMEZONE)->endOfDay(),
                ]);
            })
            ->latest()
            ->get();

        if ($request->query('export') === 'csv') {
            return $this->streamCsv(
                'laporan-denda.csv',
                ['No', 'Kode Pinjam', 'Anggota', 'Judul Buku', 'Jenis Denda', 'Hari Terlambat', 'Nominal (Rp)', 'Status', 'Tanggal Bayar'],
                $fines->values()->map(fn (Fine $fine, int $index) => [
                    $index + 1,
                    $fine->borrowing?->borrowing_code ?? '-',
                    $fine->member?->user?->name ?? '-',
                    $fine->borrowing?->bookCopy?->book?->title ?? '-',
                    $fine->fine_type_label,
                    $fine->late_days,
                    $fine->amount,
                    $fine->status_label,
                    $fine->paid_at?->timezone(self::TIMEZONE)->format('Y-m-d H:i') ?? '-',
                ])->all()
            );
        }

        $summary = [
            'total_amount' => $fines->sum('amount'),
            'paid_amount' => $fines->where('status', 'paid')->sum('amount'),
            'unpaid_amount' => $fines->where('status', 'unpaid')->sum('amount'),
            'waived_amount' => $fines->where('status', 'waived')->sum('amount'),
        ];

        return view('reports.fines', [
            'title' => 'Laporan Keterlambatan & Pemasukan Denda',
            'fines' => $fines,
            'summary' => $summary,
            'status' => $status,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ]);
    }

    public function popular(Request $request)
    {
        $popularBooks = Book::query()
            ->with(['category', 'author'])
            ->withCount('borrowings')
            ->withAvg('visibleReviews as average_rating', 'rating')
            ->orderByDesc('borrowings_count')
            ->orderBy('title')
            ->limit(20)
            ->get();

        $activeMembers = Member::query()
            ->with('user')
            ->withCount('borrowings')
            ->orderByDesc('borrowings_count')
            ->orderBy('member_code')
            ->limit(20)
            ->get();

        if ($request->query('export') === 'csv') {
            return $this->streamCsv(
                'laporan-buku-terpopuler.csv',
                ['No', 'Judul Buku', 'Kategori', 'Penulis', 'Total Dipinjam', 'Rata-rata Rating'],
                $popularBooks->values()->map(fn (Book $book, int $index) => [
                    $index + 1,
                    $book->title,
                    $book->category?->name ?? '-',
                    $book->author?->name ?? '-',
                    $book->borrowings_count,
                    number_format((float) ($book->average_rating ?? 0), 1),
                ])->all()
            );
        }

        return view('reports.popular', [
            'title' => 'Laporan Buku Terpopuler & Anggota Paling Aktif',
            'popularBooks' => $popularBooks,
            'activeMembers' => $activeMembers,
        ]);
    }

    /**
     * @param  array<int, string>  $headers
     * @param  array<int, array<int, mixed>>  $rows
     */
    private function streamCsv(string $filename, array $headers, array $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($headers, $rows): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fputcsv($handle, $headers);
            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }
            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
