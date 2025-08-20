<x-admin-layout>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show position-fixed top-0 end-0 m-3 shadow" role="alert"
            id="successAlert" style="z-index: 1050;">
            <strong>{{ session('success') }}</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>

        <script>
            setTimeout(() => {
                const alertEl = document.getElementById('successAlert');
                if (alertEl) {
                    const alert = bootstrap.Alert.getOrCreateInstance(alertEl);
                    alert.close();
                }
            }, 3000);
        </script>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show position-fixed top-0 end-0 m-3 shadow" role="alert"
            id="errorAlert" style="z-index: 1050;">
            <strong>{{ session('error') }}</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>

        <script>
            setTimeout(() => {
                const alertEl = document.getElementById('errorAlert');
                if (alertEl) {
                    const alert = bootstrap.Alert.getOrCreateInstance(alertEl);
                    alert.close();
                }
            }, 3000);
        </script>
    @endif
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-12">
                <div class="bg-secondary rounded h-100 p-4">
                    <div class="table-responsive">
                        <style>
                            /* Make all td and th vertically center aligned */
                            table td,
                            table th {
                                vertical-align: middle !important;
                            }
                        </style>

                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Created At</th>
                                    <th>is_active</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                    <tr>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->role }}</td>
                                        <td>{{ $user->created_at }}</td>
                                        <td>{{ $user->is_active }}</td>
                                        <td>
                                            <a href="{{ route('blockuser', $user->id) }}"
                                                class="btn btn-outline-success">
                                                Block Activity
                                            </a>
                                        </td>
                                        {{-- <td>
                                                <a href="{{route('deleteuser', $user->id)}}" class="btn btn-square btn-outline-primary m-2">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        </td> --}}
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
