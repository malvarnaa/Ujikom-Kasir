<x-layout>
    <div class="containe">
        <h1>{{ $title }}</h1>
        <div class="card mt-4">
            <div class="card-body">
                
                @if(auth()->user()->role == 'admin')
                <button class="btn btn-primary d-flex ms-auto" data-bs-toggle="modal" data-bs-target="#createUser">Tambah</button>
                @endif
                <table class="table table-striped">
                    <thead style="text-align: center">
                        <tr>
                            <th>No</th>
                            <th>Name</th>
                            <th>Email</th>
                            @if(auth()->user()->role == 'admin')
                            <th>Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody style="text-align: center">
                        @if ($users->isEmpty())
                            <tr>
                                <td colspan="3" style="align-items: center">Tidak ada barang yang harus di tampilkan.</td>
                            </tr>
                        @endif
                        @foreach ($users as $no => $user)
                        <tr>
                            <td>{{ $no+1 }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            @if(auth()->user()->role == 'admin')
                            <td>
                                <button class="btn btn-warning edit-button btn-sm" data-bs-toggle="modal" data-bs-target="#editUser" data-id="{{ $user->id }}">
                                    <i class="bi bi-pen"></i>
                                </button>
                                <form action="{{ route('user.destroy', $user->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" type="submit">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                            @endif
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @include('user.create')
    @include('user.edit')
    @include('user.detail')

    <script>
        Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, delete it!"
        }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
            title: "Deleted!",
            text: "Your file has been deleted.",
            icon: "success"
            });
        }
        });
    </script>

</x-layout>