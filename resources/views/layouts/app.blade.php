<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Halcon Web Application')</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/halcon.css') }}" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark halcon-navbar shadow-sm">
        <div class="container">
            <a class="navbar-brand font-weight-bold d-flex align-items-center" href="{{ route('home') }}">
                <span class="brand-mark mr-2">H</span> Halcon
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavigation">
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item {{ request()->routeIs('home', 'orders.track') ? 'active' : '' }}"><a class="nav-link" href="{{ route('home') }}">Track Order</a></li>
                    @auth
                        @can('view-dashboard')
                            <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                        @endcan
                        @can('manage-users')
                            <li class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}"><a class="nav-link" href="{{ route('users.index') }}">Users</a></li>
                        @endcan
                        @can('view-orders')
                            <li class="nav-item {{ request()->routeIs('orders.*') && !request()->routeIs('orders.track') ? 'active' : '' }}"><a class="nav-link" href="{{ route('orders.index') }}">Orders</a></li>
                        @endcan
                        @if(Auth::user()->hasRole('Sales'))
                            <li class="nav-item"><a class="nav-link" href="{{ route('orders.create') }}">Create Order</a></li>
                        @endif
                        @can('view-archived-orders')
                            <li class="nav-item {{ request()->routeIs('archived-orders.*') ? 'active' : '' }}"><a class="nav-link" href="{{ route('archived-orders.index') }}">Archived Orders</a></li>
                        @endcan
                    @endauth
                </ul>
                <ul class="navbar-nav ml-auto">
                    @guest
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    @else
                        <li class="nav-item"><span class="navbar-text mr-3"><span class="role-pill">{{ Auth::user()->role->name }}</span></span></li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-4 py-md-5">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <strong>Success.</strong> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger shadow-sm" role="alert">
                    <strong>Please review the following:</strong>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </div>
    </main>
    <footer class="halcon-footer py-4 mt-auto">
        <div class="container d-flex flex-column flex-sm-row justify-content-between">
            <span>Halcon Web Application</span>
            <span>Order management and tracking</span>
        </div>
    </footer>
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
