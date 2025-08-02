<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.header')
</head>
<body id="top">

    {{-- Navbar --}}
    @include('partials.navbar')

    {{-- Main content --}}
    <main class="s-content">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('partials.footer')

    {{-- Scripts --}}
    @include('partials.scripts')

</body>
</html>
