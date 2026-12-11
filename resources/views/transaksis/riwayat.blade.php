<x-layout>
    <div class="container">
        <div class="row">
            <h4>{{ $title }}</h4>
            <!-- Pesan sukses jika ada -->
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Form untuk memilih rentang tanggal -->
            <div class="card mb-3">
                <div class="card-body">
                    <form action="{{ route('transaksi.generatePDF') }}" method="GET">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="from_date">Dari Tanggal</label>
                                    <input type="date" name="from_date" id="from_date" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="to_date">Sampai Tanggal</label>
                                    <input type="date" name="to_date" id="to_date" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary">Unduh Laporan PDF</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tabel Riwayat Transaksi -->
            <div class="card">
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No Transaksi</th>
                                <th>Tanggal Transaksi</th>
                                <th>Pembayaran</th>
                                <th>Total Bayar</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody style="text-align: center">
                            @foreach($transaksis as $transaksi)
                                <tr>
                                    <td>{{ $transaksi->no_transaksi }}</td>
                                    <td>{{ $transaksi->tgl_transaksi }}</td>
                                    <td>{{ $transaksi->pembayaran->nama_pembayaran ?? 'Tidak Diketahui' }}</td>
                                    <td>{{ number_format($transaksi->total_bayar, 0, ',', '.') }}</td>
                                    <td>
                                        <a href="{{ route('transaksi.show', ['id' => $transaksi->id]) }}" class="btn btn-info btn-sm">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <!-- Pagination -->
                    {{ $transaksis->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</x-layout>
