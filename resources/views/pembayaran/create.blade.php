<div class="modal fade" id="createPembayaran" tabindex="-1" aria-labelledby="createPembayaranLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="createPembayaranLabel">Tambah Data Petugas</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route ('pembayaran.store') }}" method="POST">
                <div class="modal-body">
                    @csrf
                    <div class="form-group">
                        <label for="nama_pembayaran">Nama Pembayaran</label>
                        <input type="text" class="form-control" id="nama_pembayaran" name="nama_pembayaran" required>
                    </div>
                    <div class="form-group">
                        <label for="jenis_pembayaran">Jenis Pembayaran</label>
                        <select class="form-control" id="jenis_pembayaran" name="jenis_pembayaran" required>
                            <option value="Tunai">Tunai</option>
                            <option value="Non-Tunai">Non-Tunai</option>
                        </select>
                    </div>
                </div>      
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- <x-layout>
    <div class="container">
        <h1>Tambah Pembayaran</h1>
        <form action="{{ route ('pembayaran.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="nama_pembayaran">Nama Pembayaran</label>
                <input type="text" class="form-control" id="nama_pembayaran" name="nama_pembayaran" required>
            </div>
            <div class="form-group">
                <label for="jenis_pembayaran">Jenis Pembayaran</label>
                <select class="form-control" id="jenis_pembayaran" name="jenis_pembayaran" required>
                    <option value="Tunai">Tunai</option>
                    <option value="Non-Tunai">Non-Tunai</option>
                </select>
            </div>
            <button type="submit" class="btn btn-success">Simpan</button>
        </form>
    </div>
</x-layout> --}}