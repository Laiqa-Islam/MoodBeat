<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>One Music</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <link rel="icon" type="image/x-icon" href="img/Favicon (1).png">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Roboto:wght@500;700&display=swap"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">


    <style>
        .btn-pink {
            background-color: #ff2c55;
            color: white;
            border: none;
        }

        .btn-pink:hover {
            background-color: #e02148;
            color: white;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
        }

        .content {
            margin-left: 250px;
            width: calc(100% - 250px);
        }
    </style>
</head>

<body>
    <div class="container-fluid position-relative d-flex p-0">
        @include('layouts.adminNav')
        {{ $slot }}
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/chart/chart.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>
    <script src="js/main.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const currentPage = window.location.pathname.split("/").pop();
            const dropdownLinks = document.querySelectorAll(".dropdown-item:not([href='{{ route('logout') }}'])");

            dropdownLinks.forEach(link => {
                const linkPage = link.getAttribute("href");
                if (currentPage === linkPage) {
                    link.classList.add("active");
                    const parentDropdown = link.closest(".nav-item.dropdown");
                    if (parentDropdown) {
                        const toggleLink = parentDropdown.querySelector(".nav-link");
                        toggleLink.classList.add("active");
                        const dropdownMenu = parentDropdown.querySelector(".dropdown-menu");
                        dropdownMenu.classList.add("show");
                    }
                }
            });
        });
    </script>
</body>

</html>
