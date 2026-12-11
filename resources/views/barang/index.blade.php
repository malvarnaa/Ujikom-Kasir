<x-layout>
            <h1>Data Barang</h1>

            <div class="card mt-4">
                <div class="card-body">
                    @if(auth()->user()->role == 'admin')
                    <button class="btn btn-primary d-flex ms-auto" data-bs-toggle="modal" data-bs-target="#createModal">Tambah</button>
                    @endif
            
                        <!-- Barang Table -->
                        <table class="table table-striped">
                            <thead style="text-align: center">
                                <tr>
                                    <th>No</th>
                                    <th>Kode Barang</th>
                                    <th>Nama Barang</th>
                                    <th>Harga Barang</th>
                                    <th>Ukuran</th>
                                    <th>Stok</th>
                                    @if(auth()->user()->role == 'admin')
                                    <th>Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody style="text-align: center">
                                @if ($barangs->isEmpty())
                                    <tr>
                                        <td colspan="6" style="text-align:center">Tidak ada data yang harus ditampilkan.</td>
                                    </tr>
                                @endif
                                @foreach ($barangs as $no => $barang)
                                <tr>
                                    <td>{{ $no+1 }}</td>
                                    <td>{{ $barang->kd_produk }}</td>
                                    <td>{{ $barang->nama_produk }}</td>
                                    <td>Rp. {{ $barang->harga }}</td>
                                    <td>{{ $barang->ukuran }}</td>
                                    <td>{{ $barang->stok }}</td>
                                    <td>
                                        @if(auth()->user()->role == 'admin')
                                        <button class="btn btn-warning edit-button btn-sm" data-bs-toggle="modal" data-bs-target="#editModal" data-id="{{ $barang->id }}">
                                            <i class="bi bi-pen"></i> 
                                        </button>
                                        <form action="{{ route('barang.destroy', $barang->id) }}" method="POST" id="deleteBrg" onclick="confirmDel({{ $barang->id }})" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm" type="submit">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                        @endif                                      
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @include('barang.create')
        @include('barang.edit')
        @include('barang.detail')
        {{-- @include('barang.detail') --}}
        <script>
            $(document).ready(function() {
                $('.edit-button').on('click', function() {
                    var id = $(this).data('id');
                    $.ajax({
                        url: '/barang/' + id + '/edit',
                        method: 'GET',
                        success: function(data) {
                            $('#editForm').attr('action', '/barang/' + data.id); // Set action URL
                            $('#edit_ukuran').val(data.ukuran); // Only set ukuran
                            // Clear other fields if needed
                            $('#edit_nama_barang').val('');
                            $('#edit_harga_barang').val('');
                            $('#edit_stok').val('');
                        },
                        error: function(xhr) {
                            console.error(xhr);
                        }
                    });
                });
            });

            function confirmDel(itemId) {
                Swal.fire({
                title: "Apakah Anda yakin?",
                text: "Data ini akan dihapus permanent!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Ya, Hapus!"
                }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('deleteBrg' + itemId).submit();
                    Swal.fire({
                    title: "Berhasil dihapus!",
                    text: "Data Telah Dihapus.",
                    icon: "success"
                    });
                }
                });
            }
        </script>        
    
</x-layout>