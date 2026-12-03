<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class TransactionRecapExport implements WithMultipleSheets
{
    protected $orders;
    protected $meta;
    protected $productSummary;

    public function __construct($orders, array $meta = [])
    {
        $this->orders = $orders;
        $this->meta = array_merge([
            'period_title' => 'Semua Periode',
            'period_type'  => 'custom',
            'start_date'   => null,
            'end_date'     => null,
            'branch'       => 'Semua Cabang',
            'status'       => 'Semua Status',
            'payment'      => 'Semua Pembayaran',
            'printed_by'   => 'Super Admin',
            'printed_at'   => now()->format('d/m/Y H:i') . ' WIB',
        ], $meta);

        // Agregasi penjualan per produk dengan harga satuan untuk Sheet 2
        $summary = [];
        foreach ($this->orders as $order) {
            foreach ($order->orderItems as $item) {
                if ($item->bundling_id) {
                    $name = $item->product_name ?: ($item->bundling->nama_bundling ?? 'Paket Bundling #' . $item->bundling_id);
                    $type = 'Paket Bundling';
                    $key = 'B_' . ($item->bundling_id ?: $name);
                } else {
                    $name = optional($item->product)->nama_produk ?? $item->product_name ?? 'Produk Satuan';
                    $type = 'Produk Satuan';
                    $key = 'P_' . ($item->product_id ?: $name);
                }

                $qty = (int) $item->quantity;
                $price = (float) $item->price;

                if (!isset($summary[$key])) {
                    $summary[$key] = [
                        'name'         => $name,
                        'type'         => $type,
                        'unit_price'   => $price,
                        'qty'          => 0,
                        'total_amount' => 0,
                    ];
                }

                $summary[$key]['qty'] += $qty;
                $summary[$key]['total_amount'] += ($qty * $price);
                // Jika harga sebelumnya 0 atau belum terisi, update dengan harga terbaru
                if ($summary[$key]['unit_price'] <= 0 && $price > 0) {
                    $summary[$key]['unit_price'] = $price;
                }
            }
        }

        // Urutkan produk terlaris berdasarkan qty terbanyak
        usort($summary, function ($a, $b) {
            return $b['qty'] <=> $a['qty'];
        });

        $this->productSummary = $summary;
    }

    /**
     * @return array
     */
    public function sheets(): array
    {
        return [
            new TransactionOrdersSheet($this->orders, $this->meta),
            new TransactionProductsSummarySheet($this->productSummary, $this->meta),
        ];
    }
}
