<!DOCTYPE html>
<html>
<head>
    <title>ChatApp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        #clock {
            font-size: 16px;
            font-weight: bold;
            color: #ffffff;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-3">
        <div class="container d-flex justify-content-between align-items-center">
            
            <!-- Left Side -->
            <a class="navbar-brand" href="/chat">ChatApp</a>
            
            <!-- Center Clock -->
            <div id="clock" class="text-center flex-grow-1"></div>
            
            <!-- Right Side -->
         <!-- Right Side -->
<div class="d-flex align-items-center">
    @auth
        <div class="dropdown me-2">
            <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle"
               id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="{{ Auth::user()->profile_photo ? asset('uploads/profiles/'.Auth::user()->profile_photo) : 'https://via.placeholder.com/40' }}"
                     class="rounded-circle me-2" width="40" height="40">
                <span>{{ Auth::user()->name }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                <li>
                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#profilePhotoModal">
                        Change Photo
                    </a>
                </li>
                <li><a class="dropdown-item text-danger" href="/logout">Logout</a></li>
            </ul>
        </div>
    @endauth
    @guest
        <a href="/login" class="btn btn-sm btn-primary">Login</a>
        <a href="/register" class="btn btn-sm btn-success">Register</a>
    @endguest
</div>

        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>

    <!-- ✅ Add Bootstrap JS here -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

    <script>
        function updateClock() {
            let now = new Date();
            let options = { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' };
            let dateStr = now.toLocaleDateString(undefined, options);
            let timeStr = now.toLocaleTimeString();
            document.getElementById('clock').textContent = dateStr + ' ' + timeStr;
        }
        setInterval(updateClock, 1000);
        updateClock();
    </script>
    <!-- Profile Photo Modal -->
<div class="modal fade" id="profilePhotoModal" tabindex="-1" aria-labelledby="profilePhotoLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="{{ route('profile.updatePhoto') }}" method="POST" enctype="multipart/form-data" class="modal-content">
        @csrf
        <div class="modal-header">
            <h5 class="modal-title">Update Profile Photo</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <input type="file" name="profile_photo" class="form-control" accept="image/*" required>
        </div>
        <div class="modal-footer">
            <button type="submit" class="btn btn-success">Upload</button>
        </div>
    </form>
  </div>
</div>

</body>
</html>
