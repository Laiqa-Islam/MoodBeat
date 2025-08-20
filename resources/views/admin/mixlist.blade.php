<x-admin-layout>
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
                                    <th>Mix Id</th>
                                    <th>User Id</th>
                                    <th>Title</th>
                                    <th>Created at</th>
                                    <th>Mix File</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($mixes as $mix)
                                <tr>
                                    <td>{{$mix->id}}</td>
                                    <td>{{$mix->user->name}}</td>
                                    <td>{{$mix->title}}</td>
                                    <td>{{$mix->created_at}}</td>
                                    <td><audio controls src="{{ asset($mix->file_path) }}" class="w-full mb-4"></audio></td>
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
