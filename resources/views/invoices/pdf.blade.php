@php
    use App\Services\InvoiceFormattingService;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $invoice->invoice_number }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 12mm 13mm 12mm 13mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'DejaVu Sans', Helvetica, Arial, sans-serif;
            font-size: 8.5pt;
            color: #0F172B;
            background-color: #FFFFFF;
            line-height: 1.4;
        }

        table {
            border-collapse: collapse;
        }

        /* Header Banner */
        .header-wrap {
            width: 100%;
            border-radius: 10px;
            overflow: hidden;
            background-color: #0F1E36;
            @if(!empty($assets['header_bg']))
            background-image: url("{{ $assets['header_bg'] }}");
            background-size: cover;
            background-position: center;
            @endif
        }

        .header-table {
            width: 100%;
        }

        .header-left {
            padding: 18px 20px 16px 20px;
            vertical-align: middle;
            width: 63%;
        }

        .header-right {
            padding: 18px 20px 16px 10px;
            vertical-align: top;
            text-align: right;
            width: 37%;
        }

        .logo-cell {
            width: 56px;
            vertical-align: middle;
        }

        .logo-img {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: block;
        }

        .company-cell {
            padding-left: 12px;
            vertical-align: middle;
        }

        .company-name {
            font-size: 13pt;
            font-weight: bold;
            color: #FFFFFF;
            letter-spacing: 0.2px;
            margin: 0 0 2px 0;
        }

        .company-tagline {
            font-size: 8.2pt;
            color: #7DD3FC;
            margin: 0 0 5px 0;
        }

        .company-address {
            font-size: 7.2pt;
            color: #94A3B8;
            line-height: 1.35;
            margin: 0;
        }

        .invoice-title {
            font-size: 18pt;
            font-weight: bold;
            color: #FFFFFF;
            letter-spacing: 2.5px;
            margin: 0 0 5px 0;
        }

        .invoice-number {
            font-size: 8pt;
            color: #CBD5E1;
            margin: 0 0 9px 0;
            word-break: break-word;
        }

        .status-badge {
            display: inline-block;
            padding: 3px 11px;
            border-radius: 999px;
            font-size: 6.8pt;
            font-weight: bold;
            letter-spacing: 0.6px;
            text-transform: uppercase;
        }

        .status-unpaid {
            background-color: #2A2312;
            border: 1px solid #B4821E;
            color: #FCD34D;
        }

        .status-paid {
            background-color: #093426;
            border: 1px solid #10B981;
            color: #6EE7B7;
        }

        .header-strip {
            width: 100%;
            height: 4px;
            display: block;
        }

        /* Info Cards Section */
        .info-section {
            width: 100%;
            margin-top: 14px;
        }

        .bill-to-col {
            width: 49%;
            vertical-align: top;
        }

        .info-spacer {
            width: 2%;
        }

        .meta-col {
            width: 49%;
            vertical-align: top;
        }

        .card {
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            background-color: #FFFFFF;
            padding: 11px 13px;
        }

        .bill-to-card {
            min-height: 86px;
        }

        .card-label {
            font-size: 6.5pt;
            font-weight: bold;
            color: #64748B;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            margin: 0 0 4px 0;
        }

        .customer-name {
            font-size: 9.5pt;
            font-weight: bold;
            color: #0F172B;
            margin: 0 0 3px 0;
        }

        .customer-address {
            font-size: 7.5pt;
            color: #475569;
            line-height: 1.4;
            margin: 0 0 6px 0;
        }

        .customer-code {
            font-size: 7.2pt;
            color: #64748B;
            margin: 0;
        }

        .meta-grid {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .meta-cell-left {
            width: 48.5%;
            vertical-align: top;
        }

        .meta-cell-gap {
            width: 3%;
        }

        .meta-cell-right {
            width: 48.5%;
            vertical-align: top;
        }

        .meta-card {
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            background-color: #FFFFFF;
            padding: 9px 11px;
        }

        .meta-card-due {
            border: 1px solid #FDE68A;
            border-radius: 8px;
            background-color: #FFFBEB;
            padding: 9px 11px;
        }

        .meta-value {
            font-size: 9pt;
            font-weight: bold;
            color: #0F172B;
            margin: 0;
        }

        .meta-label-due {
            font-size: 6.5pt;
            font-weight: bold;
            color: #B45309;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            margin: 0 0 4px 0;
        }

        .meta-value-due {
            font-size: 9pt;
            font-weight: bold;
            color: #B45309;
            margin: 0;
        }

        /* Items Table */
        .items-wrap {
            margin-top: 14px;
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            overflow: hidden;
        }

        .items-table {
            width: 100%;
            table-layout: fixed;
        }

        .items-table thead th {
            background-color: #0F172B;
            color: #FFFFFF;
            font-size: 6.4pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 8px 6px;
            text-align: left;
            vertical-align: middle;
        }

        .items-table thead th.text-right,
        .items-table tbody td.text-right,
        .items-table tfoot td.text-right {
            text-align: right;
        }

        .items-table tbody td {
            font-size: 7pt;
            color: #1E293B;
            padding: 8px 6px;
            vertical-align: top;
            border-bottom: 1px solid #E2E8F0;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        .items-table tbody tr:nth-child(even) td {
            background-color: #F8FAFC;
        }

        .items-table tfoot td {
            background-color: #F8FAFC;
            font-size: 7.6pt;
            font-weight: bold;
            color: #0F172B;
            padding: 8px 6px;
        }

        .total-label {
            color: #475569;
            text-align: right;
            padding-right: 10px !important;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .bold-cell {
            font-weight: bold;
            color: #0F172B;
        }

        /* Bottom Payment & Summary */
        .bottom-section {
            width: 100%;
            margin-top: 14px;
        }

        .payment-col {
            width: 47%;
            vertical-align: top;
        }

        .bottom-spacer {
            width: 4%;
        }

        .summary-col {
            width: 49%;
            vertical-align: top;
        }

        .payment-card {
            background-color: #ECFDF5;
            border: 1px solid #A7F3D0;
            border-radius: 8px;
            padding: 11px 13px;
        }

        .payment-label {
            font-size: 6.5pt;
            font-weight: bold;
            color: #047857;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            margin: 0 0 4px 0;
        }

        .bank-name {
            font-size: 9.5pt;
            font-weight: bold;
            color: #0F172B;
            margin: 0 0 2px 0;
        }

        .bank-account {
            font-size: 9pt;
            font-weight: bold;
            color: #0F172B;
            margin: 0 0 2px 0;
        }

        .bank-holder {
            font-size: 7.5pt;
            color: #334155;
            margin: 0;
        }

        .payment-note {
            font-size: 7.1pt;
            color: #64748B;
            line-height: 1.45;
            margin: 8px 0 0 0;
        }

        .summary-card {
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            overflow: hidden;
            background-color: #FFFFFF;
        }

        .summary-rows {
            width: 100%;
        }

        .summary-rows td {
            padding: 5px 13px;
            font-size: 7.8pt;
            color: #475569;
        }

        .summary-rows tr.first-row td {
            padding-top: 10px;
        }

        .summary-rows tr.last-light-row td {
            padding-bottom: 9px;
        }

        .summary-rows td.val {
            text-align: right;
            color: #0F172B;
            font-weight: 500;
            white-space: nowrap;
        }

        .summary-rows tr.divider-row td {
            border-top: 1px solid #E2E8F0;
            padding-top: 7px;
            padding-bottom: 5px;
            font-weight: bold;
            color: #0F172B;
        }

        .summary-rows tr.divider-row td.val {
            font-weight: bold;
            color: #0F172B;
        }

        .grand-total-bar {
            width: 100%;
            background-color: #0F172B;
            color: #FFFFFF;
        }

        .grand-total-bar td {
            padding: 10px 13px;
            vertical-align: middle;
        }

        .grand-total-label {
            font-size: 7.2pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            line-height: 1.3;
            color: #E2E8F0;
        }

        .grand-total-val {
            font-size: 12.5pt;
            font-weight: bold;
            text-align: right;
            color: #FFFFFF;
            white-space: nowrap;
        }

        /* Terbilang */
        .terbilang-box {
            margin-top: 14px;
            background-color: #ECFDF5;
            border-left: 4px solid #10B981;
            border-radius: 4px;
            padding: 8px 13px;
            font-size: 8pt;
            font-style: italic;
            color: #334155;
        }

        /* Signature & Stamp */
        .signature-wrap {
            margin-top: 22px;
            width: 100%;
        }

        .signature-box {
            width: 220px;
            text-align: center;
        }

        .sig-date {
            font-size: 8pt;
            color: #334155;
            margin: 0 0 2px 0;
        }

        .sig-company {
            font-size: 8.2pt;
            font-weight: bold;
            color: #0F172B;
            margin: 0 0 4px 0;
        }

        .sig-media-stage {
            position: relative;
            width: 210px;
            height: 82px;
            margin: 0 auto;
        }

        .sig-stamp-img {
            position: absolute;
            left: 10px;
            top: 22px;
            width: 128px;
            height: auto;
            opacity: 0.85;
        }

        .sig-ttd-img {
            position: absolute;
            left: 72px;
            top: 2px;
            width: 82px;
            height: auto;
        }

        .sig-divider {
            height: 1px;
            background-color: #334155;
            margin: 4px 16px 5px 16px;
        }

        .sig-line {
            font-size: 8.2pt;
            font-weight: bold;
            color: #0F172B;
        }

        /* Footer */
        .footer-wrap {
            margin-top: 26px;
            border-top: 1px solid #E2E8F0;
            padding-top: 8px;
            width: 100%;
        }

        .footer-wrap td {
            font-size: 6.8pt;
            color: #64748B;
            vertical-align: middle;
        }

        .footer-right {
            text-align: right;
            font-family: 'DejaVu Sans Mono', monospace;
        }
    </style>
</head>
<body>
    {{-- Header Banner --}}
    <div class="header-wrap">
        <table class="header-table">
            <tr>
                <td class="header-left">
                    <table style="width: 100%;">
                        <tr>
                            <td class="logo-cell">
                                @if(!empty($assets['logo']))
                                    <img src="{{ $assets['logo'] }}" alt="DPS Logo" class="logo-img">
                                @endif
                            </td>
                            <td class="company-cell">
                                <div class="company-name">{{ $invoice->company_name }}</div>
                                <div class="company-tagline">{{ $invoice->company_tagline }}</div>
                                <div class="company-address">{{ $invoice->company_address }}</div>
                            </td>
                        </tr>
                    </table>
                </td>
                <td class="header-right">
                    <div class="invoice-title">INVOICE</div>
                    <div class="invoice-number">{{ $invoice->invoice_number }}</div>
                    <div>
                        <span class="status-badge {{ $invoice->status->isPaid() ? 'status-paid' : 'status-unpaid' }}">
                            {{ $invoice->status->label() }}
                        </span>
                    </div>
                </td>
            </tr>
        </table>
        @if(!empty($assets['header_strip']))
            <img src="{{ $assets['header_strip'] }}" alt="" class="header-strip">
        @endif
    </div>

    {{-- Top Info Cards --}}
    <table class="info-section">
        <tr>
            <td class="bill-to-col">
                <div class="card bill-to-card">
                    <div class="card-label">Ditagihkan Kepada</div>
                    <div class="customer-name">{{ $invoice->customer_name }}</div>
                    <div class="customer-address">{{ $invoice->customer_address }}</div>
                    @if(filled($invoice->customer_code))
                        <div class="customer-code">Kode customer {{ $invoice->customer_code }}</div>
                    @endif
                </div>
            </td>
            <td class="info-spacer"></td>
            <td class="meta-col">
                <table class="meta-grid">
                    <tr>
                        <td class="meta-cell-left">
                            <div class="meta-card">
                                <div class="card-label">Tanggal Invoice</div>
                                <div class="meta-value">{{ $invoice->formatted_invoice_date }}</div>
                            </div>
                        </td>
                        <td class="meta-cell-gap"></td>
                        <td class="meta-cell-right">
                            <div class="meta-card">
                                <div class="card-label">Termin (TOP)</div>
                                <div class="meta-value">{{ $invoice->termin_days }} hari</div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="3" style="height: 8px;"></td>
                    </tr>
                    <tr>
                        <td class="meta-cell-left">
                            <div class="meta-card">
                                <div class="card-label">Jumlah Order</div>
                                <div class="meta-value">{{ $invoice->items->count() }} order</div>
                            </div>
                        </td>
                        <td class="meta-cell-gap"></td>
                        <td class="meta-cell-right">
                            <div class="meta-card-due">
                                <div class="meta-label-due">Jatuh Tempo</div>
                                <div class="meta-value-due">{{ $invoice->formatted_due_date }}</div>
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- Order Items Table --}}
    <div class="items-wrap">
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 10.5%;">TGL</th>
                    <th style="width: 14.5%;">NO. ORDERAN</th>
                    <th style="width: 13.5%;">CUST</th>
                    <th style="width: 17.5%;">NO. RESI CUST</th>
                    <th style="width: 7.5%;">ORIGIN</th>
                    <th style="width: 7.5%;">TUJUAN</th>
                    <th class="text-right" style="width: 4%;">CL</th>
                    <th class="text-right" style="width: 6%;">KG</th>
                    <th class="text-right" style="width: 10.5%;">NILAI (RP)</th>
                    <th class="text-right" style="width: 8.5%;">UMUR BELUM DITAGIH</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->items as $item)
                    <tr>
                        <td>{{ $item->formatted_order_date }}</td>
                        <td class="bold-cell">{{ $item->order_number }}</td>
                        <td>{{ $item->customer_label }}</td>
                        <td class="bold-cell">{{ $item->customer_receipt_number ?: '-' }}</td>
                        <td>{{ $item->origin }}</td>
                        <td>{{ $item->destination }}</td>
                        <td class="text-right">{{ InvoiceFormattingService::number($item->collie) }}</td>
                        <td class="text-right">{{ InvoiceFormattingService::number($item->weight_kg) }}</td>
                        <td class="text-right bold-cell">{{ InvoiceFormattingService::number($item->amount) }}</td>
                        <td class="text-right">{{ $item->resolved_age_days }} hari</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="6" class="total-label">Total</td>
                    <td class="text-right">{{ InvoiceFormattingService::number($invoice->total_collie) }}</td>
                    <td class="text-right">{{ InvoiceFormattingService::number($invoice->total_weight_kg) }}</td>
                    <td class="text-right">{{ InvoiceFormattingService::number($invoice->subtotal_dpp) }}</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>

    {{-- Bottom Payment & Totals --}}
    <table class="bottom-section">
        <tr>
            <td class="payment-col">
                <div class="payment-card">
                    <div class="payment-label">Pembayaran Ke</div>
                    <div class="bank-name">{{ $invoice->bank_name }}</div>
                    <div class="bank-account">{{ $invoice->bank_account }}</div>
                    <div class="bank-holder">a.n. {{ $invoice->bank_account_name }}</div>
                </div>
                @if(filled($invoice->payment_note))
                    <div class="payment-note">{{ $invoice->payment_note }}</div>
                @endif
            </td>
            <td class="bottom-spacer"></td>
            <td class="summary-col">
                <div class="summary-card">
                    <table class="summary-rows">
                        <tr class="first-row">
                            <td>Subtotal (DPP)</td>
                            <td class="val">{{ InvoiceFormattingService::rupiah($invoice->subtotal_dpp) }}</td>
                        </tr>
                        @if($invoice->use_ppn)
                            <tr>
                                <td>PPN {{ InvoiceFormattingService::percent($invoice->ppn_rate) }}</td>
                                <td class="val">{{ InvoiceFormattingService::rupiah($invoice->ppn_amount) }}</td>
                            </tr>
                        @endif
                        <tr class="divider-row">
                            <td>TOTAL TAGIHAN</td>
                            <td class="val">{{ InvoiceFormattingService::rupiah($invoice->total_tagihan) }}</td>
                        </tr>
                        @if($invoice->use_pph23)
                            <tr class="last-light-row">
                                <td>(&#8211;) PPh 23 {{ InvoiceFormattingService::percent($invoice->pph23_rate) }} dipotong pelanggan</td>
                                <td class="val">&#8211;{{ InvoiceFormattingService::rupiah($invoice->pph23_amount) }}</td>
                            </tr>
                        @else
                            <tr class="last-light-row">
                                <td colspan="2" style="padding: 2px;"></td>
                            </tr>
                        @endif
                    </table>
                    <table class="grand-total-bar">
                        <tr>
                            <td class="grand-total-label">Jumlah Yang Harus<br>Dibayar</td>
                            <td class="grand-total-val">{{ InvoiceFormattingService::rupiah($invoice->grand_total) }}</td>
                        </tr>
                    </table>
                </div>
            </td>
        </tr>
    </table>

    {{-- Terbilang --}}
    <div class="terbilang-box">
        Terbilang: {{ $invoice->terbilang }}
    </div>

    {{-- Signature & Stamp --}}
    <table class="signature-wrap">
        <tr>
            <td style="width: 62%;"></td>
            <td style="width: 38%; text-align: center;">
                <div class="signature-box">
                    <div class="sig-date">{{ $invoice->formatted_invoice_date }}</div>
                    <div class="sig-company">{{ $invoice->company_name }}</div>

                    <div class="sig-media-stage">
                        @if($invoice->include_stamp && !empty($assets['stamp']))
                            <img src="{{ $assets['stamp'] }}" alt="Stempel DPS Cargo" class="sig-stamp-img">
                        @endif
                        @if($invoice->include_signature && !empty($assets['signature']))
                            <img src="{{ $assets['signature'] }}" alt="Tanda Tangan" class="sig-ttd-img">
                        @endif
                    </div>

                    <div class="sig-divider"></div>
                    <div class="sig-line">{{ $invoice->signer_name }}</div>
                </div>
            </td>
        </tr>
    </table>

    {{-- Footer --}}
    <table class="footer-wrap">
        <tr>
            <td>{{ $invoice->footer_text }}</td>
            <td class="footer-right">{{ $invoice->invoice_number }}</td>
        </tr>
    </table>
</body>
</html>
