<x-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.5.0/font/bootstrap-icons.min.css">

    <h2>{{ $title }}</h2>


    @if (auth()->check() && auth()->user()->role === 'admin')
    <div class="container mt-5">
        <div class="row">

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card bg-primary shadow-sm text-white">
                    <div class="card-body">
                        <i class="bi bi-box icon-size"></i>
                        <h5 class="card-title">Data Barang</h5>
                        <div class="card-count">{{ $totalBarang }}</div>
                    </div>
                </div>
            </div>

            <!-- Total Penjualan -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card bg-success shadow-sm text-white">
                    <div class="card-body">
                        <i class="bi bi-cash-stack icon-size"></i>
                        <h5 class="card-title">Metode Pembayaran</h5>
                        <div class="card-count">{{ $totalPembayaran }}</div>
                    </div>
                </div>
            </div>

            <!-- Pengunjung Hari Ini -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card bg-warning shadow-sm text-dark">
                    <div class="card-body">
                        <i class="bi bi-person-lines-fill icon-size"></i>
                        <h5 class="card-title">Data Kasir</h5>
                        <div class="card-count">{{ $totalKasir }}</div>
                    </div>
                </div>
            </div>

        </div>
        @endif
        <div class="row mt-4">
            <!-- Penjualan Terbaru -->
            <div class="col-md-12">
                <div class="card bg-info shadow-sm text-white">
                    <div class="card-body">
                        <i class="bi bi-cart-check icon-size"></i>
                        <h5 class="card-title">Penjualan Terbaru</h5>
                        <div class="card-count">{{ $totalTransaksi }} Transaksi</div>
                    </div>
                </div>
            </div>
        </div>


        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-end">
                    <a href="/transaksi/history" class="btn btn-primary btn-sm">Lihat Lainnya</a>
                </div>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No Transaksi</th>
                            <th>Tanggal Transaksi</th>
                            <th>Pembayaran</th>
                            <th>Total Bayar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaksis as $transaksi)
                            <tr>
                                <td>{{ $transaksi->no_transaksi }}</td>
                                <td>{{ $transaksi->tgl_transaksi }}</td>
                                <td>{{ $transaksi->pembayaran->nama_pembayaran ?? 'Tidak Diketahui' }}</td>
                                <td>{{ number_format($transaksi->total_bayar, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        {{ $transaksis->links('pagination::bootstrap-5') }}

    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</x-layout>
