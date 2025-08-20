<x-admin-layout>
    <div class="container-fluid pt-4 px-4">
       
        <div class="row g-4">
            <div class="row g-2 mt-3">
                <div class="col-12">
                    <div class="bg-secondary rounded h-100 p-4">
                        <h6 class="mb-4"></h6>
                            <form method="post" action="{{ route('edittrack', $track->id) }}" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label for="mood_id" class="form-label">Mood</label>
                                <select name="mood_id" id="mood_id" class="form-select">
                                    <option selected disabled>Select a mood...</option>
                                    @foreach ($moods as $mood)
                                        <option value="{{ $mood->id }}">{{ $mood->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="category_id" class="form-label">Category</label>
                                <select name="category_id" id="category_id" class="form-select">
                                    <option selected disabled>Select a category...</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="name" class="form-label">Tack Name</label>
                                <input type="text" class="form-control" id="name" name="name">
                            </div>

                            <div class="mb-3">
                                <label for="duration" class="form-label">Duration</label>
                                <input type="text" class="form-control" id="duration" name="duration">
                            </div>

                            <div class="mb-3">
                                <label for="track_file" class="form-label">Track File</label>
                                <input type="file" class="form-control" id="track_file" name="track_file" accept="audio/*">
                            </div>

                            <button type="submit" class="btn btn-pink">Edit Track</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-admin-layout>
