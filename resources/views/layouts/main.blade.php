<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title','Perpustakaan')</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900">
  <header class="bg-white shadow">
    <div class="container mx-auto px-4 py-4 flex items-center justify-between">
      <a href="{{ route('home') }}" class="text-xl font-semibold">Perpustakaan</a>
      <nav class="space-x-4">
        <a href="{{ route('home') }}" class="hover:underline">Home</a>
        @auth
          <a href="{{ route('user.loans.index') }}">My Loans</a>
          <a href="{{ route('profile.edit') }}">{{ auth()->user()->name }}</a>
          @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}" class="font-medium">Admin</a>
          @endif
          <form method="POST" action="{{ route('logout') }}" class="inline">@csrf<button type="submit">Logout</button></form>
        @else
          <a href="{{ route('login') }}">Login</a>
          <a href="{{ route('register') }}">Register</a>
        @endauth
      </nav>
    </div>
  </header>

  <main class="container mx-auto px-4 py-6">
    @if(session('success'))
      <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="bg-red-100 text-red-800 p-3 rounded mb-4">{{ session('error') }}</div>
    @endif
    @yield('content')
  </main>

  <footer class="bg-white border-t mt-8">
    <div class="container mx-auto px-4 py-6 text-sm text-gray-500">© {{ date('Y') }} Perpustakaan</div>
  </footer>
</body>
</html>
