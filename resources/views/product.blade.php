<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Enchanting Dreams - Red Rose Flowers Hand Bouquet - Floriwish</title>
    
    <!-- Custom Style Sheet -->
    <link rel="stylesheet" href="{{ asset('css/floriwish.css') }}">
    
    <!-- Custom Interactions Script -->
    <script src="{{ asset('js/floriwish.js') }}" defer></script>
</head>
<body>

    <!-- 1. Header component -->
    @include('components.header')

    <main class="floriwish-container" id="product-detail-page" style="padding-top:24px;">
        
        <!-- Breadcrumbs Navigation -->
        <nav class="breadcrumbs-nav" style="margin-bottom:24px; font-size:13px; color:var(--color-gray-dark);">
            <a href="/" style="color:var(--color-primary); font-weight:500;">Home</a> &gt; 
            <a href="#" style="color:var(--color-primary); font-weight:500;">Red Rose</a> &gt; 
            <span>Enchanting Dreams - Red Rose Flowers Hand Bouquet</span>
        </nav>

        <!-- Product Main Container (Left: Visual Media, Right: Info Block) -->
        <div class="product-core-container" style="display:grid; grid-template-columns: 1.1fr 0.9fr; gap:40px; margin-bottom:50px;">
            
            <!-- Left Column: Thumbnails List & Large Visual SVG Bouquet Image -->
            <div class="product-media-column" style="display:flex; gap:20px;">
                
                <!-- Vertical Thumbnails List -->
                <div class="product-thumbnails" style="display:flex; flex-direction:column; gap:12px;">
                    <div class="thumbnail-item active" style="width:64px; height:64px; border-radius:12px; border:2px solid var(--color-primary); padding:2px; cursor:pointer; background-color:var(--color-primary-light);">
                        <svg viewBox="0 0 64 64" style="width:100%; height:100%; fill:var(--color-primary);"><circle cx="32" cy="32" r="16"/></svg>
                    </div>
                    <div class="thumbnail-item" style="width:64px; height:64px; border-radius:12px; border:1px solid var(--color-gray-border); padding:2px; cursor:pointer;">
                        <svg viewBox="0 0 64 64" style="width:100%; height:100%; fill:var(--color-primary-accent); opacity:0.6;"><circle cx="32" cy="32" r="12"/></svg>
                    </div>
                </div>

                <!-- Main Large Display Image Area -->
                <div class="product-main-display" style="flex:1; height:480px; border-radius:var(--radius-md); background:linear-gradient(135deg, #fff0f3 0%, #ffe5ec 100%); position:relative; overflow:hidden; border:1px solid var(--color-gray-border); display:flex; align-items:center; justify-content:center;">
                    <!-- Visual SVG 8 Roses Bouquet representation -->
                    <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg" style="width:70%; height:70%; filter:drop-shadow(0 8px 16px rgba(161,0,29,0.15));">
                        <ellipse cx="100" cy="110" rx="35" ry="40" fill="var(--color-primary)" opacity="0.9"/>
                        <!-- Ribbons wrapping -->
                        <path d="M70 120c0 0 10 50 30 50s30-50 30-50" fill="none" stroke="var(--color-primary-accent)" stroke-width="8"/>
                        <!-- Hearts / Rose buds clusters -->
                        <circle cx="85" cy="80" r="16" fill="var(--color-primary)"/>
                        <circle cx="115" cy="80" r="16" fill="var(--color-primary)"/>
                        <circle cx="100" cy="100" r="18" fill="var(--color-primary-accent)"/>
                    </svg>

                    <!-- Large Heart Wishlist Button -->
                    <button class="wishlist-btn" style="top:20px; right:20px; width:44px; height:44px;">
                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                        </svg>
                    </button>

                    <!-- Overlay Tag bottom right -->
                    <div class="media-tag" style="position:absolute; bottom:20px; right:20px; background:rgba(0,0,0,0.5); color:#ffffff; padding:6px 12px; border-radius:50px; font-size:12px; font-weight:600; display:flex; align-items:center; gap:6px;">
                        <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M21.41 11.58l-9-9C12.05 2.22 11.55 2 11 2H4c-1.1 0-2 .9-2 2v7c0 .55.22 1.05.59 1.42l9 9c.36.36.86.58 1.41.58.55 0 1.05-.22 1.41-.59l7-7c.37-.36.59-.86.59-1.41 0-.55-.23-1.06-.59-1.42zM5.5 8.25c-.97 0-1.75-.78-1.75-1.75s.78-1.75 1.75-1.75 1.75.78 1.75 1.75-.78 1.75-1.75 1.75z"/></svg>
                        <span>8 Red Roses</span>
                    </div>
                </div>

            </div>

            <!-- Right Column: Product Info & Order Panel -->
            <div class="product-info-column" style="display:flex; flex-direction:column; gap:20px;">
                
                <!-- Title & Share Row -->
                <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:16px;">
                    <div>
                        <h1 style="font-size:28px; font-family:var(--font-serif); font-weight:700; color:var(--color-dark); line-height:1.2; margin-bottom:8px;">Enchanting Dreams - Red Rose Flowers Hand Bouquet</h1>
                        <div class="price-row" style="margin-bottom:12px;">
                            <span class="current-price" style="font-size:26px;">₹ 649</span>
                            <span style="text-decoration:line-through; color:var(--color-gray-medium); font-size:16px; font-weight:500;">₹ 799</span>
                            <span class="discount-tag" style="background-color:#ffe5ec; padding:4px 8px; border-radius:4px; font-size:13px;">19% OFF</span>
                        </div>
                    </div>
                    
                    <!-- Share Button -->
                    <button class="sell-with-us" style="display:flex; align-items:center; gap:6px; padding:6px 14px; border-radius:50px; font-size:12px; font-weight:600;" id="btn-share-product">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.684 10.742l5.064-2.532m0 0A3 3 0 1015 7.5a3 3 0 00-1.252 2.442M8.684 10.742a3 3 0 11-1.252 2.442 3 3 0 011.252-2.442m0 0l5.064 2.532m0 0A3 3 0 1115 16.5a3 3 0 01-1.252-2.442"></path></svg>
                        <span>Share</span>
                    </button>
                </div>

                <!-- Rating & Same Day Delivery Row -->
                <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
                    <div style="background-color:#ffe5ec; color:var(--color-primary); padding:6px 12px; border-radius:50px; font-size:12px; font-weight:700; display:flex; align-items:center; gap:4px;">
                        <svg class="rating-star-icon" viewBox="0 0 24 24" style="width:14px; height:14px; fill:var(--color-primary);"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                        <span>4.2</span>
                        <span style="font-weight:400; color:var(--color-gray-dark); margin-left:2px;">(431 reviews)</span>
                    </div>

                    <div style="background-color:#fff0f3; color:var(--color-primary); padding:6px 12px; border-radius:50px; font-size:12px; font-weight:700;">
                        ⚡ Same Day Delivery
                    </div>

                    <button style="color:var(--color-primary); font-weight:600; font-size:12px; cursor:pointer;">More like this →</button>
                </div>

                <!-- What's Included Card -->
                <div class="review-card" style="min-height:auto; padding:18px; border-color:var(--color-primary-accent); background-color:var(--color-primary-light); border-radius:12px;">
                    <div style="display:flex; justify-content:space-between; margin-bottom:12px; font-size:12px; font-weight:700; color:var(--color-dark); text-transform:uppercase;">
                        <span>What's Included</span>
                        <span style="color:var(--color-primary);">4 Items</span>
                    </div>
                    <ul style="list-style:none; display:grid; grid-template-columns: 1fr 1fr; gap:10px; font-size:12px; font-weight:600; color:var(--color-gray-dark);">
                        <li style="display:flex; align-items:center; gap:6px;"><span style="color:var(--color-success);">✓</span> 8 Red Roses</li>
                        <li style="display:flex; align-items:center; gap:6px;"><span style="color:var(--color-success);">✓</span> Seasonal Fillers</li>
                        <li style="display:flex; align-items:center; gap:6px;"><span style="color:var(--color-success);">✓</span> Premium Red Wrapped</li>
                        <li style="display:flex; align-items:center; gap:6px;"><span style="color:var(--color-success);">✓</span> Beautiful Red Ribbon</li>
                    </ul>
                </div>

                <!-- Deliver To Mumbai available -->
                <div style="display:flex; align-items:center; gap:12px; padding:12px 18px; border:1px solid var(--color-gray-border); border-radius:12px; background-color:#fafafa; font-size:13px;">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="var(--color-primary)"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                    <div style="flex:1;">
                        <span>Deliver to: <strong style="color:var(--color-dark);">Mumbai</strong></span>
                        <span style="color:var(--color-success); font-weight:600; display:block; font-size:11px;">✓ Available in your city</span>
                    </div>
                    <span style="color:var(--color-gray-medium); font-weight:700;">&gt;</span>
                </div>

                <!-- Customized Decor WhatsApp experts -->
                <a href="https://wa.me/918708388018" target="_blank" style="background: linear-gradient(135deg, #25d366 0%, #128c7e 100%); color:#ffffff; padding:14px 20px; border-radius:12px; display:flex; align-items:center; justify-content:space-between; font-weight:700; font-size:13px; box-shadow:var(--shadow-sm);">
                    <div style="display:flex; align-items:center; gap:10px;">
                        <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M12.012 2C6.5 2 2.012 6.5 2.012 12c0 1.76.46 3.42 1.26 4.88L2 22l5.28-1.39A9.9 9.9 0 0012.012 22c5.51 0 10-4.5 10-10s-4.49-10-10-10zm0 18.25c-1.61 0-3.13-.42-4.46-1.16l-.32-.19-3.13.82.84-3.05-.21-.33a8.21 8.21 0 01-1.26-4.39c0-4.55 3.7-8.25 8.25-8.25s8.25 3.7 8.25 8.25-3.7 8.25-8.25 8.25zm4.53-6.19c-.25-.13-1.47-.72-1.7-.8-.22-.08-.38-.12-.54.12-.16.24-.62.8-.76.96-.14.16-.28.18-.53.06a6.72 6.72 0 01-1.97-1.22 7.42 7.42 0 01-1.36-1.69c-.16-.27-.02-.41.12-.55.12-.13.25-.3.38-.45.13-.15.17-.25.25-.42.08-.17.04-.32-.02-.45s-.54-1.31-.74-1.79c-.2-.48-.4-.41-.54-.42h-.46c-.16 0-.42.06-.64.3-.22.24-.85.83-.85 2.03s.87 2.35.99 2.51c.12.16 1.71 2.61 4.14 3.66.58.25 1.03.4 1.38.51.58.18 1.11.16 1.53.09.47-.07 1.47-.6 1.67-1.18.2-.58.2-1.08.14-1.18-.06-.1-.22-.16-.47-.29z"/></svg>
                        <span>Looking for Customized Decor? Talk with our Experts</span>
                    </div>
                    <span>→</span>
                </a>

                <!-- Timer pink bar -->
                <div style="background-color:#fff0f3; border:1px solid #ffccd5; border-radius:12px; padding:10px 18px; text-align:center; font-size:12px; font-weight:700; color:var(--color-primary); display:flex; align-items:center; justify-content:center; gap:6px;">
                    <span>🚚 Get Delivered Today Order within</span>
                    <strong style="color:var(--color-primary); background:#ffffff; padding:2px 6px; border-radius:4px; border:1px solid #ffccd5;">02h 28m 33s</strong>
                </div>

                <!-- CTAs Add to Cart & Buy Now -->
                <div style="border:1px solid var(--color-gray-border); border-radius:16px; padding:20px; display:flex; flex-direction:column; gap:16px; background-color:#ffffff;">
                    <div style="display:flex; justify-content:space-between; align-items:baseline;">
                        <span style="font-size:18px; font-weight:700; color:var(--color-dark);">₹ 649 <span style="font-size:11px; font-weight:500; color:var(--color-gray-medium);">incl. taxes</span></span>
                        <button style="color:var(--color-primary); font-weight:700; font-size:12px; cursor:pointer;">1 Offers Available &gt;</button>
                    </div>

                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:14px;">
                        <button class="quick-add-btn" style="margin-top:0; padding:14px; font-size:14px; border-style:solid; border-width:2px;" id="btn-detail-add-cart">Add to Cart</button>
                        <button class="hero-btn" style="padding:14px; text-align:center; font-size:14px; border-radius:var(--radius-sm); border:none;" id="btn-detail-buy-now">Buy Now</button>
                    </div>
                </div>

                <!-- Secure assurances rows -->
                <div style="display:grid; grid-template-columns: repeat(3, 1fr); gap:10px; font-size:10px; font-weight:600; color:var(--color-gray-medium); text-align:center;">
                    <div style="border:1px solid var(--color-gray-border); padding:10px; border-radius:8px; display:flex; flex-direction:column; align-items:center; gap:4px;">
                        <span style="font-size:11px; color:var(--color-success); font-weight:700;">✓ Secure Pay</span>
                        <span>100% Protected</span>
                    </div>
                    <div style="border:1px solid var(--color-gray-border); padding:10px; border-radius:8px; display:flex; flex-direction:column; align-items:center; gap:4px;">
                        <span style="font-size:11px; color:var(--color-info); font-weight:700;">⚡ Fast Delivery</span>
                        <span>Same day available</span>
                    </div>
                    <div style="border:1px solid var(--color-gray-border); padding:10px; border-radius:8px; display:flex; flex-direction:column; align-items:center; gap:4px;">
                        <span style="font-size:11px; color:var(--color-primary); font-weight:700;">★ 1M+ Happy</span>
                        <span>Verified Reviews</span>
                    </div>
                </div>

                <!-- Collapsibles Block: About This Product -->
                <div style="margin-top:10px;">
                    <h4 style="font-family:var(--font-serif); font-size:16px; font-weight:700; color:var(--color-dark); margin-bottom:12px;">About This Product</h4>
                    
                    <!-- Collapsible 1: Delivery Detail -->
                    <div class="collapsible-card" style="border:1px solid var(--color-gray-border); border-radius:8px; margin-bottom:8px; overflow:hidden;">
                        <div class="collapsible-header active" style="padding:14px 18px; display:flex; justify-content:space-between; font-weight:700; font-size:13px; color:var(--color-dark); background-color:#fafafa; cursor:pointer; border-bottom:1px solid var(--color-gray-border);">
                            <span>Delivery Detail</span>
                            <span>▲</span>
                        </div>
                        <div class="collapsible-content" style="padding:18px; font-size:12px; color:var(--color-gray-dark); line-height:1.7;">
                            <ul style="list-style:disc; padding-left:14px; display:flex; flex-direction:column; gap:8px;">
                                <li>Delivery Information & Important Notes - Floriwish</li>
                                <li>The images displayed on our website are for reference purposes only. The actual product may slightly vary in shape, design, or appearance based on local availability.</li>
                                <li>To ensure maximum freshness and longevity, flowers may be delivered in the form of buds, semi-bloomed, or fully bloomed blossoms.</li>
                                <li>The estimated delivery time depends on the product's availability and delivery location. While we always strive for on-time delivery, delays may occur due to unforeseen weather or traffic conditions.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Collapsible 2: Care Info -->
                    <div class="collapsible-card" style="border:1px solid var(--color-gray-border); border-radius:8px; margin-bottom:8px; overflow:hidden;">
                        <div class="collapsible-header" style="padding:14px 18px; display:flex; justify-content:space-between; font-weight:700; font-size:13px; color:var(--color-dark); background-color:#fafafa; cursor:pointer;">
                            <span>Care Info</span>
                            <span>▼</span>
                        </div>
                    </div>

                    <!-- Collapsible 3: Cancellation Policy -->
                    <div class="collapsible-card" style="border:1px solid var(--color-gray-border); border-radius:8px; margin-bottom:8px; overflow:hidden;">
                        <div class="collapsible-header" style="padding:14px 18px; display:flex; justify-content:space-between; font-weight:700; font-size:13px; color:var(--color-dark); background-color:#fafafa; cursor:pointer;">
                            <span>Cancellation Policy</span>
                            <span>▼</span>
                        </div>
                    </div>

                    <!-- Collapsible 4: Frequently Asked Questions -->
                    <div class="collapsible-card" style="border:1px solid var(--color-gray-border); border-radius:8px; overflow:hidden;">
                        <div class="collapsible-header" style="padding:14px 18px; display:flex; justify-content:space-between; font-weight:700; font-size:13px; color:var(--color-dark); background-color:#fafafa; cursor:pointer;">
                            <span>Frequently Asked Questions</span>
                            <span>▼</span>
                        </div>
                    </div>

                </div>

            </div>

        </div>

        <!-- 2. All Reviews List Showcase (Carousel) -->
        <section class="reviews-section" style="border-top:1px solid var(--color-gray-border); padding-top:40px;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:30px;">
                <div style="display:flex; align-items:center; gap:12px;">
                    <h2 style="font-family:var(--font-serif); font-size:24px; font-weight:700; color:var(--color-dark);">All Reviews</h2>
                    <span style="background-color:#eafaf1; color:var(--color-success); font-size:11px; font-weight:700; padding:4px 8px; border-radius:4px;">Reviewed by 333 people</span>
                </div>
                <button class="newsletter-btn" style="padding:8px 16px; border-radius:50px; font-size:13px; display:flex; align-items:center; gap:6px;">+ Add a review</button>
            </div>

            <div class="reviews-slider-outer">
                <button class="reviews-slider-arrow arrow-left" id="btn-review-prev" style="left:0;">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M15 19l-7-7 7-7" stroke="currentColor" stroke-width="2.5" fill="none"/></svg>
                </button>

                <div class="reviews-slider-inner" id="reviews-cards-container">
                    <div class="review-card">
                        <div class="review-card-header">
                            <strong class="reviewer-name">Sayani Yashvant</strong>
                            <div class="review-meta"><span class="review-stars-score">4.0</span><div class="review-stars"><svg class="rating-star-icon" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg><svg class="rating-star-icon" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg><svg class="rating-star-icon" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg><svg class="rating-star-icon" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg></div></div>
                        </div>
                        <p class="review-body">I ordered a flower bouquet for my mom, and it was even more beautiful than the picture. The fragrance and freshness made her so happy! 🌸<span class="read-more-text">Read more</span></p>
                        <div class="review-footer"><svg class="location-pin" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/></svg><span>Mumbai</span></div>
                    </div>
                    <div class="review-card">
                        <div class="review-card-header">
                            <strong class="reviewer-name">Bhavana Kira</strong>
                            <div class="review-meta"><span class="review-stars-score">4.5</span><div class="review-stars"><svg class="rating-star-icon" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg><svg class="rating-star-icon" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg><svg class="rating-star-icon" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg><svg class="rating-star-icon" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg></div></div>
                        </div>
                        <p class="review-body">The cake arrived exactly on time and tasted heavenly. So soft and creamy - everyone loved it!<span class="read-more-text">Read more</span></p>
                        <div class="review-footer"><svg class="location-pin" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/></svg><span>Dehradun</span></div>
                    </div>
                    <div class="review-card">
                        <div class="review-card-header">
                            <strong class="reviewer-name">Bharati Reddu</strong>
                            <div class="review-meta"><span class="review-stars-score">5.0</span><div class="review-stars"><svg class="rating-star-icon" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg><svg class="rating-star-icon" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg><svg class="rating-star-icon" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg><svg class="rating-star-icon" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg><svg class="rating-star-icon" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg></div></div>
                        </div>
                        <p class="review-body">I booked a birthday decoration, and honestly, it looked stunning. They made my living room feel like a party hall!<span class="read-more-text">Read more</span></p>
                        <div class="review-footer"><svg class="location-pin" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/></svg><span>Indore</span></div>
                    </div>
                    <div class="review-card">
                        <div class="review-card-header">
                            <strong class="reviewer-name">Vipin Kumar</strong>
                            <div class="review-meta"><span class="review-stars-score">5.0</span><div class="review-stars"><svg class="rating-star-icon" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg><svg class="rating-star-icon" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg><svg class="rating-star-icon" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg><svg class="rating-star-icon" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg><svg class="rating-star-icon" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg></div></div>
                        </div>
                        <p class="review-body">Our varmala was fresh... amazing. It truly made our special day special and beautiful!<span class="read-more-text">Read more</span></p>
                        <div class="review-footer"><svg class="location-pin" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/></svg><span>Chennai</span></div>
                    </div>
                </div>

                <button class="reviews-slider-arrow arrow-right" id="btn-review-next" style="right:0;">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M9 5l7 7-7 7" stroke="currentColor" stroke-width="2.5" fill="none"/></svg>
                </button>
            </div>
        </section>

        <!-- 3. Handpicked For You Slider List -->
        <section class="products-showcase" id="handpicked-showcase" style="border-top:1px solid var(--color-gray-border); padding-top:40px; margin-top:30px;">
            <div style="margin-bottom:24px;">
                <h3 style="font-family:var(--font-serif); font-size:22px; font-weight:700; color:var(--color-dark);">Handpicked For You</h3>
            </div>
            
            <div class="products-slider-row">
                <div class="product-card">
                    <div class="product-image-area">
                        <div class="product-card-placeholder">
                            <svg class="product-placeholder-icon" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="32" cy="24" r="12" fill="var(--color-primary)"/>
                                <path d="M18 24l14 24 14-24" fill="var(--color-primary-accent)" opacity="0.6"/>
                            </svg>
                        </div>
                        <div class="product-tag-static">⚡ TODAY DELIVERY</div>
                    </div>
                    <div class="product-details">
                        <div class="product-rating">
                            <svg class="rating-star-icon" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                            <span>4.9 <span class="review-count">(299 reviews)</span></span>
                        </div>
                        <h4 class="product-title">Red Roses Temptation Flowers...</h4>
                        <div class="price-row">
                            <span class="current-price">₹ 1499</span>
                            <span class="discount-tag">12% off</span>
                        </div>
                        <button class="quick-add-btn">Add to Cart</button>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image-area">
                        <div class="product-card-placeholder">
                            <svg class="product-placeholder-icon" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="32" cy="24" r="10" fill="var(--color-primary)"/>
                            </svg>
                        </div>
                        <div class="product-tag-static">⚡ TODAY DELIVERY</div>
                    </div>
                    <div class="product-details">
                        <div class="product-rating">
                            <svg class="rating-star-icon" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                            <span>4.2 <span class="review-count">(545 reviews)</span></span>
                        </div>
                        <h4 class="product-title">Adorable Red Roses Flowers...</h4>
                        <div class="price-row">
                            <span class="current-price">₹ 799</span>
                            <span class="discount-tag">28% off</span>
                        </div>
                        <button class="quick-add-btn">Add to Cart</button>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image-area">
                        <div class="product-card-placeholder">
                            <svg class="product-placeholder-icon" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
                                <rect x="20" y="20" width="24" height="24" rx="4" fill="var(--color-primary-accent)"/>
                            </svg>
                        </div>
                        <div class="product-tag-static">⚡ TODAY DELIVERY</div>
                    </div>
                    <div class="product-details">
                        <div class="product-rating">
                            <svg class="rating-star-icon" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                            <span>4.7 <span class="review-count">(297 reviews)</span></span>
                        </div>
                        <h4 class="product-title">Double-layered Red Rose Flower...</h4>
                        <div class="price-row">
                            <span class="current-price">₹ 799</span>
                            <span class="discount-tag">12% off</span>
                        </div>
                        <button class="quick-add-btn">Add to Cart</button>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image-area">
                        <div class="product-card-placeholder">
                            <svg class="product-placeholder-icon" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="32" cy="32" r="16" fill="var(--color-primary)"/>
                            </svg>
                        </div>
                        <div class="product-tag-static">⚡ TODAY DELIVERY</div>
                    </div>
                    <div class="product-details">
                        <div class="product-rating">
                            <svg class="rating-star-icon" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                            <span>4.5 <span class="review-count">(437 reviews)</span></span>
                        </div>
                        <h4 class="product-title">Delicate Ravishing Red Roses...</h4>
                        <div class="price-row">
                            <span class="current-price">₹ 899</span>
                            <span class="discount-tag">11% off</span>
                        </div>
                        <button class="quick-add-btn">Add to Cart</button>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. More In This Category Grid List -->
        <section class="products-showcase" id="more-in-category-showcase" style="border-top:1px solid var(--color-gray-border); padding-top:40px; margin-top:30px; margin-bottom:50px;">
            <div style="margin-bottom:24px;">
                <h3 style="font-family:var(--font-serif); font-size:22px; font-weight:700; color:var(--color-dark);">More In This Category</h3>
            </div>

            <div class="products-slider-row">
                <div class="product-card">
                    <div class="product-image-area">
                        <div class="product-card-placeholder">
                            <svg class="product-placeholder-icon" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="32" cy="32" r="16" fill="var(--color-primary-accent)"/>
                            </svg>
                        </div>
                        <div class="product-tag-static">⚡ TODAY DELIVERY</div>
                    </div>
                    <div class="product-details">
                        <div class="product-rating">
                            <svg class="rating-star-icon" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                            <span>4.9 <span class="review-count">(299 reviews)</span></span>
                        </div>
                        <h4 class="product-title">Red Rose Paradise Flowers...</h4>
                        <div class="price-row">
                            <span class="current-price">₹ 1399</span>
                            <span class="discount-tag">9% off</span>
                        </div>
                        <button class="quick-add-btn">Add to Cart</button>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image-area">
                        <div class="product-card-placeholder">
                            <svg class="product-placeholder-icon" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="32" cy="32" r="12" fill="var(--color-primary)"/>
                            </svg>
                        </div>
                        <div class="product-tag-static">⚡ TODAY DELIVERY</div>
                    </div>
                    <div class="product-details">
                        <div class="product-rating">
                            <svg class="rating-star-icon" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                            <span>4.9 <span class="review-count">(265 reviews)</span></span>
                        </div>
                        <h4 class="product-title">Mesmerizing Red Roses Flowers...</h4>
                        <div class="price-row">
                            <span class="current-price">₹ 1589</span>
                            <span class="discount-tag">28% off</span>
                        </div>
                        <button class="quick-add-btn">Add to Cart</button>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image-area">
                        <div class="product-card-placeholder">
                            <svg class="product-placeholder-icon" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="32" cy="32" r="16" fill="var(--color-primary-accent)"/>
                            </svg>
                        </div>
                        <div class="product-tag-static">⚡ TODAY DELIVERY</div>
                    </div>
                    <div class="product-details">
                        <div class="product-rating">
                            <svg class="rating-star-icon" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                            <span>4.4 <span class="review-count">(234 reviews)</span></span>
                        </div>
                        <h4 class="product-title">8 Red Roses Bouquet Flowers</h4>
                        <div class="price-row">
                            <span class="current-price">₹ 779</span>
                            <span class="discount-tag">23% off</span>
                        </div>
                        <button class="quick-add-btn">Add to Cart</button>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image-area">
                        <div class="product-card-placeholder">
                            <svg class="product-placeholder-icon" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="32" cy="32" r="16" fill="var(--color-primary)"/>
                            </svg>
                        </div>
                        <div class="product-tag-static">⚡ TODAY DELIVERY</div>
                    </div>
                    <div class="product-details">
                        <div class="product-rating">
                            <svg class="rating-star-icon" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                            <span>4.6 <span class="review-count">(323 reviews)</span></span>
                        </div>
                        <h4 class="product-title">Red Roses Love Flowers Bouquet</h4>
                        <div class="price-row">
                            <span class="current-price">₹ 1589</span>
                            <span class="discount-tag">16% off</span>
                        </div>
                        <button class="quick-add-btn">Add to Cart</button>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- 5. Footer component -->
    @include('components.footer')

    <!-- Simple Script to handle Product-specific collapsibles -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const headers = document.querySelectorAll('.collapsible-header');
            headers.forEach(header => {
                header.addEventListener('click', () => {
                    const card = header.closest('.collapsible-card');
                    const content = card.querySelector('.collapsible-content');
                    const indicator = header.querySelector('span:last-child');
                    
                    // Toggle active state
                    header.classList.toggle('active');
                    
                    if (header.classList.contains('active')) {
                        indicator.textContent = '▲';
                        if (content) {
                            content.style.display = 'block';
                            card.style.borderBottom = '1px solid var(--color-gray-border)';
                        }
                    } else {
                        indicator.textContent = '▼';
                        if (content) {
                            content.style.display = 'none';
                            card.style.borderBottom = 'none';
                        }
                    }
                });
            });
        });
    </script>

</body>
</html>
