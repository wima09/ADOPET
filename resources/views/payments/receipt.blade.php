
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Pembayaran ADOPET</title>

    <style>
        @page {
            size: A4 portrait;
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            background: #ffffff;
            color: #333333;
            font-size: 11px;
        }

        .receipt {
            width: 440px;
            margin: 20px auto;
            padding: 25px;
            border: 1px solid #dddddd;
        }

        .header {
            text-align: center;
        }

        .brand {
            font-size: 27px;
            font-weight: bold;
            letter-spacing: 3px;
            color: #4F7A7C;
        }

        .subtitle {
            font-size: 10px;
            color: #777777;
            margin-top: 5px;
        }

        .receipt-title {
            text-align: center;
            font-size: 15px;
            font-weight: bold;
            margin-top: 25px;
            margin-bottom: 20px;
            letter-spacing: 1px;
        }

        .divider {
            border-top: 1px dashed #aaaaaa;
            margin: 15px 0;
        }

        .section-title {
            font-size: 10px;
            font-weight: bold;
            color: #4F7A7C;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 7px 0;
            vertical-align: top;
        }

        .label {
            color: #777777;
            width: 42%;
        }

        .value {
            text-align: right;
            font-weight: bold;
        }

        .total-label {
            font-size: 12px;
            font-weight: bold;
        }

        .total-value {
            font-size: 18px;
            font-weight: bold;
            color: #4F7A7C;
            text-align: right;
        }

        .status {
            margin-top: 20px;
            padding: 10px;
            text-align: center;
            border: 1px solid #4F7A7C;
            color: #4F7A7C;
            font-weight: bold;
            font-size: 12px;
            letter-spacing: 1px;
        }

        .verification {
            text-align: center;
            margin-top: 15px;
            color: #666666;
            font-size: 10px;
            line-height: 1.7;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px dashed #aaaaaa;
            font-size: 10px;
            color: #777777;
            line-height: 1.7;
        }
    </style>
</head>

<body>

    @php
        $serviceLabels = [
            'adoption' => 'Adopsi Hewan',
            'grooming' => 'Grooming',
            'doctor' => 'Konsultasi Dokter',
        ];

        $methodLabels = [
            'bank_transfer' => 'Transfer Bank',
        ];

        $petName = '-';

        if ($payment->payable instanceof \App\Models\AdoptionApplication) {
            $petName = $payment->payable->pet->name ?? '-';
        } elseif ($payment->payable instanceof \App\Models\GroomingRequest) {
            $petName = $payment->payable->pet->name ?? '-';
        }
    @endphp

    <div class="receipt">

        <div class="header">
            <div class="brand">ADOPET</div>
            <div class="subtitle">
                Platform Adopsi dan Perawatan Hewan
            </div>
        </div>

        <div class="receipt-title">
            BUKTI PEMBAYARAN
        </div>

        <div class="divider"></div>

        <div class="section-title">
            Informasi Transaksi
        </div>

        <table>
            <tr>
                <td class="label">Nomor Transaksi</td>
                <td class="value">#{{ $payment->id }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal Transaksi</td>
                <td class="value">
                    {{ $payment->paid_at?->format('d/m/Y H:i') ?? $payment->created_at->format('d/m/Y H:i') }}
                </td>
            </tr>
            <tr>
                <td class="label">Nama Adopter</td>
                <td class="value">{{ $payment->user->name ?? '-' }}</td>
            </tr>
        </table>

        <div class="divider"></div>

        <div class="section-title">
            Rincian Pembayaran
        </div>

        <table>
            <tr>
                <td class="label">Jenis Layanan</td>
                <td class="value">
                    {{ $serviceLabels[$payment->service_type] ?? ucfirst($payment->service_type) }}
                </td>
            </tr>
            <tr>
                <td class="label">Nama Hewan</td>
                <td class="value">{{ $petName }}</td>
            </tr>
            <tr>
                <td class="label">Metode Pembayaran</td>
                <td class="value">
                    {{ $methodLabels[$payment->payment_method] ?? ucfirst(str_replace('_', ' ', $payment->payment_method ?? '-')) }}
                </td>
            </tr>
        </table>

        <div class="divider"></div>

        <table>
            <tr>
                <td class="total-label">TOTAL PEMBAYARAN</td>
                <td class="total-value">
                    Rp{{ number_format($payment->amount, 0, ',', '.') }}
                </td>
            </tr>
        </table>

        <div class="status">
            PEMBAYARAN LUNAS
        </div>

        <div class="verification">
            Terverifikasi pada
            <br>
            <strong>
                {{ $payment->verified_at?->format('d F Y, H:i') ?? '-' }}
            </strong>
            <br>
            Diverifikasi oleh: {{ $payment->verifier->name ?? '-' }}
        </div>

        <div class="footer">
            Terima kasih telah menggunakan layanan ADOPET.
            <br>
            Simpan bukti pembayaran ini sebagai arsip transaksi Anda.
            <br><br>
            <strong>ADOPET - Care, Love, and Adopt</strong>
        </div>

    </div>

</body>
</html>
