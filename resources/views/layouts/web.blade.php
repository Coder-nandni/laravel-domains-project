<!DOCTYPE html>
<html lang="en">
<head>

    <!-- AdminLTE CSS (REQUIRED) -->
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">

    <!-- Your Custom CSS (always after) -->
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter&display=swap" rel="stylesheet">

</head>

<body class="hold-transition sidebar-mini layout-fixed custom-sidebar-layout">

<div class="wrapper">

    {{-- Navbar --}}
    @include('components.header')

    {{-- Sidebar --}}
    @include('components.sidebar')

    {{-- Content Wrapper --}}
    <div class="content-wrapper">

        {{-- Page Content --}}
        @yield('section')

    </div>

    {{-- Footer --}}
    @include('components.footer')

</div>

<!-- JS -->
<script src="{{ asset('admin/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('admin/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('admin/dist/js/adminlte.min.js') }}"></script>

</body>
</html>