<x-layout>
    <div class="container">
        <div class="row">
            <h5>Detail Transaksi</h5>

                <!-- Pesan error jika ada -->
                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="d-flex justify-content-end">
                    <a href="/transaksi" class="btn btn-primary btn-sm mb-4">Kembali</a>
                </div>
                <!-- Data Transaksi -->
                <div class="row mb-3">
                    <!-- Card No Transaksi -->
                    <div class="col-md-4 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">No Transaksi</h5>
                                <p class="card-text">{{ $transaksi->no_transaksi }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Card Tanggal Transaksi -->
                    <div class="col-md-4 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Tanggal Transaksi</h5>
                                <p class="card-text">{{ $transaksi->tgl_transaksi }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Card Jenis Pembayaran -->
                    <div class="col-md-4 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Jenis Pembayaran</h5>
                                <p class="card-text">{{ $transaksi->pembayaran->nama_pembayaran ?? 'Tidak Diketahui' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Daftar Barang -->
                <h5>Daftar Barang</h5>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Jenis Barang</th>
                                <th>Harga</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaksi->transaksiBarang as $item)
                                <tr>
                                    <td>{{ $item->barang->nama_produk }}</td>
                                    <td>{{ number_format($item->barang->harga, 0, ',', '.') }}</td>
                                    <td>{{ $item->qty }}</td>
                                    <td>{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Total Pembayaran -->
                <h5>Total Pembayaran</h5>
                <div class="row">
                    <!-- Card Total Bayar -->
                    <div class="col-md-6 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Total Harga</h5>
                                <p class="card-text">{{ number_format($transaksi->total_bayar, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Card Uang Pembeli -->
                    <div class="col-md-6 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Uang Pembeli</h5>
                                <p class="card-text">{{ number_format($transaksi->uang_pembeli, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Card Kembalian -->
                    <div class="col-md-6 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Kembalian</h5>
                                <p class="card-text">{{ number_format($transaksi->kembalian, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
