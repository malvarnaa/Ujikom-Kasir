<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Transaksi - {{ $transaksi->no_transaksi }}</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            margin: 0;
            padding: 10px;
        }
        .container {
            width: 100%;
            margin: auto;
        }
        .header, .footer {
            text-align: center;
            margin-bottom: 10px;
        }
        .divider {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }
        .details, .total {
            margin-bottom: 10px;
        }
        .details p, .total p {
            margin: 0;
            display: flex;
            justify-content: space-between;
        }
        .items table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .items th, .items td {
            text-align: left;
            padding: 4px 0;
        }
        .items th {
            border-bottom: 1px dashed #000;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Toko Pakaian</h2>
            <p>JL Talagasari, No. 35, Kawalimukti,</p>
            <p>Kawali, Kawalimukti, Ciamis, Kabupaten Ciamis, Jawa Barat 46253</p>
            <p>Telp: 0823-1734-0473</p>
        </div>
        <div class="divider"></div>

        <div class="details">
            <p><span>No Transaksi:</span> <span>{{ $transaksi->no_transaksi }}</span></p>
            <p><span>Tanggal:</span> <span>{{ \Carbon\Carbon::parse($transaksi->tgl_transaksi)->format('d-m-Y H:i:s') }}</span></p>
            <p><span>Pembayaran:</span> <span>{{ $transaksi->pembayaran->nama_pembayaran ?? 'Tidak Diketahui' }}</span></p>
        </div>
        <div class="divider"></div>

        <div class="items">
            <table>
                <thead>
                    <tr>
                        <th>Barang</th>
                        <th>Jml</th>
                        <th>Harga</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaksi->transaksiBarang as $item)
                        <tr>
                            <td>{{ $item->barang->nama_produk }}</td>
                            <td>{{ $item->qty }}</td>
                            <td>{{ number_format($item->barang->harga, 0, ',', '.') }}</td>
                            <td>{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="divider"></div>

        <div class="total">
            <p>Total: Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</p>
            <p>Tunai: Rp {{ number_format($transaksi->uang_pembeli, 0, ',', '.') }}</p>
            <p>Kembali: Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}</p>
        </div>
        <div class="divider"></div>

        <div class="footer">
            <p>*** Terima Kasih ***</p>
            <p>Barang yang sudah dibeli</p>
            <p>tidak dapat ditukar/dikembalikan.</p>
        </div>
    </div>
</body>
</html>
