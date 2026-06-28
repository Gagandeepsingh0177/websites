<!DOCTYPE html>
<html lang="en">

<head>
    @include('common.head-section')
</head>

<body class="position-relative">
    @include('common.header')
    {{-- @include('greentech.header') --}}
    <main>
        @yield('content')
    </main>
    @include('common.footer-section')


    @include('common.custom-script')
    @yield('customScript')
</body>

</html>
