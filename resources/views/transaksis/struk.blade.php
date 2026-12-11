<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <title>Struk Transaksi - {{ $transaksi->no_transaksi }}</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            margin: 0;
            padding: 10px;
            background-color: #f8f9fa;
        }
        .container {
            width: 300px;
            margin: 20px auto;
            padding: 10px;
            background: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border: 1px solid #ddd;
        }
        .header {
            text-align: center;
            margin-bottom: 10px;
        }
        .header h2, .header p {
            margin: 0;
        }
        .divider {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }
        .details p {
            margin: 0;
            display: flex;
            justify-content: space-between;
        }
        .items {
            margin-bottom: 10px;
        }
        .items table {
            width: 100%;
            border-collapse: collapse;
        }
        .items th, .items td {
            text-align: left;
            padding: 2px 0;
        }
        .items th {
            border-bottom: 1px dashed #000;
        }
        .total {
            text-align: right;
            font-weight: bold;
            margin-top: 10px;
        }
        .footer {
            text-align: center;
            margin-top: 10px;
            font-size: 10px;
        }
        .actions {
            text-align: center;
            margin-top: 20px;
        }
        .actions button {
            padding: 5px 10px;
            font-size: 12px;
            margin: 5px;
            border: none;
            background-color: #007bff;
            color: white;
            cursor: pointer;
            border-radius: 3px;
        }
        .actions button:hover {
            background-color: #0056b3;
        }
    </style>
    <script>
        function printStruk() {
            window.print();
        }

        function downloadStruk() {
            window.location.href = "{{ route('transaksi.downloadStruk', $transaksi->id) }}";
        }
    </script>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h2>Toko Pakaian</h2>
            <p>JL Talagasari, Kawali, Ciamis</p>
            <p>Telp: 0823-1734-0473</p>
        </div>
        <div class="divider"></div>

        <!-- Transaction Details -->
        <div class="details">
            <p><span>No Transaksi:</span> <span>{{ $transaksi->no_transaksi }}</span></p>
            <p><span>Tanggal:</span> <span>{{ \Carbon\Carbon::parse($transaksi->tgl_transaksi)->format('d-m-Y H:i:s') }}</span></p>
            <p><span>Pembayaran:</span> <span>{{ $transaksi->pembayaran->nama_pembayaran ?? 'Tidak Diketahui' }}</span></p>
        </div>
        <div class="divider"></div>

        <!-- Items List -->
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

        <!-- Total -->
        <div class="total">
            <p>Total: Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</p>
            @if ($transaksi->uang_pembeli)
                <p>Tunai: Rp {{ number_format($transaksi->uang_pembeli, 0, ',', '.') }}</p>
                <p>Kembali: Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}</p>
            @endif
        </div>
        <div class="divider"></div>

        <!-- Footer -->
        <div class="footer">
            <p>*** Terima Kasih ***</p>
            <p>Barang yang sudah dibeli</p>
            <p>tidak dapat ditukar/dikembalikan.</p>
        </div>

        <!-- Actions -->
        <div class="actions">
            <button onclick="window.location.href='{{ route('transaksi.index') }}'">
                <i class="bi bi-arrow-left"></i>
            </button>            
            <button onclick="printStruk()">
                <i class="bi bi-printer"></i>
            </button>
            <button onclick="downloadStruk()">
                <i class="bi bi-download"></i>
            </button>
        </div>        
    </div>
</body>
</html>
