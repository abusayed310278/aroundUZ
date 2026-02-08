<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - AroundUz</title>

    @include('backend.layouts.partials._head')
</head>
<body class="bg-gray-50">

<div class="flex h-screen overflow-hidden">
    <!-- Sidebar -->
    @include('backend.layouts.partials.sidebar')

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Topbar -->
        @include('backend.layouts.partials.topbar')

        <!-- Page Content -->
        <main class="flex-1 overflow-y-auto bg-gray-50 p-4 lg:p-6">
            @yield('content')
        </main>

        <!-- Footer -->
        @include('backend.layouts.partials.footer')
    </div>
</div>

@include('backend.layouts.partials._scripts')

</body>
</html>
