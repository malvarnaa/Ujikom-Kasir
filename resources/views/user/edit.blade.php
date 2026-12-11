<div class="modal fade" id="editUser" tabindex="-1" aria-labelledby="editUserLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editUserLabel">Edit Data Kasir</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('user.update', $user->id) }}" method="POST">
                <div class="modal-body">
                    @csrf
                    @method('PUT')
                    <!-- Form Fields -->
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Kasir</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                        @error('name')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password (Kosongkan jika tidak ingin mengubah)</label>
                        <input type="password" class="form-control" id="password" name="password">
                        @error('password')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="jk" class="form-label">Jenis Kelamin</label>
                        <select class="form-control" id="jk" name="jk" required>
                            <option value="Laki-laki" {{ old('jk', $user->jk) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('jk', $user->jk) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('jk')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="role" class="form-label">Role</label>
                        <input type="text" class="form-control" id="role" value="{{ old('role', $user->role) }}" disabled>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
{{-- <script>
    $(document).ready(function() {
        $('.edit-button').on('click', function() {
            var id = $(this).data('id');  // Get user ID from data-id attribute
            $.ajax({
                url: '/users/' + id + '/edit',  // This should correctly target the edit route
                method: 'GET',
                success: function(data) {
                    // Populate the modal form with the user data
                    $('#editForm').attr('action', '/users/update/' + data.id);  // Set the correct action URL
                    $('#name').val(data.name);
                    $('#email').val(data.email);
                    $('#password').val('');
                    $('#jk').val(data.jk);
                    $('#role').val(data.role);  // User's role (readonly or editable as needed)
                    
                    // Show the modal after populating data
                    $('#editUser').modal('show');
                },
                error: function(xhr) {
                    console.error(xhr);
                }
            });
        });
    });
</script> --}}
