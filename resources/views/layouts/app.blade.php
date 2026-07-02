<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mobile Shop System</title>

    <!-- Google Fonts (Inter) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 (For Dashboard Icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
            color: #333333;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .main-content {
            flex: 1;
        }
        .navbar-custom {
            background-color: #1e293b !important; /* Deep modern slate gray */
            box-shadow: 0 2px 4px rgba(0,0,0,0.08);
        }
        .navbar-custom .navbar-brand {
            font-weight: 700;
            letter-spacing: -0.5px;
        }
        .navbar-custom .nav-link {
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            border-radius: 0.375rem;
            transition: all 0.2s ease;
        }
        .navbar-custom .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.08);
            color: #ffffff !important;
        }
        .navbar-custom .nav-item.active .nav-link {
            background-color: rgba(255, 255, 255, 0.15);
            color: #ffffff !important;
        }
        /* Fix Laravel pagination arrow too big */
        .pagination svg,
        .page-link svg {
            width: 16px !important;
            height: 16px !important;
        }
        /* Fix Laravel pagination */
        .pagination {
            justify-content: center;
        }

        .pagination svg,
        .page-link svg,
        nav[role="navigation"] svg {
            width: 16px !important;
            height: 16px !important;
        }

        nav[role="navigation"] .hidden {
            display: none !important;
        }
    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom py-3">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('dashboard') }}">
            <i class="fa-solid fa-mobile"></i>
            <span>Mobile Shop</span>
        </a>

        <button class="navbar-toggler border-0" 
                type="button" 
                data-bs-toggle="collapse" 
                data-bs-target="#menu"
                aria-controls="menu"
                aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto gap-1 mt-2 mt-lg-0">
                <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('dashboard') }}">
                        <i class="fa-solid fa-sliders"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item {{ request()->is('brands*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('brands.index') }}">
                        <i class="fas fa-tags me-1 small opacity-75"></i> Brands
                    </a>
                </li>
                <li class="nav-item {{ request()->is('products*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('products.index') }}">
                        <i class="fa-solid fa-barcode"></i> Products
                    </a>
                </li>
                <li class="nav-item {{ request()->is('customers*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('customers.index') }}">
                        <i class="fas fa-users me-1 small opacity-75"></i> Customers
                    </a>
                </li>
                <li class="nav-item {{ request()->is('orders*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('orders.index') }}">
                        <i class="fas fa-shopping-cart me-1 small opacity-75"></i> Orders
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Main System Content -->
<div class="container main-content my-5">
    @yield('content')
</div>

<!-- Modern Sticky Footer -->
<footer class="bg-white border-top py-3 mt-auto">
    <div class="container text-center">
        <span class="text-muted small">&copy; {{ date('Y') }} Mobile Shop System. All rights reserved.</span>
    </div>
</footer>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>