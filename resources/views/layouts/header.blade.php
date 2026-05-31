<body>
    <div class="body-wrapper">
        <!--  Header Start -->
        <header class="app-header">
            <nav class="navbar navbar-expand-lg navbar-light">
                <ul class="navbar-nav">
                    <li class="nav-item d-block d-xl-none">
                        <a class="nav-link sidebartoggler nav-icon-hover" id="headerCollapse" href="javascript:void(0)">
                            <i class="ti ti-menu-2"></i>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-icon-hover" href="javascript:void(0)">
                            <i class="ti ti-bell-ringing"></i>
                            <div class="notification bg-primary rounded-circle"></div>
                        </a>
                    </li>
                </ul>
                <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
                    <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
                        <li class="nav-item dropdown">
                            <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="/vendor/template/src/assets/images/profile/user-1.jpg" alt=""
                                    width="35" height="35" class="rounded-circle">
                            </a>
                            <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up"
                                aria-labelledby="drop2">
                                <div class="message-body">

                                    <button class="btn btn-sm btn-dark d-flex align-items-center gap-2 dropdown-item"
                                        data-bs-toggle="modal" data-bs-target="#profileModal">
                                        <i class="ti ti-user fs-6"></i>
                                        <p class="mb-0 fs-3">My Profile</p>
                                    </button>

                                    @if (auth()->user()->role == 'admin')
                                        <button
                                            class="btn btn-sm btn-dark d-flex align-items-center gap-2 dropdown-item"
                                            data-bs-toggle="modal" data-bs-target="#configModal">
                                            <i class="ti ti-settings fs-6"></i>
                                            <p class="mb-0 fs-3">Store Configuration</p>
                                        </button>
                                    @endif
                                    <a href="{{ route('logout') }}"
                                        class="btn btn-outline-primary mx-3 mt-2 d-block">Logout</a>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>
        </header>
        <div class="container-fluid">
            <div class="modal fade" id="profileModal" tabindex="-1" aria-labelledby="profileModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="profileModalLabel">Your profile</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="/auth/edit/user/{{ auth()->user()->id }}" method="POST">
                                @csrf
                                @method('put')
                                <label for="" class="form-label">Name</label>
                                <input type="text" name="name" class="form-control"
                                    value="{{ auth()->user()->name }}" required>

                                <label for="" class="form-label mt-3">Email</label>
                                <input type="text" name="email" class="form-control"
                                    @if ($errors->has('email')) style="background-color: rgb(255, 238, 238); border: rgb(255, 180, 180) solid;" @endif
                                    value="{{ auth()->user()->email }}" required>
                                @if ($errors->has('email'))
                                    <div class="form-text" style="color: red;">The email has already been taken</div>
                                @endif

                                <label for="" class="form-label mt-3">Role</label>
                                <input type="text" class="form-control"
                                    value="@if (auth()->user()->role == 'customer_service') customer service @else {{ auth()->user()->role }} @endif"
                                    disabled required>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-sm btn-primary">Save changes</button>
                            </form>
                            <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="configModal" tabindex="-1" aria-labelledby="configModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="configModalLabel">Shop configuration</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="/admin/configuration/update" method="POST">
                                @csrf
                                @method('put')
                                <label for="" class="form-label">Shop name</label>
                                <input type="text" name="nama_toko" class="form-control"
                                    value="{{ $config->nama_toko ?? '' }}" required>

                                <label for="" class="form-label mt-3">Address</label>
                                <input type="text" name="alamat" class="form-control"
                                    value="{{ $config->alamat ?? '' }}" required>

                                <label for="" class="form-label mt-3">Phone number</label>
                                <input type="text" name="telp" class="form-control"
                                    value="{{ $config->telp ?? '' }}" required>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-sm btn-primary">Save changes</button>
                            </form>
                            <button type="button" class="btn btn-sm btn-light"
                                data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
