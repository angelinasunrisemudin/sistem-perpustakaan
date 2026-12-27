<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Bukti Peminjaman Buku - {{ $borrowing->borrowing_code ?? '-' }}</title>
    <style>
        :root {
            color-scheme: light;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 24px 12px;
            font-family: 'Courier New', Courier, monospace;
            background: #f3f4f6;
            color: #111827;
            font-size: 13px;
            line-height: 1.45;
        }

        .receipt-actions {
            max-width: 420px;
            margin: 0 auto 14px;
            display: flex;
            justify-content: flex-end;
            gap: 8px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 6px;
            border: 1px solid #d1d5db;
            background: #ffffff;
            color: #111827;
            font-family: system-ui, -apple-system, sans-serif;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-primary {
            background: #111827;
            border-color: #111827;
            color: #ffffff;
        }

        .receipt {
            max-width: 420px;
            margin: 0 auto;
            background: #ffffff;
            padding: 20px 18px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
        }

        .receipt-header {
            text-align: center;
            padding-bottom: 12px;
            border-bottom: 1px dashed #9ca3af;
        }

        .app-name {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .receipt-title {
            margin: 4px 0 0;
            font-size: 13px;
            font-weight: 700;
        }

        .receipt-meta {
            margin-top: 4px;
            font-size: 11px;
            color: #4b5563;
        }

        .section {
            padding: 10px 0;
            border-bottom: 1px dashed #9ca3af;
        }

        .row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 4px;
        }

        .row:last-child {
            margin-bottom: 0;
        }

        .label {
            color: #4b5563;
            flex-shrink: 0;
        }

        .value {
            text-align: right;
            font-weight: 700;
            word-break: break-word;
        }

        .block-item {
            margin-bottom: 6px;
        }

        .block-item:last-child {
            margin-bottom: 0;
        }

        .block-label {
            font-size: 11px;
            color: #4b5563;
        }

        .block-value {
            font-weight: 700;
        }

        .receipt-footer {
            padding-top: 12px;
            text-align: center;
            font-size: 11px;
            color: #4b5563;
        }

        @page {
            size: auto;
            margin: 8mm;
        }

        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }

            .no-print {
                display: none !important;
            }

            .receipt {
                max-width: 100%;
                border: none;
                box-shadow: none;
                padding: 0;
            }
        }
    </style>
</head>

<body>
    <div class="receipt-actions no-print">
        <button type="button" class="btn" onclick="window.close()">Tutup</button>
        <button type="button" class="btn btn-primary" onclick="window.print()">Cetak Struk</button>
    </div>

    <main class="receipt">
        <header class="receipt-header">
            <h1 class="app-name">{{ $setting?->app_name ?? config('app.name', 'Sistem Perpustakaan') }}</h1>
            <p class="receipt-title">BUKTI PEMINJAMAN BUKU</p>
            <div class="receipt-meta">Dicetak: {{ now()->translatedFormat('d M Y, H:i') }}</div>
        </header>

        <section class="section">
            <div class="row">
                <span class="label">Kode Pinjam</span>
                <span class="value">{{ $borrowing->borrowing_code ?? '-' }}</span>
            </div>
            <div class="row">
                <span class="label">Status</span>
                <span class="value">{{ $borrowing->status_label ?? '-' }}</span>
            </div>
            <div class="row">
                <span class="label">Petugas</span>
                <span class="value">{{ $borrowing->processor?->name ?? '-' }}</span>
            </div>
        </section>

        <section class="section">
            <div class="row">
                <span class="label">Peminjam</span>
                <span class="value">{{ $borrowing->member?->user?->name ?? '-' }}</span>
            </div>
            <div class="row">
                <span class="label">Kode Anggota</span>
                <span class="value">{{ $borrowing->member?->member_code ?? '-' }}</span>
            </div>
        </section>

        <section class="section">
            <div class="block-item">
                <div class="block-label">Judul Buku</div>
                <div class="block-value">{{ $borrowing->bookCopy?->book?->title ?? '-' }}</div>
            </div>
            <div class="row">
                <span class="label">Kode Eksemplar</span>
                <span class="value">{{ $borrowing->bookCopy?->inventory_code ?? '-' }}</span>
            </div>
        </section>

        <section class="section">
            <div class="row">
                <span class="label">Tgl Pinjam</span>
                <span class="value">{{ $borrowing->borrowed_at?->translatedFormat('d M Y, H:i') ?? '-' }}</span>
            </div>
            <div class="row">
                <span class="label">Jatuh Tempo</span>
                <span class="value">{{ $borrowing->due_date?->translatedFormat('d M Y') ?? '-' }}</span>
            </div>
            <div class="row">
                <span class="label">Tgl Kembali</span>
                <span class="value">{{ $borrowing->returned_at?->translatedFormat('d M Y, H:i') ?? '-' }}</span>
            </div>
            <div class="row">
                <span class="label">Perpanjangan</span>
                <span class="value">{{ $borrowing->extended_count ?? 0 }} kali</span>
            </div>
            @if ($borrowing->return_condition_label)
                <div class="row">
                    <span class="label">Kondisi Kembali</span>
                    <span class="value">{{ $borrowing->return_condition_label }}</span>
                </div>
            @endif
        </section>

        @if ($borrowing->fines && $borrowing->fines->isNotEmpty())
            <section class="section">
                <div class="block-label" style="margin-bottom: 4px;">Denda Terkait</div>
                @foreach ($borrowing->fines as $fine)
                    <div class="row">
                        <span class="label">{{ $fine->fine_type_label ?? '-' }} ({{ $fine->status_label ?? '-' }})</span>
                        <span class="value">{{ $fine->formatted_amount ?? '-' }}</span>
                    </div>
                @endforeach
            </section>
        @endif

        @if (!empty($borrowing->notes))
            <section class="section">
                <div class="block-item">
                    <div class="block-label">Catatan</div>
                    <div class="block-value">{{ $borrowing->notes }}</div>
                </div>
            </section>
        @endif

        <footer class="receipt-footer">
            <div>Harap kembalikan buku tepat waktu sesuai tanggal jatuh tempo.</div>
            <div>Terima kasih telah menggunakan layanan perpustakaan.</div>
        </footer>
    </main>
</body>

</html>
