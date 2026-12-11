<div class="modal fade" id="detailBarang" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="detailBarangLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="detailBarangLabel">Detail Barang</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <div class="card">
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Harga Barang</th>
                                <th>Stok</th>
                                <th>Ukuran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($barangs as $barang)
                            <tr>
                                <td>{{ $barang->kd_produk }}</td>
                                <td>{{ $barang->nama_produk }}</td>
                                <td>{{ $barang->harga }}</td>
                                <td>{{ $barang->stok }}</td>
                                <td>{{ $barang->ukuran }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>