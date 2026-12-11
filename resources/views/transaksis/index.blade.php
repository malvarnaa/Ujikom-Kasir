<x-layout>
    <div class="container">
        <div class="row">
            <h5>Daftar Transaksi</h5>
                <!-- Pesan sukses jika ada -->
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="card">
                    <div class="card-body">
                        <!-- Tombol Tambah Transaksi -->
                        <a href="{{ route('transaksi.create') }}" class="btn btn-primary mb-3">Tambah Transaksi</a>

                        <!-- Tabel Daftar Transaksi -->
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No Transaksi</th>
                                    <th>Tanggal Transaksi</th>
                                    <th>Pembayaran</th>
                                    <th>Total Bayar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transaksis as $transaksi)
                                    <tr>
                                        <td>{{ $transaksi->no_transaksi }}</td>
                                        <td>{{ $transaksi->tgl_transaksi }}</td>
                                        <td>{{ $transaksi->pembayaran->nama_pembayaran ?? 'Tidak Diketahui' }}</td>
                                        <td>{{ number_format($transaksi->total_bayar, 0, ',', '.') }}</td>
                                        <td>
                                            <!-- Button Detail dengan Ikon Mata -->
                                            <a href="{{ route('transaksi.show', ['id' => $transaksi->id]) }}" class="btn btn-info btn-sm">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            <!-- Button Cetak Struk -->
                                            <a href="{{ route('transaksi.struk', ['id' => $transaksi->id]) }}" class="btn btn-warning btn-sm">
                                            <i class="bi bi-printer"></i>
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
