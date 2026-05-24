<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Floriwish - Premium Flowers, Cakes & Balloon Decor Services</title>
    
    <!-- Meta tags for premium SEO optimization -->
    <meta name="description" content="Discover stunning flowers, delicious 100% eggless cakes, combinations, and professional balloon decorations at Floriwish. Same day delivery available.">
    <meta name="keywords" content="flowers, cakes, eggless cakes, balloon decor, Mumbai, gifting, floriwish">
    <meta name="author" content="Floriwish">
    
    <!-- Custom Style Sheet -->
    <link rel="stylesheet" href="{{ asset('css/floriwish.css') }}">
    
    <!-- Custom Interactions Script -->
    <script src="{{ asset('js/floriwish.js') }}" defer></script>
</head>
<body>

    <!-- 1. Header & Navigation (Announcement, search, profiles, city selector) -->
    @include('components.header')

    <!-- Main Container Flow -->
    <main class="floriwish-container" id="main-content-flow">
        
        <!-- 2. Main Hero Showcase Banner -->
        @include('components.hero')
        
        <!-- 3. Heart Gifting Category Icons -->
        @include('components.categories')
        
        <!-- 4. Fresh Flower Bouquets Product Grid -->
        @include('components.flowers')
        
        <!-- 5. 100% Eggless Cakes Section Banner Grid -->
        @include('components.cakes-banners')
        
        <!-- 6. Cakes Product Grid Showcase -->
        @include('components.cakes')
        
        <!-- 7. Balloons Categories Round Badges -->
        @include('components.balloons-categories')
        
        <!-- 8. Balloon Decoration Products Grid [NEW] -->
        @include('components.balloons')
        
        <!-- 9. Wedding Decoration Categories Round Badges [NEW] -->
        @include('components.wedding-categories')
        
        <!-- 10. Wedding Decoration Products Grid [NEW] -->
        @include('components.wedding')
        
        <!-- 11. Express 30-Min Delivery Landmark City Row [NEW] -->
        @include('components.express-cities')
        
        <!-- 12. Testimonials & Customer Reviews Slider [NEW] -->
        @include('components.reviews')
        
        <!-- 13. Rich Gifting SEO Descriptions [NEW] -->
        @include('components.seo-content')
        
    </main>

    <!-- 14. Footer Areas & Floating Quick Contact Buttons -->
    @include('components.footer')

</body>
</html>
