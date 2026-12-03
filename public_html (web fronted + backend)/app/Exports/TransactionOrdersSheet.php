<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class TransactionOrdersSheet implements FromArray, WithHeadings, WithCustomStartCell, WithTitle, WithEvents, WithStrictNullComparison
{
    protected $orders;
    protected $meta;
    protected $rows = [];
    protected $summaryMetrics = [];

    public function __construct($orders, array $meta = [])
    {
        $this->orders = $orders;
        $this->meta = $meta;

        $no = 1;
        $totalQtyAll = 0;
        $totalSubtotalProdukAll = 0;
        $totalOmzetAll = 0;
        $totalOngkirAll = 0;
        $totalPotonganAll = 0;
        $totalOngkirSetelahDiskonAll = 0;
        $lunasCount = 0;

        foreach ($this->orders as $order) {
            // Detail Pelanggan
            $namaPelanggan = $order->user->nama_lengkap ?? $order->user->username ?? 'Guest / Anonim';
            $noHp = $order->user->membership->no_hp ?? $order->user->email ?? '-';
            if (is_string($noHp) && preg_match('/^[0-9]+$/', $noHp) && !str_starts_with($noHp, "'")) {
                $noHpFormatted = "'" . $noHp;
            } else {
                $noHpFormatted = $noHp;
            }

            $cabang = $order->user->kantor_cabang ?? 'Pusat (Trenggalek)';
            $alamat = $order->alamat ?: ($order->user->membership->alamat ?? '-');

            // Rincian Item Produk, Qty, Harga Satuan, dan Subtotal per Item
            $itemLines = [];
            $orderTotalQty = 0;
            $orderSubtotalProduk = 0;

            if (isset($order->orderItems)) {
                foreach ($order->orderItems as $idx => $item) {
                    if ($item->bundling_id) {
                        $pName = $item->product_name ?: ($item->bundling->nama_bundling ?? 'Paket Bundling');
                    } else {
                        $pName = optional($item->product)->nama_produk ?? $item->product_name ?? 'Produk Satuan';
                    }
                    $qty = (int) $item->quantity;
                    $unitPrice = (float) $item->price;
                    $itemSubtotal = $qty * $unitPrice;

                    $orderTotalQty += $qty;
                    $orderSubtotalProduk += $itemSubtotal;

                    $itemLines[] = ($idx + 1) . ". {$pName} - {$qty} pcs @ Rp " . number_format($unitPrice, 0, ',', '.') . " = Rp " . number_format($itemSubtotal, 0, ',', '.');
                }
            }
            $rincianProduk = count($itemLines) > 0 ? implode("\n", $itemLines) : '-';

            // Label Status & Metode
            $paymentMethodLabel = match (strtolower($order->payment_method ?? '')) {
                'transfer' => 'Transfer Bank',
                'cod'      => 'Bayar di Tempat (COD)',
                'midtrans' => 'Payment Gateway',
                default    => ucfirst($order->payment_method ?? '-')
            };

            $paymentStatusLabel = match (strtolower($order->payment_status ?? '')) {
                'paid'                 => 'Lunas',
                'waiting_confirmation' => 'Verifikasi Bukti',
                'pending'              => 'Belum Bayar',
                'rejected'             => 'Bukti Ditolak',
                'expired'              => 'Kadaluarsa',
                default                => ucfirst($order->payment_status ?? '-')
            };

            $orderStatusLabel = match (strtolower($order->status ?? '')) {
                'completed' => 'Selesai',
                'shipped'   => 'Dalam Pengiriman',
                'paid'      => 'Diproses (Lunas)',
                'pending'   => 'Menunggu Bayar',
                'canceled'  => 'Dibatalkan',
                default     => ucfirst($order->status ?? '-')
            };

            // Angka Keuangan Lengkap
            $ongkir = (float) ($order->shipping_cost ?? 0);
            $diskonOngkir = (float) ($order->shipping_discount ?? 0);
            $ongkirSetelahDiskon = max(0.0, $ongkir - $diskonOngkir);
            $potongan = (float) (($order->potongan_poin ?? 0) + ($order->total_potongan_retur ?? 0) + $diskonOngkir);
            $totalNominal = (float) ($order->total ?? 0);

            $totalQtyAll += $orderTotalQty;
            $totalSubtotalProdukAll += $orderSubtotalProduk;
            $totalOmzetAll += $totalNominal;
            $totalOngkirAll += $ongkir;
            $totalPotonganAll += $potongan;
            $totalOngkirSetelahDiskonAll += $ongkirSetelahDiskon;

            if (strtolower($order->payment_status ?? '') === 'paid') {
                $lunasCount++;
            }

            $createdAt = $order->created_at ? $order->created_at->format('d/m/Y H:i') : '-';

            $this->rows[] = [
                'no'                    => $no++,
                'tanggal'               => $createdAt,
                'invoice'               => $order->invoice_number ?? '-',
                'nama_pelanggan'        => $namaPelanggan,
                'no_hp'                 => $noHpFormatted,
                'cabang'                => $cabang,
                'alamat'                => $alamat,
                'rincian_produk'        => $rincianProduk,
                'total_qty'             => $orderTotalQty,
                'metode_bayar'          => $paymentMethodLabel,
                'status_bayar'          => $paymentStatusLabel,
                'status_pesanan'        => $orderStatusLabel,
                'subtotal_produk'       => $orderSubtotalProduk,
                'ongkir'                => $ongkir,
                'potongan'              => $potongan,
                'ongkir_setelah_diskon' => $ongkirSetelahDiskon,
                'total_nominal'         => $totalNominal,
            ];
        }

        $this->summaryMetrics = [
            'total_transaksi'             => count($this->orders),
            'total_omzet'                 => $totalOmzetAll,
            'total_subtotal'              => $totalSubtotalProdukAll,
            'total_qty'                   => $totalQtyAll,
            'total_ongkir'                => $totalOngkirAll,
            'total_potongan'              => $totalPotonganAll,
            'total_ongkir_setelah_diskon' => $totalOngkirSetelahDiskonAll,
            'lunas_count'                 => $lunasCount,
        ];
    }

    public function startCell(): string
    {
        return 'A11';
    }

    public function array(): array
    {
        return $this->rows;
    }

    public function headings(): array
    {
        return [
            'NO',
            'TANGGAL & WAKTU',
            'NO. INVOICE',
            'NAMA PELANGGAN / MITRA',
            'NO. WHATSAPP',
            'KANTOR CABANG',
            'ALAMAT PENGIRIMAN',
            'RINCIAN PRODUK, QTY & HARGA',
            'TOTAL QTY',
            'METODE BAYAR',
            'STATUS BAYAR',
            'STATUS ORDER',
            'SUBTOTAL PRODUK (RP)',
            'ONGKIR (RP)',
            'POTONGAN (RP)',
            'TOTAL ONGKIR SETELAH DISKON (RP)',
            'TOTAL TRANSAKSI (RP)',
        ];
    }

    public function title(): string
    {
        return 'Rekap Transaksi';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // --- LOGO PERUSAHAAN (Kiri Atas A1) ---
                $logoPath = public_path('images/wwn-cr.png');
                if (!file_exists($logoPath)) {
                    $logoPath = public_path('images/mywowin_logo.png');
                }

                if (file_exists($logoPath)) {
                    $drawing = new Drawing();
                    $drawing->setName('Logo Wowin');
                    $drawing->setDescription('Logo PT Wowin Purnomo Putera');
                    $drawing->setPath($logoPath);
                    $drawing->setHeight(52);
                    $drawing->setCoordinates('A1');
                    $drawing->setOffsetX(8);
                    $drawing->setOffsetY(4);
                    $drawing->setWorksheet($sheet);
                }

                // --- KOP RESMI PERUSAHAAN (Kolom B s/d Q) ---
                $sheet->setCellValue('B2', 'PT. WOWIN PURNOMO PUTERA');
                $sheet->setCellValue('B3', 'Produsen Kecap Tradisional Khas Trenggalek, Saus Sambal & Bumbu Masak Nusantara Sejak 1980');
                $sheet->setCellValue('B4', 'Pabrik & Kantor Pusat: Jl. Raya Pogalan No. 07, Duwet, Kec. Pogalan, Kab. Trenggalek | Web: mywowin.com');

                $sheet->mergeCells('B2:Q2');
                $sheet->mergeCells('B3:Q3');
                $sheet->mergeCells('B4:Q4');

                $sheet->getStyle('B2')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 14, 'color' => ['argb' => 'FF8B0000']],
                ]);
                $sheet->getStyle('B3')->applyFromArray([
                    'font' => ['italic' => true, 'size' => 9, 'color' => ['argb' => 'FF475569']],
                ]);
                $sheet->getStyle('B4')->applyFromArray([
                    'font' => ['size' => 8.5, 'color' => ['argb' => 'FF64748B']],
                ]);

                // Garis pemisah kop surat (Border tebal di baris 5)
                $sheet->getStyle('A5:Q5')->applyFromArray([
                    'borders' => [
                        'bottom' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['argb' => 'FF991B1B']],
                    ],
                ]);

                // --- JUDUL LAPORAN (Baris 6) ---
                $sheet->setCellValue('A6', 'LAPORAN REKAPITULASI TRANSAKSI PENJUALAN');
                $sheet->mergeCells('A6:Q6');
                $sheet->getStyle('A6')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 13, 'color' => ['argb' => 'FF0F172A']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                // --- KOTAK METADATA & FILTER (Baris 7 - 8) ---
                $sheet->setCellValue('A7', 'Periode Rekap:');
                $sheet->setCellValue('B7', $this->meta['period_title']);
                $sheet->setCellValue('E7', 'Kantor Cabang:');
                $sheet->setCellValue('F7', $this->meta['branch']);
                $sheet->setCellValue('I7', 'Status Pesanan:');
                $sheet->setCellValue('J7', $this->meta['status']);
                $sheet->setCellValue('N7', 'Dicetak Oleh:');
                $sheet->setCellValue('O7', $this->meta['printed_by']);

                $sheet->setCellValue('A8', 'Status Bayar:');
                $sheet->setCellValue('B8', $this->meta['payment']);
                $sheet->setCellValue('I8', 'Waktu Cetak:');
                $sheet->setCellValue('J8', $this->meta['printed_at']);

                $sheet->getStyle('A7:Q8')->applyFromArray([
                    'font' => ['size' => 9],
                    'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
                ]);
                $sheet->getStyle('A7')->getFont()->setBold(true);
                $sheet->getStyle('E7')->getFont()->setBold(true);
                $sheet->getStyle('I7')->getFont()->setBold(true);
                $sheet->getStyle('N7')->getFont()->setBold(true);
                $sheet->getStyle('A8')->getFont()->setBold(true);
                $sheet->getStyle('I8')->getFont()->setBold(true);

                // --- EXECUTIVE SUMMARY CARDS (Baris 9) ---
                $m = $this->summaryMetrics;
                $sheet->setCellValue('B9', 'Total Pesanan: ' . number_format($m['total_transaksi'], 0, ',', '.') . ' Order');
                $sheet->mergeCells('B9:D9');

                $sheet->setCellValue('F9', 'Total Omzet: Rp ' . number_format($m['total_omzet'], 0, ',', '.'));
                $sheet->mergeCells('F9:H9');

                $sheet->setCellValue('J9', 'Item Terjual: ' . number_format($m['total_qty'], 0, ',', '.') . ' Pcs');
                $sheet->mergeCells('J9:L9');

                $sheet->setCellValue('N9', 'Lunas: ' . number_format($m['lunas_count'], 0, ',', '.') . ' Pesanan');
                $sheet->mergeCells('N9:Q9');

                $sheet->getStyle('B9:Q9')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 9.5],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical'   => Alignment::VERTICAL_CENTER,
                    ],
                    'borders' => [
                        'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFCBD5E1']],
                    ],
                ]);
                $sheet->getStyle('B9:D9')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF1F5F9');
                $sheet->getStyle('F9:H9')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFECFDF5');
                $sheet->getStyle('F9:H9')->getFont()->getColor()->setARGB('FF047857');
                $sheet->getStyle('J9:L9')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFEFF6FF');
                $sheet->getStyle('J9:L9')->getFont()->getColor()->setARGB('FF1D4ED8');
                $sheet->getStyle('N9:Q9')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFFEF3C7');
                $sheet->getStyle('N9:Q9')->getFont()->getColor()->setARGB('FFB45309');

                // Baris kosong 10 untuk spacing
                $sheet->getRowDimension(10)->setRowHeight(10);

                // --- STYLING HEADER TABEL (Baris 11, Kolom A s/d Q) ---
                $sheet->getRowDimension(11)->setRowHeight(32);
                $sheet->getStyle('A11:Q11')->applyFromArray([
                    'font' => [
                        'bold'  => true,
                        'size'  => 9.5,
                        'color' => ['argb' => 'FFFFFFFF'],
                    ],
                    'fill' => [
                        'fillType'   => Fill::FILL_SOLID,
                        'startColor' => ['argb' => 'FF1E293B'], // Dark Slate modern
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical'   => Alignment::VERTICAL_CENTER,
                        'wrapText'   => true,
                    ],
                    'borders' => [
                        'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FF334155']],
                    ],
                ]);

                // --- DATA ROWS (Baris 12 s/d ...) ---
                $count = count($this->rows);
                $startRow = 12;
                $endRow = $startRow + max(0, $count - 1);

                if ($count > 0) {
                    for ($r = $startRow; $r <= $endRow; $r++) {
                        // Zebra striping
                        $isOdd = ($r % 2 === 1);
                        if ($isOdd) {
                            $sheet->getStyle("A{$r}:Q{$r}")->getFill()
                                ->setFillType(Fill::FILL_SOLID)
                                ->getStartColor()->setARGB('FFF8FAFC');
                        }

                        // Alignments
                        $sheet->getStyle("A{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                        $sheet->getStyle("B{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                        $sheet->getStyle("C{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                        $sheet->getStyle("C{$r}")->getFont()->setBold(true);
                        $sheet->getStyle("D{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                        $sheet->getStyle("E{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                        $sheet->getStyle("F{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                        $sheet->getStyle("G{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                        $sheet->getStyle("G{$r}")->getAlignment()->setWrapText(true);
                        $sheet->getStyle("H{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                        $sheet->getStyle("H{$r}")->getAlignment()->setWrapText(true);
                        $sheet->getStyle("I{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                        $sheet->getStyle("J{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                        $sheet->getStyle("K{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                        $sheet->getStyle("L{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                        $sheet->getStyle("M{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                        $sheet->getStyle("N{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                        $sheet->getStyle("O{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                        $sheet->getStyle("P{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                        $sheet->getStyle("Q{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                        $sheet->getStyle("Q{$r}")->getFont()->setBold(true);

                        // Vertical align center
                        $sheet->getStyle("A{$r}:Q{$r}")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
                    }

                    // Number formats
                    $sheet->getStyle("I{$startRow}:I{$endRow}")->getNumberFormat()->setFormatCode('#,##0');
                    $sheet->getStyle("M{$startRow}:Q{$endRow}")->getNumberFormat()->setFormatCode('"Rp "#,##0');

                    // Borders data table
                    $sheet->getStyle("A{$startRow}:Q{$endRow}")->applyFromArray([
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => Border::BORDER_THIN,
                                'color'       => ['argb' => 'FFE2E8F0'],
                            ],
                        ],
                    ]);
                }

                // --- GRAND TOTAL ROW ---
                $totalRow = $count > 0 ? ($endRow + 1) : 12;
                $sheet->setCellValue("A{$totalRow}", 'TOTAL KESELURUHAN:');
                $sheet->mergeCells("A{$totalRow}:H{$totalRow}");

                if ($count > 0) {
                    $sheet->setCellValue("I{$totalRow}", "=SUM(I{$startRow}:I{$endRow})");
                    $sheet->setCellValue("M{$totalRow}", "=SUM(M{$startRow}:M{$endRow})");
                    $sheet->setCellValue("N{$totalRow}", "=SUM(N{$startRow}:N{$endRow})");
                    $sheet->setCellValue("O{$totalRow}", "=SUM(O{$startRow}:O{$endRow})");
                    $sheet->setCellValue("P{$totalRow}", "=SUM(P{$startRow}:P{$endRow})");
                    $sheet->setCellValue("Q{$totalRow}", "=SUM(Q{$startRow}:Q{$endRow})");
                } else {
                    $sheet->setCellValue("I{$totalRow}", 0);
                    $sheet->setCellValue("M{$totalRow}", 0);
                    $sheet->setCellValue("N{$totalRow}", 0);
                    $sheet->setCellValue("O{$totalRow}", 0);
                    $sheet->setCellValue("P{$totalRow}", 0);
                    $sheet->setCellValue("Q{$totalRow}", 0);
                }

                $sheet->getRowDimension($totalRow)->setRowHeight(24);
                $sheet->getStyle("A{$totalRow}:Q{$totalRow}")->applyFromArray([
                    'font' => [
                        'bold'  => true,
                        'size'  => 10,
                        'color' => ['argb' => 'FF0F172A'],
                    ],
                    'fill' => [
                        'fillType'   => Fill::FILL_SOLID,
                        'startColor' => ['argb' => 'FFE2E8F0'],
                    ],
                    'borders' => [
                        'top'    => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FF475569']],
                        'bottom' => ['borderStyle' => Border::BORDER_DOUBLE, 'color' => ['argb' => 'FF0F172A']],
                    ],
                    'alignment' => [
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                $sheet->getStyle("A{$totalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getStyle("I{$totalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getStyle("M{$totalRow}:Q{$totalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                $sheet->getStyle("I{$totalRow}")->getNumberFormat()->setFormatCode('#,##0');
                $sheet->getStyle("M{$totalRow}:Q{$totalRow}")->getNumberFormat()->setFormatCode('"Rp "#,##0');

                // --- FOOTER TANDA TANGAN (Kanan Bawah) ---
                $signRow = $totalRow + 2;
                $sheet->setCellValue("P{$signRow}", 'Trenggalek, ' . now()->format('d F Y'));
                $sheet->setCellValue("P" . ($signRow + 1), 'Mengetahui & Menyetujui,');
                $sheet->setCellValue("P" . ($signRow + 2), 'Superadmin Operasional');
                $sheet->setCellValue("P" . ($signRow + 5), '( PT WOWIN PURNOMO PUTERA )');

                $sheet->mergeCells("P{$signRow}:Q{$signRow}");
                $sheet->mergeCells("P" . ($signRow + 1) . ":Q" . ($signRow + 1));
                $sheet->mergeCells("P" . ($signRow + 2) . ":Q" . ($signRow + 2));
                $sheet->mergeCells("P" . ($signRow + 5) . ":Q" . ($signRow + 5));

                $sheet->getStyle("P{$signRow}:Q" . ($signRow + 5))->applyFromArray([
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                    'font'      => ['size' => 9],
                ]);
                $sheet->getStyle("P" . ($signRow + 5))->getFont()->setBold(true);

                // --- COLUMN WIDTHS (Lebar kolom proporsional & presisi) ---
                $colWidths = [
                    'A' => 6,   // NO
                    'B' => 19,  // TANGGAL
                    'C' => 22,  // INVOICE
                    'D' => 28,  // NAMA
                    'E' => 17,  // NO HP
                    'F' => 18,  // CABANG
                    'G' => 34,  // ALAMAT
                    'H' => 48,  // RINCIAN PRODUK, QTY & HARGA
                    'I' => 12,  // TOTAL QTY
                    'J' => 18,  // METODE BAYAR
                    'K' => 16,  // STATUS BAYAR
                    'L' => 18,  // STATUS ORDER
                    'M' => 22,  // SUBTOTAL PRODUK
                    'N' => 18,  // ONGKIR
                    'O' => 18,  // POTONGAN
                    'P' => 24,  // TOTAL ONGKIR SETELAH DISKON
                    'Q' => 22,  // TOTAL TRANSAKSI
                ];

                foreach ($colWidths as $col => $w) {
                    $sheet->getColumnDimension($col)->setWidth($w);
                }

                $sheet->setShowGridlines(true);
            },
        ];
    }
}
