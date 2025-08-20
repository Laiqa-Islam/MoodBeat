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
                                    <th>Mood Name</th>
                                    <th>Created At</th>
                                    <th>Edit</th>
                                    <th>Delete</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($moods as $mood)
                                <tr>
                                    <td>{{$mood->name}}</td>
                                    <td>{{$mood->created_at}}</td>
                                    <td>
                                        <a href="{{route('editmood', $mood->id)}}" class="btn btn-square btn-outline-success m-2">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                    </td>
                                    <td>
                                            <a href="{{route('deletemood', $mood->id)}}" class="btn btn-square btn-outline-primary m-2">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                    </td>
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
