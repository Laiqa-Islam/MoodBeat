  <style>
    .dropdown-item.active,
    .dropdown-link.active {
        background-color: #ff2c55;
        color: #fff;
        border-radius: 5px;
    }
</style>
  
  <div class="sidebar pe-4 pb-3 bg-secondary">
      <nav class="navbar navbar-dark">
          <a href="index.php" class="navbar-brand mx-4 mb-3">
              <h3 class="text-pink">
                  <img src="img/Favicon (1).png" alt="" style="height: 30px"> ne Music
              </h3>
          </a>
          <div class="d-flex align-items-center ms-4 mb-4">
              <div class="position-relative">
                  <img class="rounded-circle" src="img/user.jpg" alt="" style="width: 40px; height: 40px;">
                  <div
                      class="bg-success rounded-circle border border-2 border-white position-absolute end-0 bottom-0 p-1">
                  </div>
              </div>
              <div class="ms-3">
                  <h6 class="mb-0">
                      {{ Auth::user()->name }}
                  </h6>
              </div>
          </div>

          <div class="navbar-nav w-100">
              <a href="{{route('admindashboard')}}" class="nav-item nav-link active">
                  <i class="fa fa-tachometer-alt me-2"></i>Dashboard
              </a>

              <!-- Songs Dropdown Always Open -->
              <!-- side tables name -->
              <!-- side tables name -->
              <div class="nav-item dropdown" id="userDropdown">
                  <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                      <i class="fa fa-music me-2"></i>User
                  </a>
                  <div class="dropdown-menu bg-transparent border-0">
                      {{-- <a href="{{route('useractivity')}}" class="dropdown-item user-link"> User Activity</a> --}}
                      <a href="{{route('userlist')}}" class="dropdown-item user-link">User List</a>
                  </div>
              </div>



              <div class="nav-item dropdown">
                  <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                      <i class="fa fa-music me-2"></i>Category
                  </a>
                  <div class="dropdown-menu bg-transparent border-0">
                      <a href="{{route('addcategory')}}" class="dropdown-item">Add Category</a>
                      {{-- <a href="{{route('categorylist')}}" class="dropdown-item">Category List</a> --}}

                  </div>
              </div>

              <div class="nav-item dropdown">
                  <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                      <i class="fa fa-music me-2"></i>Mood
                  </a>
                  <div class="dropdown-menu bg-transparent border-0">
                      <a href="{{route('addmood')}}" class="dropdown-item">Add Mood</a>
                      <a href="{{route('moodlist')}}" class="dropdown-item">Mood List</a>

                  </div>
              </div>
{{-- 
              <div class="nav-item dropdown">
                  <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                      <i class="fa fa-music me-2"></i>Downloads
                  </a>
                  <div class="dropdown-menu bg-transparent border-0">
                      <a href="adddownloads.html" class="dropdown-item">Add Downloads</a>
                      <a href="downloads.html" class="dropdown-item">Downloads List</a>
                      <!-- <a href="addsongs.html" class="dropdown-item">Add Mood</a> -->
                  </div>
              </div> --}}


              <div class="nav-item dropdown">
                  <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                      <i class="fa fa-music me-2"></i>Tracks
                  </a>
                  <div class="dropdown-menu bg-transparent border-0">
                      <a href="{{route('addtrack')}}" class="dropdown-item">Add Tracks</a>
                      <a href="{{route('tracklist')}}" class="dropdown-item">Tracks List</a>

                  </div>
              </div>

              <div class="nav-item dropdown">
                  <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                      <i class="fa fa-music me-2"></i>User Mixes
                  </a>
                  <div class="dropdown-menu bg-transparent border-0">
                      <a href="{{route('mixlist')}}" class="dropdown-item"> User Mixes List</a>
                  </div>
              </div>
          </div>

      </nav>
  </div>

  <div class="content">
      <!-- Navbar Start -->
      <nav class="navbar navbar-expand bg-secondary navbar-dark sticky-top px-4 py-0">
          <a href="#" class="sidebar-toggler flex-shrink-0">
              <i class="fa fa-bars"></i>
          </a>
          <div class="navbar-nav align-items-center ms-auto">
              <div class="nav-item dropdown">
                  <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                      <img class="rounded-circle me-lg-2" src="img/user.jpg" alt=""
                          style="width: 40px; height: 40px;">
                      <span class="d-none d-lg-inline-flex">
                          {{ Auth::user()->name }}
                      </span>
                  </a>
                  <div class="dropdown-menu dropdown-menu-end bg-secondary border-0 rounded-0 rounded-bottom m-0">
                      <a href="{{ route('profile.edit') }}" class="dropdown-item">{{ __('Profile') }}</a>
                      <a href="#" class="dropdown-item">Settings</a>
                      <form method="POST" action="{{ route('logout') }}">
                          @csrf
                          <a href="{{ route('logout') }}" 
                              onclick="event.preventDefault(); this.closest('form').submit();">
                              {{ __('Log Out') }}
                          </a>
                      </form>
                  </div>
              </div>
          </div>
      </nav>
