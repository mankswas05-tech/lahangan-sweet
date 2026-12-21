<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') | Lahangan Sweet</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#F6F5F0] text-gray-800">
    @include('admin.partials.sidebar')

    <div class="min-h-screen md:pl-60">
        @include('admin.partials.header', ['pageTitle' => trim($__env->yieldContent('title', 'Admin'))])

        <main class="mx-auto w-full max-w-[1440px] p-5 md:px-8 md:py-9">
            @yield('content')
        </main>
    </div>
</body>
</html>
