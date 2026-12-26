<?php

namespace App\Services;

use Carbon\Carbon;

class InvoiceCalculationService
{
    /**
     * Calculate invoice monetary totals and due date from items and tax settings.
     *
     * @param  array<int, array{amount: int|float}>  $items
     * @return array{
     *     due_date: string,
     *     subtotal_dpp: int,
     *     ppn_amount: int,
     *     total_tagihan: int,
     *     pph23_amount: int,
     *     grand_total: int,
     *     terbilang: string
     * }
     */
    public function calculate(
        array $items,
        string $invoiceDate,
        int $terminDays,
        bool $usePpn,
        float $ppnRate,
        bool $usePph23,
        float $pph23Rate,
    ): array {
        $subtotalDpp = (int) array_sum(array_map(
            static fn (array $item): int => (int) round((float) ($item['amount'] ?? 0)),
            $items,
        ));

        $ppnAmount = $usePpn ? (int) round($subtotalDpp * ($ppnRate / 100)) : 0;
        $totalTagihan = $subtotalDpp + $ppnAmount;
        $pph23Amount = $usePph23 ? (int) round($subtotalDpp * ($pph23Rate / 100)) : 0;
        $grandTotal = max(0, $totalTagihan - $pph23Amount);

        $dueDate = Carbon::parse($invoiceDate)->addDays($terminDays)->toDateString();

        return [
            'due_date' => $dueDate,
            'subtotal_dpp' => $subtotalDpp,
            'ppn_amount' => $ppnAmount,
            'total_tagihan' => $totalTagihan,
            'pph23_amount' => $pph23Amount,
            'grand_total' => $grandTotal,
            'terbilang' => TerbilangService::rupiah($grandTotal),
        ];
    }

    public function calculateUnbilledAgeDays(string $orderDate, string $invoiceDate): int
    {
        $order = Carbon::parse($orderDate)->startOfDay();
        $invoice = Carbon::parse($invoiceDate)->startOfDay();

        return (int) max(0, $order->diffInDays($invoice, false));
    }
}
