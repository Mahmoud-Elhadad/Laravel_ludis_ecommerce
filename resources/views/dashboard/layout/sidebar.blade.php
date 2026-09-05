<!DOCTYPE html>
<!--
* CoreUI - Free Bootstrap Admin Template
* @version v5.5.0
* @link https://coreui.io/product/free-bootstrap-admin-template/
* Copyright (c) 2026 creativeLabs Łukasz Holeczek
* Licensed under MIT (https://github.com/coreui/coreui-free-bootstrap-admin-template/blob/main/LICENSE)
-->

<html lang="en">
  <head>
    <base href="./">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <meta name="description" content="CoreUI - Open Source Bootstrap Admin Template">
    <meta name="author" content="Łukasz Holeczek">
    <meta name="keyword" content="Bootstrap,Admin,Template,Open,Source,jQuery,CSS,HTML,RWD,Dashboard">
    <title>CoreUI Free Bootstrap Admin Template</title>
    <link rel="apple-touch-icon" sizes="57x57" href="{{ asset("dashboard") }}/assets/favicon/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="{{ asset("dashboard") }}/assets/favicon/apple-icon-60x60.png">
    <link rel="apple-touch-icon" sizes="72x72" href="{{ asset("dashboard") }}/assets/favicon/apple-icon-72x72.png">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset("dashboard") }}/assets/favicon/apple-icon-76x76.png">
    <link rel="apple-touch-icon" sizes="114x114" href="{{ asset("dashboard") }}/assets/favicon/apple-icon-114x114.png">
    <link rel="apple-touch-icon" sizes="120x120" href="{{ asset("dashboard") }}/assets/favicon/apple-icon-120x120.png">
    <link rel="apple-touch-icon" sizes="144x144" href="{{ asset("dashboard") }}/assets/favicon/apple-icon-144x144.png">
    <link rel="apple-touch-icon" sizes="152x152" href="{{ asset("dashboard") }}/assets/favicon/apple-icon-152x152.png">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset("dashboard") }}/assets/favicon/apple-icon-180x180.png">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset("dashboard") }}/assets/favicon/android-icon-192x192.png">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset("dashboard") }}/assets/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset("dashboard") }}/assets/favicon/favicon-96x96.png">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset("dashboard") }}/assets/favicon/favicon-16x16.png">
    <link rel="manifest" href="{{ asset("dashboard") }}/assets/favicon/manifest.json">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="{{ asset("dashboard") }}/assets/favicon/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">
    <!-- Vendors styles-->
    <link rel="stylesheet" href="{{ asset("dashboard") }}/vendors/simplebar/css/simplebar.css">
    <link rel="stylesheet" href="{{ asset("dashboard") }}/css/vendors/simplebar.css">
    <!-- Main styles for this application-->
    <link href="{{ asset("dashboard") }}/css/style.css" rel="stylesheet">
    <!-- We use those styles to show code examples, you should remove them in your application.-->
    <link href="{{ asset("dashboard") }}/css/examples.css" rel="stylesheet">
    <script src="{{ asset("dashboard") }}/js/config.js"></script>
    <script src="{{ asset("dashboard") }}/js/color-modes.js"></script>


  </head>
  <body>


    <div class="sidebar sidebar-dark sidebar-fixed border-end" id="sidebar">
      <div class="sidebar-header border-bottom">
        <div class="sidebar-brand me-auto">
          <svg role="img" aria-label="CoreUI Logo Full" class="sidebar-brand-full" width="88" height="32" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 312 115">
            <g style="fill: currentColor">
              <path d="M96 24.124 57 1.608a12 12 0 0 0-12 0L6 24.124a12.034 12.034 0 0 0-6 10.393V79.55a12.033 12.033 0 0 0 6 10.392l39 22.517a12 12 0 0 0 12 0l39-22.517a12.033 12.033 0 0 0 6-10.392V34.517a12.034 12.034 0 0 0-6-10.393ZM94 79.55a4 4 0 0 1-2 3.464l-39 22.517a4 4 0 0 1-4 0L10 83.014a4 4 0 0 1-2-3.464V34.517a4 4 0 0 1 2-3.464L49 8.536a4 4 0 0 1 4 0l39 22.517a4 4 0 0 1 2 3.464V79.55Z" />
              <path d="M74.022 70.071h-2.866a4 4 0 0 0-1.925.494L51.95 80.05 32 68.531V45.554l19.95-11.519 17.29 9.455a4 4 0 0 0 1.919.49h2.863a2 2 0 0 0 2-2v-2.71a2 2 0 0 0-1.04-1.756L55.793 27.02a8.04 8.04 0 0 0-7.843.09L28 38.626a8.025 8.025 0 0 0-4 6.929V68.53a8 8 0 0 0 4 6.928l19.95 11.519a8.043 8.043 0 0 0 7.843.088l19.19-10.532a2 2 0 0 0 1.038-1.753v-2.71a2 2 0 0 0-2-2Z" />
              <g transform="translate(118 33)">
                <path d="M50.745.428c-8.28.01-14.99 6.72-15 15v17.277c0 8.285 6.715 15 15 15 8.284 0 15-6.715 15-15V15.428c-.01-8.28-6.72-14.99-15-15Zm7 32.277a7 7 0 0 1-14 0V15.428a7 7 0 0 1 14 0v17.277ZM14.079 8.488a7.01 7.01 0 0 1 7.868 6.075.99.99 0 0 0 .984.865h6.03a1.01 1.01 0 0 0 1-1.097C29.354 6.206 22.38.046 14.243.447 6.161 1-.086 7.762 0 15.864V32.27c-.087 8.101 6.161 14.864 14.244 15.416 8.137.401 15.11-5.759 15.716-13.883a1.01 1.01 0 0 0-.999-1.098h-6.03a.99.99 0 0 0-.985.865 7.01 7.01 0 0 1-7.868 6.076A7.164 7.164 0 0 1 8 32.461V15.672a7.164 7.164 0 0 1 6.079-7.184ZM96.922 27.994a12.158 12.158 0 0 0 7.184-11.077v-3.7c0-6.71-5.44-12.15-12.149-12.15H75a1 1 0 0 0-1 1v44a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1v-17h6.621l7.916 17.413a1 1 0 0 0 .91.587h6.591a1 1 0 0 0 .91-1.414l-8.026-17.659Zm-.816-11.077a4.154 4.154 0 0 1-4.148 4.15h-9.852v-12h9.852a4.154 4.154 0 0 1 4.148 4.15v3.7ZM139 1.067h-26a1 1 0 0 0-1 1v44a1 1 0 0 0 1 1h26a1 1 0 0 0 1-1v-6a1 1 0 0 0-1-1h-19v-12h13a1 1 0 0 0 1-1v-6a1 1 0 0 0-1-1h-13v-10h19a1 1 0 0 0 1-1v-6a1 1 0 0 0-1-1ZM177 1.067h-6a1 1 0 0 0-1 1v22.647a7.007 7.007 0 1 1-14 0V2.067a1 1 0 0 0-1-1h-6a1 1 0 0 0-1 1v22.647a15.003 15.003 0 1 0 30 0V2.067a1 1 0 0 0-1-1Z" />
                <rect width="8" height="38" x="186" y="1.067" rx="1" />
              </g>
            </g>
          </svg>
          <svg role="img" aria-label="CoreUI Logo Signet" class="sidebar-brand-narrow" width="88" height="32" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 102 115">
            <g style="fill: currentColor">
              <path d="M96 24.124 57 1.608a12 12 0 0 0-12 0L6 24.124a12.034 12.034 0 0 0-6 10.393V79.55a12.033 12.033 0 0 0 6 10.392l39 22.517a12 12 0 0 0 12 0l39-22.517a12.033 12.033 0 0 0 6-10.392V34.517a12.034 12.034 0 0 0-6-10.393ZM94 79.55a4 4 0 0 1-2 3.464l-39 22.517a4 4 0 0 1-4 0L10 83.014a4 4 0 0 1-2-3.464V34.517a4 4 0 0 1 2-3.464L49 8.536a4 4 0 0 1 4 0l39 22.517a4 4 0 0 1 2 3.464V79.55Z" />
              <path d="M74.022 70.071h-2.866a4 4 0 0 0-1.925.494L51.95 80.05 32 68.531V45.554l19.95-11.519 17.29 9.455a4 4 0 0 0 1.919.49h2.863a2 2 0 0 0 2-2v-2.71a2 2 0 0 0-1.04-1.756L55.793 27.02a8.04 8.04 0 0 0-7.843.09L28 38.626a8.025 8.025 0 0 0-4 6.929V68.53a8 8 0 0 0 4 6.928l19.95 11.519a8.043 8.043 0 0 0 7.843.088l19.19-10.532a2 2 0 0 0 1.038-1.753v-2.71a2 2 0 0 0-2-2Z" />
            </g>
          </svg>
        </div>
        <button class="btn-close d-lg-none" type="button" data-coreui-theme="dark" aria-label="Close" onclick="coreui.Sidebar.getInstance(document.querySelector('#sidebar')).toggle()"></button>
      </div>

      <ul class="sidebar-nav" data-coreui="navigation" data-simplebar>
        <li class="nav-item">
          <a class="nav-link" href="{{ route("index") }}">
            <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
              <path fill="var(--ci-primary-color, currentcolor)" d="M425.706 142.294A240 240 0 0 0 16 312v88h144v-32H48v-56c0-114.691 93.309-208 208-208s208 93.309 208 208v56H352v32h144v-88a238.43 238.43 0 0 0-70.294-169.706" class="ci-primary" />
              <path fill="var(--ci-primary-color, currentcolor)" d="M80 264h32v32H80zm160-136h32v32h-32zm-104 40h32v32h-32zm264 96h32v32h-32zm-102.778 71.1 69.2-144.173-28.85-13.848-69.183 144.135a64.141 64.141 0 1 0 28.833 13.886M256 416a32 32 0 1 1 32-32 32.036 32.036 0 0 1-32 32" class="ci-primary" />
            </svg>
            Dashboard
            <span class="badge badge-sm bg-info ms-auto">NEW</span>
          </a>
        </li>
        <li class="nav-title">UI Elements</li>

         {{-- start Admins --}}
        <li class="nav-group">
          <a class="nav-link nav-group-toggle" href="#">
             <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" class="me-3" viewBox="0 0 512 512">
                <path d="M0 0h512v512H0z" fill="none" />
                <path fill="currentColor" d="m462.541 316.3l-64.344-42.1l24.774-45.418A79.1 79.1 0 0 0 432.093 192v-72a103.941 103.941 0 0 0-174.609-76.477L279.232 67a71.989 71.989 0 0 1 120.861 53v72a46.8 46.8 0 0 1-5.215 21.452L355.962 284.8l89.058 58.274a42.16 42.16 0 0 1 19.073 35.421V432h-72v32h104v-85.506a74.06 74.06 0 0 0-33.552-62.194" />
                <path fill="currentColor" d="m318.541 348.3l-64.343-42.1l24.773-45.418A79.1 79.1 0 0 0 288.093 224v-72A104.21 104.21 0 0 0 184.04 47.866C126.723 47.866 80.093 94.581 80.093 152v72a78 78 0 0 0 9.015 36.775l24.908 45.664L50.047 348.3A74.02 74.02 0 0 0 16.5 410.4L16 496h336.093v-85.506a74.06 74.06 0 0 0-33.552-62.194m1.552 115.7H48.186l.31-53.506a42.16 42.16 0 0 1 19.073-35.421l88.682-58.029l-39.051-71.592A46.84 46.84 0 0 1 112.093 224v-72a72 72 0 1 1 144 0v72a46.8 46.8 0 0 1-5.215 21.452L211.962 316.8l89.058 58.274a42.16 42.16 0 0 1 19.073 35.421Z" />
            </svg>
            Admins
          </a>
          <ul class="nav-group-items compact">

            <li class="nav-item">
              <a class="nav-link" href="{{ route("admin.index") }}">
                <span class="nav-icon"><span class="nav-icon-bullet"></span></span>
                All admins
                <span class="badge badge-sm bg-success ms-auto">Free</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route("admin.create") }}">
                <span class="nav-icon"><span class="nav-icon-bullet"></span></span>
                New admin
                <span class="badge badge-sm bg-primary ms-auto">NEW</span>
              </a>
            </li>
          </ul>
        </li>
        {{-- End Admins --}}

         {{-- start product --}}
        <li class="nav-group">
          <a class="nav-link nav-group-toggle" href="#">
             <svg xmlns="http://www.w3.org/2000/svg" width="1em" class="me-3" height="1em" viewBox="0 0 24 24">
                <path d="M0 0h24v24H0z" fill="none" />
                <g fill="currentColor" fill-rule="evenodd" clip-rule="evenodd">
                    <path d="M4.48 8.68c.17.3.39.34.57.21c.39-.25-.26-.52.13-3.09c.43-2.81 2-1.81 2.35-2.2a.36.36 0 0 0 0-.5c-.29-.31-.93-.11-1.17-.11c-1.42 0-2.23 1.25-2.36 2.68a9.2 9.2 0 0 0 .48 3.01m5.899 4.549a.29.29 0 0 0-.007.337a.3.3 0 0 0 .087.083c.09.07-.22.25 2.25-.77l.22-.09c-.054.806.134 1.61.54 2.31a.35.35 0 0 0 .35.35c.85 0 .14-2.88-.15-2.93c0-.09-.13.1 2.82-1.33c2.449-1.19 2.789-.87 2.939-1.31c.57-1.79-8.53 2.48-9.05 3.35m.031 2.45c-.82.56-.74.88.19 1a4.2 4.2 0 0 1 2.27 1.61a4.3 4.3 0 0 1 .82 1.77c.18.36.4.44.76-.35c-.26-2.52-2.32-4.19-4.04-4.03" />
                    <path d="M22.427 7.37c-.53-1.64-2.31-3.82-4-3.44c-.459.11-.949.25-1.439.39c-.19-.51-.36-.93-.41-1.06A4.25 4.25 0 0 0 9 2.59a8.18 8.18 0 0 0-.77 5.58a24 24 0 0 0-3.27 2a3.53 3.53 0 0 0-2.77 1.539a15.44 15.44 0 0 0-2.19 7.5a2.36 2.36 0 0 0 .48 1.409c.07.08 4 3.16 6.86 2.79a2 2 0 0 0 1.519-.82c1.9-3.06-.31-11.819-2.77-11.939a1.2 1.2 0 0 0-.23-.17a8.1 8.1 0 0 1 2.47-1.67q.057.255.14.5c.36 1 1.11.69 1 .27a.3.3 0 0 0-.27-.23c0-.11-.12.06-.23-.86a61 61 0 0 1 7.6-2.85c.5 1.39.2 1.21.28 1.36a.35.35 0 0 0 .11.68c.449 0 .709-.39.639-1.08a6.5 6.5 0 0 0-.26-1.2c1.16-.35 1.45-.48 1.7-.38a3.2 3.2 0 0 1 1.43 1.2c.368.45.653.96.84 1.51c1 3.16 2.43 6.37.79 9.31c-.27.49-1 .53-1.6.74c-2.44.92-9.26 4.509-10.59 4.529a.345.345 0 0 0 0 .69c2.55 0 5.67-2.47 10.93-4.27c.75-.26 1.65-.26 2.18-1.17c1.98-3.33.54-6.659-.59-10.189M6.94 11.988c1 1.34 1.67 5.31 1.7 7a5.4 5.4 0 0 1-.7 2.999c-1.14 1.74-6.5-2-6.57-2.13c-.56-.64 0-3.25.42-5s1-3.329 2.46-3.909a3.09 3.09 0 0 1 2.69 1.04m2-4.2a7.6 7.6 0 0 1 .69-4.1a3.3 3.3 0 0 1 2-1.809a3.6 3.6 0 0 1 2.37.11c1.22.5 1.63 1.44 2.16 2.65a50 50 0 0 0-7.25 3.14z" />
                    <path d="M21.348 13.359a3 3 0 0 1 1-.48c.5 0 .5-.94-.26-.9a3.7 3.7 0 0 0-1.42.76a7.9 7.9 0 0 0-2.19 5.12c0 .59.31.49 1-.45a11.7 11.7 0 0 1 1.87-4.05" />
                </g>
            </svg>
            Products
          </a>
          <ul class="nav-group-items compact">

             <li class="nav-item">
              <a class="nav-link" href="{{ route("product.index") }}">
                <span class="nav-icon"><span class="nav-icon-bullet"></span></span>
                All products
                <span class="badge badge-sm bg-success ms-auto">Free</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route("product.create") }}">
                <span class="nav-icon"><span class="nav-icon-bullet"></span></span>
                New product
                <span class="badge badge-sm bg-primary ms-auto">NEW</span>
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="{{ route("cat.index") }}">
                <span class="nav-icon"><span class="nav-icon-bullet"></span></span>
                All categories
                <span class="badge badge-sm bg-success ms-auto">Free</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route("cat.create") }}">
                <span class="nav-icon"><span class="nav-icon-bullet"></span></span>
                New category
                <span class="badge badge-sm bg-primary ms-auto">NEW</span>
              </a>
            </li>
          </ul>
        </li>
        {{-- End product --}}

        {{-- start messages --}}

         <li class="nav-item">
              <a class="nav-link" href="{{ route("dashboard.show.ms") }}">
                  <svg class="icon icon-lg me-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                  <path fill="var(--ci-primary-color, currentcolor)" d="M274.6 25.623a32.01 32.01 0 0 0-37.2 0L16 183.766V496h480V183.766ZM464 402.693 339.97 322.96 464 226.492ZM256 51.662 454.429 193.4 311.434 304.615 256 268.979l-55.434 35.636L57.571 193.4ZM48 226.492l124.03 96.468L48 402.693ZM464 464H48v-23.265l208-133.714 208 133.714Z" class="ci-primary" />
                </svg>
                User's Messages
                <span class="badge badge-sm bg-success ms-auto">Free</span>
              </a>
            </li>

        {{-- end messages --}}

        <li class="nav-divider"></li>
        <li class="nav-title">Extras</li>
        @if(!Auth::guard("dashboard")->check())

            <li class="nav-group">
            <a class="nav-link nav-group-toggle" href="#">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                <path fill="var(--ci-primary-color, currentcolor)" d="M384 200v-56a128 128 0 0 0-256 0v56H88v128c0 92.635 75.364 168 168 168s168-75.365 168-168V200Zm-224-56a96 96 0 0 1 192 0v56H160Zm232 184c0 74.99-61.01 136-136 136s-136-61.01-136-136v-96h272Z" class="ci-primary" />
                </svg>
                Authentication
            </a>
            <ul class="nav-group-items compact">
                <li class="nav-item">
                <a class="nav-link" href="{{ route("login.form") }}" target="_top">
                    <span class="nav-icon"><span class="nav-icon-bullet"></span></span>
                    Login
                </a>
                </li>



                </li>
            </ul>
            </li>
        @endif

      </ul>

      <div class="sidebar-footer border-top d-none d-md-flex">
        <button class="sidebar-toggler" type="button" data-coreui-toggle="unfoldable"></button>
      </div>
    </div>

