<!-- Modal Edit -->
<div class="modal fade" id="editPembayaran" tabindex="-1" aria-labelledby="editPembayaranLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="editPembayaranLabel">Edit Data Pembayaran</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('pembayaran.update', $pembayaran->id) }}" method="POST">
                <div class="modal-body">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="nama_pembayaran">Nama Pembayaran</label>
                        <input type="text" class="form-control" id="nama_pembayaran" name="nama_pembayaran" value="{{ $pembayaran->nama_pembayaran }}" required>
                    </div>
                    <div class="form-group">
                        <label for="jenis_pembayaran">Jenis Pembayaran</label>
                        <select class="form-control" id="jenis_pembayaran" name="jenis_pembayaran" required>
                            <option value="Tunai" {{ $pembayaran->jenis_pembayaran == 'Tunai' ? 'selected' : '' }}>Tunai</option>
                            <option value="Non-Tunai" {{ $pembayaran->jenis_pembayaran == 'Non-Tunai' ? 'selected' : '' }}>Non-Tunai</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form> 
        </div>
    </div>
</div>

{{-- <x-layout>

    <div class="container">
        <h1>Edit Pembayaran</h1>
        <form action="{{ route('pembayaran.update', $pembayaran->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="nama_pembayaran">Nama Pembayaran</label>
                <input type="text" class="form-control" id="nama_pembayaran" name="nama_pembayaran" value="{{ $pembayaran->nama_pembayaran }}" required>
            </div>
            <div class="form-group">
                <label for="jenis_pembayaran">Jenis Pembayaran</label>
                <select class="form-control" id="jenis_pembayaran" name="jenis_pembayaran" required>
                    <option value="Tunai" {{ $pembayaran->jenis_pembayaran == 'Tunai' ? 'selected' : '' }}>Tunai</option>
                    <option value="Non-Tunai" {{ $pembayaran->jenis_pembayaran == 'Non-Tunai' ? 'selected' : '' }}>Non-Tunai</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>

</x-layout> --}}