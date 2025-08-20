<x-admin-layout>
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="row g-2 mt-3">
                <div class="col-12">
                    <div class="bg-secondary rounded h-100 p-4">
                        <h6 class="mb-4">Delete Track</h6>
                        <form method="post" action="{{ route('deletetrack', $track->id) }}" enctype="multipart/form-data">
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
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>