<!DOCTYPE html>
<html lang="en">
<head>
    @include('layout.head', [
        'title' => 'Global Coffee | Portal B2B',
        'description' => 'Explore our premium selection of global coffee beans. Discover rich flavors and unique blends from around the world, perfect for your business needs.',
        'og_title' => 'Global Coffee | Portal B2B',
        'og_description' => 'Explore our premium selection of global coffee beans. Discover rich flavors and unique blends from around the world, perfect for your business needs.',
        'og_type' => 'website',
        'twitter_card' => 'summary_large_image',
        'twitter_title' => 'Global Coffee | Portal B2B',
        'twitter_description' => 'Explore our premium selection of global coffee beans. Discover rich flavors and unique blends from around the world, perfect for your business needs.',
    ])
</head>
<body>
    <div class="container">
        <h1>Global Coffee</h1>
        <p>Discover our premium selection of global coffee beans.</p>
    </div>

    @if (session('authenticated'))
        <div class="container">
            <p>Welcome, {{ session('login_type') }}! You are logged in.</p>
            <a href="{{ route('logout') }}" class="btn btn-danger">Logout</a>
        </div>
    @endif
</body>
</html>