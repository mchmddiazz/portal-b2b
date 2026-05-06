<!DOCTYPE html>
<html lang="en">
<head>
    @include('layout.head', [
        'title' => 'Luxury Chocolate | Portal B2B',
        'description' => 'Explore our premium selection of luxury chocolates. Discover exquisite artisanal blends for business buyers and wholesale partners.',
        'og_title' => 'Luxury Chocolate | Portal B2B',
        'og_description' => 'Explore our premium selection of luxury chocolates. Discover exquisite artisanal blends for business buyers and wholesale partners.',
        'og_type' => 'website',
        'twitter_card' => 'summary_large_image',
        'twitter_title' => 'Luxury Chocolate | Portal B2B',
        'twitter_description' => 'Explore our premium selection of luxury chocolates. Discover exquisite artisanal blends for business buyers and wholesale partners.',
    ])
</head>
<body>
    <div class="container">
        <h1>Luxury Chocolate</h1>
        <p>Discover our premium selection of luxury chocolates.</p>

        @if (session('authenticated'))
            <div style="margin-top: 1.5rem;">
                <a href="{{ route('logout') }}" class="btn btn-danger">Logout</a>
            </div>
        @endif
    </div>
</body>
</html>
