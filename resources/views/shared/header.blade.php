<header>
    <div class="py-3 px-3 bg-dark text-white">
        <div class="container">

            <nav class="navbar navbar-expand-lg navbar-dark p-0">

                <!-- Brand -->
                <a href="{{ route('dashboard') }}"
                    class="navbar-brand d-flex align-items-center text-white text-decoration-none">
                    <h3 class="mb-0">Sistem Gudang</h3>
                </a>

                <!-- Toggle Button (Mobile) -->
                <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarGudang" aria-controls="navbarGudang" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Menu + Logout -->
                <div class="collapse navbar-collapse" id="navbarGudang">

                    <!-- Menu -->
                    <ul class="navbar-nav mx-auto my-2 my-lg-0 text-small text-center">
                        <li class="nav-item">
                            <a href="{{ route('dashboard') }}" class="nav-link text-white">
                                Home
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('barang.index') }}" class="nav-link text-white">
                                Barang Masuk
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('barang.keluar') }}" class="nav-link text-white">
                                Barang Keluar
                            </a>
                        </li>
                    </ul>

                    <!-- Logout -->
                    <div class="text-center text-lg-end mt-3 mt-lg-0">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-light px-4 rounded-pill fw-semibold"
                                style="border: 1px solid rgba(255,255,255,0.4);">
                                Logout
                            </button>
                        </form>
                    </div>

                </div>

            </nav>

        </div>
    </div>
</header>
