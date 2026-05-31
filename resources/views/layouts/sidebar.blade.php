
    <!--  Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
      data-sidebar-position="fixed" data-header-position="fixed">
      <!-- Sidebar Start -->
      <aside class="left-sidebar">
        <!-- Sidebar scroll-->
        <div>
          <div class="brand-logo d-flex align-items-center justify-content-between">
            <a href="">
                <h1 class="text-center mt-3"><b>Petshop</b></h1>
            </a>
            <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
              <i class="ti ti-x fs-8"></i>
            </div>
          </div>

          @if (auth()->user()->role == 'admin')
          <!-- Sidebar navigation admin-->
          <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
            <ul id="sidebarnav">
              <li class="nav-small-cap">
                <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                <span class="hide-menu">Home</span>
              </li>
              <li class="sidebar-item">
                <a class="sidebar-link" href="{{ route('admin.dashboard') }}" aria-expanded="false">
                  <span>
                    <i class="ti ti-layout-dashboard"></i>
                  </span>
                  <span class="hide-menu">Dashboard</span>
                </a>
              </li>
              <li class="nav-small-cap">
                <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                <span class="hide-menu">MORE FEATURES</span>
              </li>
              <li class="sidebar-item">
                <a class="sidebar-link" href="/admin/users" aria-expanded="false">
                  <span>
                    <i class="ti ti-users"></i>
                  </span>
                  <span class="hide-menu">Users management</span>
                </a>
              </li>
              <li class="sidebar-item">
                <a class="sidebar-link" href="/admin/services" aria-expanded="false">
                  <span>
                    <i class="ti ti-hand-stop"></i>
                  </span>
                  <span class="hide-menu">Services management</span>
                </a>
              </li>
              <li class="sidebar-item">
                <a class="sidebar-link" href="/admin/sales-report" aria-expanded="false">
                  <span>
                    <i class="ti ti-report"></i>
                  </span>
                  <span class="hide-menu">Sales report</span>
                </a>
              </li>
              <li class="sidebar-item">
                <a class="sidebar-link" href="/admin/service-report" aria-expanded="false">
                  <span>
                    <i class="ti ti-home-cog"></i>
                  </span>
                  <span class="hide-menu">Service report</span>
                </a>
              </li>
            </ul>
          </nav>
          <!-- End Sidebar navigation admin -->
          @endif

          @if (auth()->user()->role == 'kasir')
          <!-- Sidebar navigation kasir-->
          <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
            <ul id="sidebarnav">
              <li class="nav-small-cap">
                <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                <span class="hide-menu">Home</span>
              </li>
              <li class="sidebar-item">
                <a class="sidebar-link" href="{{ route('kasir.dashboard') }}" aria-expanded="false">
                  <span>
                    <i class="ti ti-layout-dashboard"></i>
                  </span>
                  <span class="hide-menu">Dashboard</span>
                </a>
              </li>
              <li class="nav-small-cap">
                <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                <span class="hide-menu">MORE FEATURES</span>
              </li>
              <li class="sidebar-item">
                <a class="sidebar-link" href="/kasir/products" aria-expanded="false">
                  <span>
                    <i class="ti ti-package"></i>
                  </span>
                  <span class="hide-menu">Products management</span>
                </a>
              </li>
              <li class="sidebar-item">
                <a class="sidebar-link" href="/kasir/customers" aria-expanded="false">
                  <span>
                    <i class="ti ti-heart-handshake"></i>
                  </span>
                  <span class="hide-menu">Customers</span>
                </a>
              </li>
              <li class="sidebar-item">
                <a class="sidebar-link" href="/kasir/transactions" aria-expanded="false">
                  <span>
                    <i class="ti ti-cash-banknote"></i>
                  </span>
                  <span class="hide-menu">Transactions</span>
                </a>
              </li>
            </ul>
          </nav>
          <!-- End Sidebar navigation kasir -->
          @endif

          @if(auth()->user()->role == 'dokter')
          <!-- Sidebar navigation dokter -->
          <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
            <ul id="sidebarnav">
              <li class="nav-small-cap">
                <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                <span class="hide-menu">Home</span>
              </li>
              <li class="sidebar-item">
                <a class="sidebar-link" href="{{ route('dokter.dashboard') }}" aria-expanded="false">
                  <span>
                    <i class="ti ti-layout-dashboard"></i>
                  </span>
                  <span class="hide-menu">Dashboard</span>
                </a>
              </li>
              <li class="nav-small-cap">
                <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                <span class="hide-menu">MORE FEATURES</span>
              </li>
              <li class="sidebar-item">
                <a class="sidebar-link" href="/dokter/task" aria-expanded="false">
                  <span>
                    <i class="ti ti-clipboard"></i>
                  </span>
                  <span class="hide-menu">Task List</span>
                </a>
              </li>
            </ul>
          </nav>
          <!-- End sidebar navigation dokter -->
          @endif

          @if(auth()->user()->role == 'customer_service')
          <!-- Sidebar navigation customer service -->
          <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
            <ul id="sidebarnav">
              <li class="nav-small-cap">
                <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                <span class="hide-menu">Home</span>
              </li>
              <li class="sidebar-item">
                <a class="sidebar-link" href="{{ route('custService.dashboard') }}" aria-expanded="false">
                  <span>
                    <i class="ti ti-layout-dashboard"></i>
                  </span>
                  <span class="hide-menu">Dashboard</span>
                </a>
              </li>
              <li class="nav-small-cap">
                <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                <span class="hide-menu">MORE FEATURES</span>
              </li>
              <li class="sidebar-item">
                <a class="sidebar-link" href="/customer-service/pets" aria-expanded="false">
                  <span>
                    <i class="ti ti-paw"></i>
                  </span>
                  <span class="hide-menu">Pets</span>
                </a>
              </li>
              <li class="sidebar-item">
                <a class="sidebar-link" href="/customer-service/customers" aria-expanded="false">
                  <span>
                    <i class="ti ti-heart-handshake"></i>
                  </span>
                  <span class="hide-menu">Customers</span>
                </a>
              </li>
              <li class="sidebar-item">
                <a class="sidebar-link" href="/customer-service/reservations" aria-expanded="false">
                  <span>
                    <i class="ti ti-note"></i>
                  </span>
                  <span class="hide-menu">Reservations</span>
                </a>
              </li>
            </ul>
          </nav>
          <!-- End sidebar navigation customer service -->
          @endif
        </div>
        <!-- End Sidebar scroll-->
      </aside>