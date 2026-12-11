<x-layout>
    <div class="container mt-5">
        <h2 class="text-center mb-4">{{ $title }}</h2>
        <form action="{{ route('transaksi.store') }}" method="POST">
            @csrf
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Input Barang -->
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="barang_id" class="form-label">Jenis Barang</label>
                    <select id="barang_id" name="barang_id[]" class="form-select">
                        <option value="" disabled selected>Pilih Barang</option>
                        @foreach($barangs as $item)
                            <option value="{{ $item->id }}" data-harga="{{ $item->harga }}" data-stok="{{ $item->stok }}">
                                {{ $item->nama_produk }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Harga</label>
                    <input type="text" id="harga" class="form-control" readonly>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Stok</label>
                    <input type="text" id="stok" class="form-control" readonly>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Qty</label>
                    <input type="number" id="qty" name="qty[]" class="form-control" min="1">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-secondary w-100" id="add-barang">Tambah Barang</button>
                </div>
            </div>

            <!-- Daftar Barang -->
            <div class="table-responsive mt-4">
                <table class="table table-striped text-center">
                    <thead class="table">
                        <tr>
                            <th>Jenis Barang</th>
                            <th>Harga</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="barang-list"></tbody>
                </table>
            </div>

            <!-- Total Harga -->
            <div class="row g-3 mt-4">
                <div class="col-md-4">
                    <label for="total_harga" class="form-label">Total Harga</label>
                    <input type="text" class="form-control" id="total_harga" name="total_harga" readonly>
                </div>
            </div>

            <!-- Data Transaksi -->
            <div class="row g-3 mt-4">
                <div class="col-md-4">
                    <label class="form-label">No Transaksi</label>
                    <input type="text" class="form-control" value="{{ $noTransaksi }}" readonly>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tanggal Transaksi</label>
                    <input type="text" class="form-control" name="tgl_transaksi" value="{{ date('Y-m-d') }}" readonly>
                </div>
                <div class="col-md-4">
                    <label for="pembayaran_id" class="form-label">Jenis Pembayaran</label>
                    <select name="pembayaran_id" id="pembayaran_id" class="form-select" required>
                        <option value="" disabled selected>Pilih Jenis Pembayaran</option>
                        @foreach($pembayarans as $pembayaran)
                            <option value="{{ $pembayaran->id }}" data-metode="{{ $pembayaran->metode_pembayaran }}">
                                {{ $pembayaran->nama_pembayaran }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Uang Pembeli dan Kembalian -->
            <div class="row g-3 mt-4" id="uang-pembeli-section" style="display: none;">
                <div class="col-md-4">
                    <label for="uang_pembeli" class="form-label">Uang Pembeli</label>
                    <input type="number" name="uang_pembeli" class="form-control" id="uang_pembeli">
                </div>
                <div class="col-md-4">
                    <label for="kembalian" class="form-label">Kembalian</label>
                    <input type="number" name="kembalian" class="form-control" id="kembalian" readonly>
                </div>
            </div>

            <div class="mt-4 text-center">
                <button type="submit" class="btn btn-primary px-5" disabled>Simpan Transaksi</button>
            </div>
        </form>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const jenisPembayaranSelect = document.getElementById('pembayaran_id');
        const uangPembeliSection = document.getElementById('uang-pembeli-section');
        const uangPembeliInput = document.getElementById('uang_pembeli');
        const kembalianInput = document.getElementById('kembalian');

        function togglePaymentFields() {
            const selectedMetode = jenisPembayaranSelect.options[jenisPembayaranSelect.selectedIndex]?.getAttribute('data-metode');

            if (selectedMetode === "Non Tunai") {
                uangPembeliSection.style.display = "none";
                uangPembeliInput.removeAttribute('required');
                kembalianInput.removeAttribute('required');
            } else {
                uangPembeliSection.style.display = "block";
                uangPembeliInput.setAttribute('required', true);
                kembalianInput.setAttribute('required', true);
            }
        }

        togglePaymentFields();
        jenisPembayaranSelect.addEventListener('change', togglePaymentFields);

        let totalHarga = 0;
        const barangList = document.getElementById('barang-list');
        const totalHargaInput = document.getElementById('total_harga');
        const submitButton = document.querySelector('button[type="submit"]');

        document.getElementById('barang_id').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            document.getElementById('harga').value = selectedOption.getAttribute('data-harga');
            document.getElementById('stok').value = selectedOption.getAttribute('data-stok');
        });

            document.getElementById('add-barang').addEventListener('click', function() {
            const barangId = document.getElementById('barang_id');
            const selectedOption = barangId.options[barangId.selectedIndex];
            const namaBarang = selectedOption.textContent;
            const harga = parseFloat(selectedOption.getAttribute('data-harga')) || 0;
            const qty = parseInt(document.getElementById('qty').value) || 0;
            const subtotal = harga * qty;

            if (qty <= 0 || !barangId.value) return;

            // Cek jika barang sudah ada dalam tabel (barang-list)
            const existingRow = document.querySelector(`#barang-list tr[data-barang-id='${barangId.value}']`);
            if (existingRow) {
                // Jika sudah ada, update quantity dan subtotal
                const existingQty = parseInt(existingRow.querySelector('.qty').textContent);
                const existingSubtotal = parseFloat(existingRow.querySelector('.subtotal').textContent);
                existingRow.querySelector('.qty').textContent = existingQty + qty;
                existingRow.querySelector('.subtotal').textContent = (existingSubtotal + subtotal).toFixed(2);
                totalHarga += subtotal;
                totalHargaInput.value = totalHarga;
                return;  // Tidak menambah baris baru
            }

            // Jika barang belum ada, buat baris baru
            const row = document.createElement('tr');
            row.setAttribute('data-barang-id', barangId.value);
            row.innerHTML = `
                <td>${namaBarang}</td>
                <td>${harga}</td>
                <td class="qty">${qty}</td>
                <td class="subtotal">${subtotal}</td>
                <td><button type="button" class="btn btn-danger btn-sm remove-item">Hapus</button></td>
            `;
            barangList.appendChild(row);

            // Update total harga
            totalHarga += subtotal;
            totalHargaInput.value = totalHarga;

            // Menambahkan barang dan quantity ke form
            const hiddenBarangInput = document.createElement('input');
            hiddenBarangInput.type = 'hidden';
            hiddenBarangInput.name = 'barang_id[]';
            hiddenBarangInput.value = barangId.value;
            document.forms[0].appendChild(hiddenBarangInput);

            const hiddenQtyInput = document.createElement('input');
            hiddenQtyInput.type = 'hidden';
            hiddenQtyInput.name = 'qty[]';
            hiddenQtyInput.value = qty;
            document.forms[0].appendChild(hiddenQtyInput);

            toggleSubmitButton();
        });


        document.getElementById('uang_pembeli').addEventListener('input', function() {
            const uangPembeli = parseFloat(this.value) || 0;
            const kembalian = uangPembeli - totalHarga;
            document.getElementById('kembalian').value = kembalian >= 0 ? kembalian : 0;
        });

        barangList.addEventListener('click', function(event) {
            if (event.target.classList.contains('remove-item')) {
                const row = event.target.closest('tr');
                const subtotal = parseFloat(row.cells[3].textContent) || 0;
                totalHarga -= subtotal;
                row.remove();
                totalHargaInput.value = totalHarga;

                toggleSubmitButton();
            }
        });

        function toggleSubmitButton() {
            submitButton.disabled = barangList.children.length === 0;
        }

        toggleSubmitButton();
    });
    </script>
</x-layout>
