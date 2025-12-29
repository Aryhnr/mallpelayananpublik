<!DOCTYPE html>
<html lang="en">
<head>
    @include('layouts.partials.head')
</head>

<body>

    @include('layouts.partials.navbar')

    {{-- Header Halaman --}}
    @yield('header')

    {{-- Content Halaman --}}
    @yield('content')

    @include('layouts.partials.footer')

    @include('layouts.partials.script')

</body>
</html>
