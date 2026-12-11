<x-layout>
    <div class="container">
        <h1>{{ $title}} </h1>
        <div class="card">
            <div class="card-body">
                <button class="btn btn-primary d-flex ms-auto" data-bs-toggle="modal" data-bs-target="#createPembayaran">Tambah</button>
                <table class="table table-striped">
                    <thead style="text-align: center">
                        <tr>
                            <th>No</th>
                            <th>Nama Pembayaran</th>
                            <th>Jenis Pembayaran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody style="text-align: center">
                        @foreach ($pembayarans as $no => $pembayaran)
                        <tr>
                            <td>{{ $no+1 }}</td>
                            <td>{{ $pembayaran->nama_pembayaran }}</td>
                            <td>{{ $pembayaran->metode_pembayaran }}</td>
                            <td>
                                <button class="btn btn-warning edit-button btn-sm" data-bs-toggle="modal" data-bs-target="#editPembayaran" data-id="{{ $pembayaran->id }}">
                                    <i class="bi bi-pen"></i> 
                                </button>
                                <form action="{{ route('pembayaran.destroy', $pembayaran->id) }}" method="POST" id="deleteBrg" onclick="confirmDel({{ $pembayaran->id }})" style="display:inline;">
                                    @csrf 
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" type="submit">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @include('pembayaran.create')
    @include('pembayaran.edit')
</x-layout>