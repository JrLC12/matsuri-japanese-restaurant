<style>
    .nav-link.active {
        color: #ffb703 !important;
    }

    @media (min-width: 992px) {
        .navbar-expand-lg .navbar-collapse {
            display: flex !important;
            flex-basis: 0 !important;
        }
    }
</style>

<nav class="navbar navbar-expand-lg fixed-top bg-dark py-3 mt-lg-5 mt-sm-0 container-lg">
    <div class="container d-flex justify-content-between align-items-center">
        <!-- Left Nav -->
        <div class="collapse navbar-collapse justify-content-evenly fw-bold  " id="navMenuLeft">
            <ul class="navbar-nav gap-4">
                <li class="nav-item"><a class="nav-link text-white active" href="#heroTab">Home</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="#menuTab">Menu</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="#aboutTab">About</a></li>
            </ul>
        </div>

        <!-- Center Logo (Desktop) -->

        <div class="logo-container d-none d-lg-flex position-absolute top-50 start-50 translate-middle">
            <a class="navbar-brand d-flex align-items-center justify-content-center" href="#">
                <img src="assets/images/matsuri-logo.png" alt="Matsuri Logo" class="img-fluid">
            </a>
        </div>

        <!-- Right Nav -->
        <div class="collapse navbar-collapse justify-content-evenly fw-bold ms-lg-5 ps-lg-5" id="navMenuRight">
            <ul class="navbar-nav gap-4">
                <li class="nav-item"><a class="nav-link text-white" href="#">Contact</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white" href="#" id="navbarDropdown" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        More
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="../pages/careers/">Careers</a></li>
                        <li><a class="dropdown-item" href="#">FAQ</a></li>
                        <li><a class="dropdown-item" href="#">Gallery</a></li>
                        <li><a class="dropdown-item" href="#">Events</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="#">Locations</a></li>
                    </ul>
                </li>

                <li class="nav-item"><a class="nav-link text-white" href="#javascript:void(0)">Sign in/Sign up</a></li>
            </ul>
        </div>


        <!-- Toggler -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target=".navbar-collapse"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon bg-light rounded"></span>
        </button>
    </div>
</nav>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const navLinks = document.querySelectorAll('.nav-link');

        navLinks.forEach(link => {
            link.addEventListener('click', function () {
                navLinks.forEach(nav => nav.classList.remove('active'));
                this.classList.add('active');
            });
        });
    });
</script>