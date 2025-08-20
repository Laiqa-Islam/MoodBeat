<x-admin-layout>
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="row g-2 mt-3">
                <div class="col-12">
                    <div class="bg-secondary rounded h-100 p-4">
                        <h6 class="mb-4">Add New Track</h6>
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show position-fixed top-0 end-0 m-3 shadow"
                                role="alert" id="successAlert" style="z-index: 1050;">
                                <strong>{{ session('success') }}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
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

                        <!-- Display validation errors -->
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="post" action="{{ route('addtrack') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label for="mood_id" class="form-label">Mood</label>
                                <select name="mood_id" id="mood_id" class="form-select">
                                    <option selected disabled>Select a mood...</option>
                                    @foreach ($moods as $mood)
                                        <option value="{{ $mood->id }}">{{ $mood->name }}</option>
                                    @endforeach
                                </select>
                                @error('mood_id')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="category_id" class="form-label">Category</label>
                                <select name="category_id" id="category_id" class="form-select">
                                    <option selected disabled>Select a category...</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="name" class="form-label">Track Name</label>
                                <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}">
                                @error('name')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="duration" class="form-label">Duration</label>
                                <input type="text" class="form-control" id="duration" name="duration" value="{{ old('duration') }}">
                                @error('duration')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="track_file" class="form-label">Track File</label>
                                <input type="file" class="form-control" id="track_file" name="track_file" accept="audio/*">
                                @error('track_file')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-pink">Add Track</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>