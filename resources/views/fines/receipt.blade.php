<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Bukti Pembayaran Denda - {{ $fine->borrowing?->borrowing_code ?? ('FINE-' . $fine->id) }}</title>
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

        .total-row {
            font-size: 15px;
            padding-top: 4px;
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
            <p class="receipt-title">BUKTI PEMBAYARAN DENDA</p>
            <div class="receipt-meta">Dicetak: {{ now()->translatedFormat('d M Y, H:i') }}</div>
        </header>

        <section class="section">
            <div class="row">
                <span class="label">No. Denda</span>
                <span class="value">#{{ $fine->id }}</span>
            </div>
            <div class="row">
                <span class="label">Kode Pinjam</span>
                <span class="value">{{ $fine->borrowing?->borrowing_code ?? '-' }}</span>
            </div>
            <div class="row">
                <span class="label">Status</span>
                <span class="value">{{ $fine->status_label ?? '-' }}</span>
            </div>
            <div class="row">
                <span class="label">Petugas</span>
                <span class="value">{{ $fine->paidBy?->name ?? '-' }}</span>
            </div>
        </section>

        <section class="section">
            <div class="row">
                <span class="label">Anggota</span>
                <span class="value">{{ $fine->member?->user?->name ?? '-' }}</span>
            </div>
            <div class="row">
                <span class="label">Kode Anggota</span>
                <span class="value">{{ $fine->member?->member_code ?? '-' }}</span>
            </div>
        </section>

        <section class="section">
            <div class="block-item">
                <div class="block-label">Judul Buku</div>
                <div class="block-value">{{ $fine->borrowing?->bookCopy?->book?->title ?? '-' }}</div>
            </div>
            <div class="row">
                <span class="label">Kode Eksemplar</span>
                <span class="value">{{ $fine->borrowing?->bookCopy?->inventory_code ?? '-' }}</span>
            </div>
        </section>

        <section class="section">
            <div class="row">
                <span class="label">Jenis Denda</span>
                <span class="value">{{ $fine->fine_type_label ?? '-' }}</span>
            </div>
            <div class="row">
                <span class="label">Keterlambatan</span>
                <span class="value">{{ ($fine->late_days ?? 0) > 0 ? $fine->late_days . ' hari' : '-' }}</span>
            </div>
            <div class="row">
                <span class="label">Tarif Harian</span>
                <span class="value">Rp {{ number_format((int) ($fine->daily_rate ?? 0), 0, ',', '.') }}</span>
            </div>
            <div class="row">
                <span class="label">Tgl Dibuat</span>
                <span class="value">{{ $fine->created_at?->translatedFormat('d M Y, H:i') ?? '-' }}</span>
            </div>
            <div class="row">
                <span class="label">Tgl Diproses</span>
                <span class="value">{{ $fine->paid_at?->translatedFormat('d M Y, H:i') ?? '-' }}</span>
            </div>
        </section>

        <section class="section">
            <div class="row total-row">
                <span class="label">TOTAL DENDA</span>
                <span class="value">{{ $fine->formatted_amount ?? '-' }}</span>
            </div>
        </section>

        @if (!empty($fine->notes))
            <section class="section">
                <div class="block-item">
                    <div class="block-label">Catatan</div>
                    <div class="block-value">{{ $fine->notes }}</div>
                </div>
            </section>
        @endif

        <footer class="receipt-footer">
            <div>Simpan struk ini sebagai bukti transaksi denda perpustakaan.</div>
            <div>Terima kasih.</div>
        </footer>
    </main>
</body>

</html>
