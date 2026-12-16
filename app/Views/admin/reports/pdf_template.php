<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan TIKETIN - <?= esc($startDate) ?> s/d <?= esc($endDate) ?></title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; font-size: 12px; color: #222; margin: 24px; }
        .header { border-bottom: 2px solid #111; padding-bottom: 12px; margin-bottom: 20px; display: flex; justify-content: space-between; }
        .header h2 { margin: 0 0 4px 0; font-size: 20px; letter-spacing: 0.5px; }
        .meta { font-size: 11px; color: #555; line-height: 1.5; }
        .summary-box { display: flex; gap: 20px; margin-bottom: 20px; background: #f8f9fa; padding: 12px 16px; border: 1px solid #ddd; }
        .summary-item strong { display: block; font-size: 15px; margin-top: 2px; color: #000; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #212529; color: #fff; font-size: 11px; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .footer { margin-top: 32px; display: flex; justify-content: flex-end; }
        .sign-box { text-align: center; width: 200px; }
        .sign-space { height: 60px; }
        .no-print { margin-bottom: 16px; padding: 10px; background: #fff3cd; border: 1px solid #ffeeba; }
        @media print {
            .no-print { display: none; }
            body { margin: 0; }
        }
    </style>
</head>
<body>

<div class="no-print">
    <strong>Pratinjau Dokumen PDF:</strong> Jika dialog cetak tidak muncul otomatis, tekan <b>Ctrl+P / Cmd+P</b> lalu pilih <b>Save as PDF</b>.
    <button onclick="window.print()" style="margin-left:10px; padding:4px 12px; cursor:pointer;">Simpan PDF Sekarang</button>
</div>

<div class="header">
    <div>
        <h2>LAPORAN PENJUALAN TIKET — TIKETIN</h2>
        <div class="meta">
            Acara: <strong><?= esc($selectedEventName) ?></strong><br>
            Periode Transaksi: <strong><?= esc($startDate) ?></strong> s/d <strong><?= esc($endDate) ?></strong>
        </div>
    </div>
    <div class="meta" style="text-align: right;">
        Dicetak oleh: <strong><?= esc($printedBy) ?></strong><br>
        Waktu Cetak: <?= esc($printedAt) ?> WIB
    </div>
</div>

<div class="summary-box">
    <div class="summary-item">
        Total Transaksi Lunas
        <strong><?= count($transactions) ?> Transaksi</strong>
    </div>
    <div class="summary-item">
        Total Tiket Terjual
        <strong><?= number_format($totalTickets) ?> Tiket</strong>
    </div>
    <div class="summary-item">
        Total Pendapatan Bersih
        <strong>Rp <?= number_format($totalRevenue, 0, ',', '.') ?></strong>
    </div>
</div>

<table>
    <thead>
        <tr>
            <th class="text-center" style="width: 30px;">No</th>
            <th>Kode Booking</th>
            <th>Tanggal</th>
            <th>Pembeli</th>
            <th>Acara & Kategori</th>
            <th class="text-center">Qty</th>
            <th>Metode</th>
            <th class="text-right">Total Bayar</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($transactions)): ?>
            <tr>
                <td colspan="8" class="text-center">Tidak ada data transaksi lunas pada periode ini.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($transactions as $i => $row): ?>
                <tr>
                    <td class="text-center"><?= $i + 1 ?></td>
                    <td><?= esc($row['booking_code']) ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($row['booking_date'])) ?></td>
                    <td><?= esc($row['customer_name']) ?><br><small><?= esc($row['customer_email']) ?></small></td>
                    <td><?= esc($row['event_name']) ?><br><small>Kategori: <?= esc($row['ticket_name']) ?></small></td>
                    <td class="text-center"><?= (int) $row['quantity'] ?></td>
                    <td><?= esc($row['payment_method'] ?? '-') ?></td>
                    <td class="text-right">Rp <?= number_format($row['total_amount'], 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<div class="footer">
    <div class="sign-box">
        <div>Mengetahui,</div>
        <div class="sign-space"></div>
        <div><strong><?= esc($printedBy) ?></strong><br>Administrator Sistem</div>
    </div>
</div>

<script>
    window.onload = function() {
        window.print();
    };
</script>
</body>
</html>