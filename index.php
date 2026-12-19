
<?php
session_start();
error_reporting(0);

if (!isset($_SESSION["admin"])) {
    header("location: ../");
    exit;
}
?>


<!doctype html>
<html lang="id">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>SIPERKAS | Admin</title>

    <!--begin::Theme Init (prevents flash of incorrect theme on load, #6043)-->
    
    </script>
    <!--end::Theme Init-->

   <!--begin::Primary Meta Tags-->
   <meta name="title" content="SIPERKAS | Admin" />
    <meta name="author" content="SIPERKAS" />
    <meta
    name="description"
    content="Sistem Informasi Pengelolaan Ruang Kelas"
    />
<!--end::Primary Meta Tags-->

    <!--begin::Primary Meta Tags-->
    <meta name="title" content="AdminLTE v4 | Dashboard" />
    <meta name="author" content="ColorlibHQ" />
    <meta
      name="description"
      content="AdminLTE is a free Bootstrap 5 admin dashboard template with almost 50 example pages, built with vanilla JS and designed with accessibility in mind."
    />
    <meta
      name="keywords"
      content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq dashboard, colorlibhq admin dashboard, accessible admin panel"
    />
    <!--end::Primary Meta Tags-->

    <!--begin::Accessibility Features-->
    <!-- Skip links will be dynamically added by accessibility.js -->
     
    <link rel="preload" href="../assets/css/adminlte.css" as="style" />
    <!--end::Accessibility Features-->

    <!--begin::Fonts-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css"
      integrity="sha256-5UwXtC6TaPHCAbVQ59waEAqOssHyhn/twyuLRRWszzo="
      crossorigin="anonymous"
      media="print"
      onload="this.media = 'all'"
    />
    <!--end::Fonts-->

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(OverlayScrollbars)-->

    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(Bootstrap Icons)-->

    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="../assets/css/adminlte.css" />
      <link rel="stylesheet" href="../assets/css/custom.css?v=1" />
    <!--end::Required Plugin(AdminLTE)-->

    <!-- jsvectormap -->
     
     
<style>
    /* Sidebar */
    .app-sidebar {
        background-color: #173B57 !important;
    }

    .app-sidebar .sidebar-brand {
        background-color: #123149 !important;
        height: 65px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.10);
    }

    .app-sidebar .brand-link {
        color: #ffffff !important;
    }

    .app-sidebar .brand-image {
        width: 35px;
        height: 35px;
        margin-right: 8px;
    }

    .app-sidebar .brand-text {
        font-size: 23px;
        letter-spacing: 0.5px;
    }

    .app-sidebar .nav-link {
        color: #D5E4EF;
        border-radius: 6px;
        margin: 2px 10px;
        font-size: 18px;
    }

    .app-sidebar .nav-link.active {
        background-color: #2878A5 !important;
        color: #ffffff !important;
    }

    .app-sidebar .nav-link:hover:not(.active) {
        background-color: rgba(255, 255, 255, 0.10);
        color: #ffffff;
    }

    /* Header */
    .app-header {
        border-bottom: 1px solid #E5E9ED;
        min-height: 60px;
    }

    .app-header .nav-link {
        color: #34495E;
        font-size: 17px;
    }

    .app-header .nav-link:hover {
        color: #2878A5;
    }

    /* Ukuran tulisan */
    body {
        font-size: 18px;
    }

    .app-content-header h1 {
        font-size: 32px !important;
    }

    .card-title {
        font-size: 21px;
        font-weight: 600;
    }

    .table {
        font-size: 17px;
    }

    .form-control,
    .form-select,
    .btn {
        font-size: 17px;
    }

    .app-footer {
        font-size: 15px;
    }
</style>

  </head>
  <!--end::Head-->
  <!--begin::Body-->
<body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
      <!--begin::Header-->
      <nav class="app-header navbar navbar-expand bg-body">
        <!--begin::Container-->
        <div class="container-fluid">
          <!--begin::Start Navbar Links-->
          <ul class="navbar-nav align-items-center">
            <li class="nav-item">
              <a
                class="nav-link"
                data-lte-toggle="sidebar"
                href="#"
                role="button"
                aria-label="Toggle sidebar"
              >
                <i class="bi bi-list fs-4"></i>
              </a>
            </li>
            <li class="nav-item d-none d-md-block">
              <span class="nav-link fw-semibold">
                Sistem Informasi Pengelolaan Ruang Kelas
              </span>
            </li>

             
          </ul>
          <!--end::Start Navbar Links-->

          <!--begin::Navbar Search-->
           
          <!--end::Navbar Search-->

          <!--begin::End Navbar Links-->
          <ul class="navbar-nav ms-auto align-items-center">
            <!--begin::Search (small screens: the field above is hidden, so link to the search page)-->
            
            <!--end::Search-->
            <!--begin::Messages Dropdown Menu-->
             
            <!--end::Messages Dropdown Menu-->

            <!--begin::Notifications Dropdown Menu-->
             
            <!--end::Notifications Dropdown Menu-->

            <!--begin::Language Menu-->
             
            <!--end::Language Menu-->

            <!--begin::Fullscreen Toggle-->
            <li class="nav-item">
              <a
                class="nav-link"
                href="#"
                data-lte-toggle="fullscreen"
                aria-label="Toggle fullscreen"
              >
                <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                <i data-lte-icon="minimize" class="bi bi-fullscreen-exit d-none"></i>
              </a>
            </li>
            <!--end::Fullscreen Toggle-->

            <!--begin::Color Mode Toggle (#6010)-->
            
            <!--end::Color Mode Toggle-->

            <li class="nav-item">
              <a href="../logout.php" class="nav-link">
                <i class="bi bi-box-arrow-right"></i> Logout
                 </a>
               </li>

            <!--begin::User Menu Dropdown-->
             
            <!--end::User Menu Dropdown-->
          </ul>
          <!--end::End Navbar Links-->
        </div>
        <!--end::Container-->
      </nav>
      <!--end::Header-->
      <!--begin::Sidebar-->
     
<aside class="app-sidebar shadow" data-bs-theme="dark">

  <!--begin::Sidebar Brand-->
  <div class="sidebar-brand">
    <a href="index.php?page=dashboard" class="brand-link">
      <span class="brand-image opacity-100 d-flex align-items-center justify-content-center">
        <i class="bi bi-building fs-3 text-white"></i>
      </span>
      <span class="brand-text fw-semibold">SIPERKAS</span>
    </a>
  </div>
  <!--end::Sidebar Brand-->

  <!--begin::Sidebar Search-->
  
  <!--end::Sidebar Search-->

  <!--begin::Sidebar Wrapper-->
  <div class="sidebar-wrapper">
    <nav class="mt-2" aria-label="Main navigation">

            <!--begin::Sidebar Menu-->
            <ul
              class="nav sidebar-menu flex-column"
              data-lte-toggle="treeview"
              data-accordion="false"
              id="navigation"
            >
               <li class="nav-item">
                <a href="?page=dashboard" class="nav-link <?= (!isset($_GET['page']) || $_GET['page'] == 'dashboard') ? 'active' : ''; ?>">
                  <i class="nav-icon bi bi-speedometer"></i><p>Dashboard</p>
                </a>
              </li>
               <li class="nav-item">
                <a href="?page=data-ruangan" class="nav-link <?= (isset($_GET['page']) && $_GET['page'] == 'data-ruangan') ? 'active' : ''; ?>">
                  <i class="nav-icon bi bi-door-open"></i>
                  <p>Data Ruangan</p>
                </a>
              </li>
               <li class="nav-item">
               <a href="?page=jadwal-penggunaan-ruangan" class="nav-link <?= (isset($_GET['page']) && $_GET['page'] == 'jadwal-penggunaan-ruangan') ? 'active' : ''; ?>">
                  <i class="nav-icon bi bi-calendar3"></i>
                  <p>Jadwal Penggunaan Ruangan</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="?page=laporan" class="nav-link <?= (isset($_GET['page']) && $_GET['page'] == 'laporan') ? 'active' : ''; ?>">
                  <i class="nav-icon bi bi-clipboard-check"></i>
                  <p>Laporan</p>
                </a>
              </li>
               
            

               
            </ul>
            <!--end::Sidebar Menu-->

            
          </nav>
        </div>
        <!--end::Sidebar Wrapper-->
      </aside>
      <!--end::Sidebar-->
      <!--begin::App Main-->
      
      <?php
      require_once "../config.php";
      $db = new Database();

      require_once "route.php";  
      ?>

      <!--end::App Main-->
      <!--begin::Footer-->
       <footer class="app-footer">
        <div class="float-end d-none d-sm-inline">
          Sistem Informasi Pengelolaan Ruang Kelas
        </div>

        <strong>
          SIPERKAS
        </strong>
         
      </footer>
      <!--end::Footer-->
    </div>
    <!--end::App Wrapper-->
    <!--begin::Script-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->
    <script src="../assets/js/adminlte.js"></script>
    <!--end::Required Plugin(AdminLTE)-->
    <!--begin::OverlayScrollbars Configure-->
    <script>
      const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
      const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
      };
      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);

        // Disable OverlayScrollbars on mobile devices to prevent touch interference
        const isMobile = window.innerWidth <= 992;

        if (
          sidebarWrapper &&
          globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
          !isMobile
        ) {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: {
              theme: Default.scrollbarTheme,
              autoHide: Default.scrollbarAutoHide,
              clickScroll: Default.scrollbarClickScroll,
            },
          });
        }
      });
    </script>
    <!--end::OverlayScrollbars Configure-->

    

    <!-- OPTIONAL SCRIPTS -->

    <!-- sortablejs -->
    
    <!-- Chart.js + AdminLTE chart theme -->
    <!--begin::Third Party Plugin(Chart.js)-->
    
    <!-- jsvectormap -->
     
    <!--end::Script-->
  </body>
  <!--end::Body-->
</html>
