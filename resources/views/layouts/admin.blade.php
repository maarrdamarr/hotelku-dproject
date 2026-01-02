<!DOCTYPE html>
<html>
<head>
    <title>Admin Hotel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="flex">
<aside class="w-64 bg-gray-800 min-h-screen text-white p-4">
    <h2 class="font-bold mb-6">ADMIN</h2>
    <a href="/admin/dashboard" class="block mb-2">Dashboard</a>
    <a href="/admin/bookings" class="block mb-2">Booking</a>
    <a href="/admin/payments" class="block">Payments</a>
    <form action="/logout" method="POST" class="mt-6">
        @csrf
        <button class="text-red-300">Logout</button>
    </form>
</aside>

<main class="flex-1 p-6">
    @yield('content')
</main>
</div>

</body>
</html>
