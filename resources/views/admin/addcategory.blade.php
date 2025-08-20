  <x-admin-layout>
      <div class="container mt-3">
          <div class="row g-2">
              <div class="col-12">
                  <div class="bg-secondary rounded h-100 p-4">
                      <h6 class="mb-4">Add New Category</h6>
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

                      <form method="post" action="{{ route('addcategory') }}" enctype="multipart/form-data">
                          @csrf
                          <div class="mb-3">
                              <label for="category_name" class="form-label">Category Name</label>
                              <input type="text" class="form-control" id="category_name" name="name" required>
                          </div>

                          <button type="submit" class="btn btn-primary">Add Category</button>
                      </form>
                  </div>
              </div>
          </div>
      </div>
  </x-admin-layout>
