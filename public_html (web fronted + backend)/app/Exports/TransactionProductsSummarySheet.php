<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class TransactionProductsSummarySheet implements FromArray, WithHeadings, WithCustomStartCell, WithTitle, WithEvents
{
    protected $products;
    protected $meta;
    protected $rows = [];
    protected $totalOmzet = 0;

    public function __construct(array $products, array $meta = [])
    {
        $this->products = $products;
        $this->meta = $meta;

        $this->totalOmzet = array_sum(array_column($products, 'total_amount'));

        $no = 1;
        foreach ($this->products as $item) {
            $percent = $this->totalOmzet > 0 ? ($item['total_amount'] / $this->totalOmzet) : 0;
            $unitPrice = isset($item['unit_price']) && $item['unit_price'] > 0
                ? (float) $item['unit_price']
                : ($item['qty'] > 0 ? (float) ($item['total_amount'] / $item['qty']) : 0);

            $this->rows[] = [
                'no'           => $no++,
                'nama_produk'  => $item['name'],
                'tipe'         => $item['type'],
                'harga_satuan' => $unitPrice,
                'qty'          => (int) $item['qty'],
                'total_amount' => (float) $item['total_amount'],
                'percent'      => $percent,
            ];
        }
    }

    public function startCell(): string
    {
        return 'A7';
    }

    public function array(): array
    {
        return $this->rows;
    }

    public function headings(): array
    {
        return [
            'NO',
            'NAMA PRODUK / PAKET BUNDLING',
            'TIPE PRODUK',
            'HARGA SATUAN (RP)',
            'JUMLAH TERJUAL (QTY)',
            'TOTAL OMZET PRODUK (RP)',
            'KONTRIBUSI OMZET (%)',
        ];
    }

    public function title(): string
    {
        return 'Ringkasan Produk Terjual';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // --- HEADER PERUSAHAAN (Baris 2 - 4) ---
                $sheet->setCellValue('A2', 'PT. WOWIN PURNOMO PUTERA');
                $sheet->setCellValue('A3', 'REKAPITULASI KUANTITAS DAN NILAI PENJUALAN PRODUK');
                $sheet->setCellValue('A4', 'Periode: ' . $this->meta['period_title'] . ' | Cabang: ' . $this->meta['branch'] . ' | Status: ' . $this->meta['status']);

                $sheet->mergeCells('A2:G2');
                $sheet->mergeCells('A3:G3');
                $sheet->mergeCells('A4:G4');

                $sheet->getStyle('A2')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 13, 'color' => ['argb' => 'FF8B0000']],
                ]);
                $sheet->getStyle('A3')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 11, 'color' => ['argb' => 'FF0F172A']],
                ]);
                $sheet->getStyle('A4')->applyFromArray([
                    'font' => ['size' => 9, 'color' => ['argb' => 'FF475569']],
                ]);

                // Garis pemisah kop
                $sheet->getStyle('A5:G5')->applyFromArray([
                    'borders' => [
                        'bottom' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['argb' => 'FF991B1B']],
                    ],
                ]);

                // Baris kosong 6 untuk spacing
                $sheet->getRowDimension(6)->setRowHeight(8);

                // --- STYLING HEADER TABEL (Baris 7, Kolom A s/d G) ---
                $sheet->getRowDimension(7)->setRowHeight(26);
                $sheet->getStyle('A7:G7')->applyFromArray([
                    'font' => [
                        'bold'  => true,
                        'size'  => 9.5,
                        'color' => ['argb' => 'FFFFFFFF'],
                    ],
                    'fill' => [
                        'fillType'   => Fill::FILL_SOLID,
                        'startColor' => ['argb' => 'FF1E293B'], // Dark Slate
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical'   => Alignment::VERTICAL_CENTER,
                    ],
                    'borders' => [
                        'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FF334155']],
                    ],
                ]);

                // --- DATA ROWS (Baris 8 onwards) ---
                $count = count($this->rows);
                $startRow = 8;
                $endRow = $startRow + max(0, $count - 1);

                if ($count > 0) {
                    for ($r = $startRow; $r <= $endRow; $r++) {
                        $isOdd = ($r % 2 === 1);
                        if ($isOdd) {
                            $sheet->getStyle("A{$r}:G{$r}")->getFill()
                                ->setFillType(Fill::FILL_SOLID)
                                ->getStartColor()->setARGB('FFF8FAFC');
                        }

                        $sheet->getStyle("A{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                        $sheet->getStyle("B{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                        $sheet->getStyle("C{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                        $sheet->getStyle("D{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                        $sheet->getStyle("E{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                        $sheet->getStyle("F{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                        $sheet->getStyle("G{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                        $sheet->getStyle("A{$r}:G{$r}")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
                    }

                    // Number formats
                    $sheet->getStyle("D{$startRow}:D{$endRow}")->getNumberFormat()->setFormatCode('"Rp "#,##0');
                    $sheet->getStyle("E{$startRow}:E{$endRow}")->getNumberFormat()->setFormatCode('#,##0');
                    $sheet->getStyle("F{$startRow}:F{$endRow}")->getNumberFormat()->setFormatCode('"Rp "#,##0');
                    $sheet->getStyle("G{$startRow}:G{$endRow}")->getNumberFormat()->setFormatCode('0.00%');

                    $sheet->getStyle("A{$startRow}:G{$endRow}")->applyFromArray([
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => Border::BORDER_THIN,
                                'color'       => ['argb' => 'FFE2E8F0'],
                            ],
                        ],
                    ]);
                }

                // --- GRAND TOTAL ROW ---
                $totalRow = $count > 0 ? ($endRow + 1) : 8;
                $sheet->setCellValue("A{$totalRow}", 'TOTAL KESELURUHAN:');
                $sheet->mergeCells("A{$totalRow}:D{$totalRow}");

                if ($count > 0) {
                    $sheet->setCellValue("E{$totalRow}", "=SUM(E{$startRow}:E{$endRow})");
                    $sheet->setCellValue("F{$totalRow}", "=SUM(F{$startRow}:F{$endRow})");
                    $sheet->setCellValue("G{$totalRow}", "=SUM(G{$startRow}:G{$endRow})");
                } else {
                    $sheet->setCellValue("E{$totalRow}", 0);
                    $sheet->setCellValue("F{$totalRow}", 0);
                    $sheet->setCellValue("G{$totalRow}", 0);
                }

                $sheet->getRowDimension($totalRow)->setRowHeight(24);
                $sheet->getStyle("A{$totalRow}:G{$totalRow}")->applyFromArray([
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
                $sheet->getStyle("E{$totalRow}:G{$totalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                $sheet->getStyle("E{$totalRow}")->getNumberFormat()->setFormatCode('#,##0');
                $sheet->getStyle("F{$totalRow}")->getNumberFormat()->setFormatCode('"Rp "#,##0');
                $sheet->getStyle("G{$totalRow}")->getNumberFormat()->setFormatCode('0.00%');

                // Lebar kolom rapi
                $colWidths = [
                    'A' => 6,   // NO
                    'B' => 38,  // PRODUK
                    'C' => 18,  // TIPE
                    'D' => 20,  // HARGA SATUAN
                    'E' => 22,  // QTY
                    'F' => 26,  // OMZET
                    'G' => 20,  // PERSEN
                ];

                foreach ($colWidths as $col => $w) {
                    $sheet->getColumnDimension($col)->setWidth($w);
                }

                $sheet->setShowGridlines(true);
            },
        ];
    }
}
