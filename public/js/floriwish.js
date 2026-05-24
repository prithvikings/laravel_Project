document.addEventListener('DOMContentLoaded', () => {
    // 1. Deliver-to City Selector Modal Logic
    const locationPicker = document.querySelector('.location-picker');
    const cityModalOverlay = document.querySelector('.city-modal-overlay');
    const cityModalClose = document.querySelector('.city-modal-close');
    const cityButtons = document.querySelectorAll('.city-btn');
    const currentCityText = document.getElementById('current-city');

    if (locationPicker && cityModalOverlay) {
        locationPicker.addEventListener('click', () => {
            cityModalOverlay.classList.add('active');
            document.body.style.overflow = 'hidden'; // Lock background scroll
        });

        const closeModal = () => {
            cityModalOverlay.classList.remove('active');
            document.body.style.overflow = ''; // Unlock background scroll
        };

        if (cityModalClose) {
            cityModalClose.addEventListener('click', closeModal);
        }

        cityModalOverlay.addEventListener('click', (e) => {
            if (e.target === cityModalOverlay) {
                closeModal();
            }
        });

        // Press ESC to close modal
        window.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && cityModalOverlay.classList.contains('active')) {
                closeModal();
            }
        });

        cityButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                cityButtons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                
                const selectedCity = btn.getAttribute('data-city');
                if (currentCityText) {
                    currentCityText.textContent = selectedCity;
                }
                
                // Close modal after selection with a slight delay
                setTimeout(closeModal, 300);
            });
        });
    }

    // 2. Add to Cart Micro-interaction
    const cartBadge = document.querySelector('.cart-badge');
    const addButtons = document.querySelectorAll('.quick-add-btn');

    if (cartBadge && addButtons.length > 0) {
        let cartCount = parseInt(cartBadge.textContent, 10) || 0;

        addButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                cartCount++;
                cartBadge.textContent = cartCount;
                
                // Add click reaction animation to button
                const originalText = btn.textContent;
                btn.textContent = '✓ Added';
                btn.style.backgroundColor = '#2b9348';
                btn.style.borderColor = '#2b9348';
                btn.style.color = '#ffffff';

                // Add scale bump animation to the cart widget itself
                const cartWidget = document.querySelector('.cart-widget');
                if (cartWidget) {
                    cartWidget.style.transform = 'scale(1.2)';
                    setTimeout(() => {
                        cartWidget.style.transform = '';
                    }, 300);
                }

                setTimeout(() => {
                    btn.textContent = originalText;
                    btn.style.backgroundColor = '';
                    btn.style.borderColor = '';
                    btn.style.color = '';
                }, 1200);
            });
        });
    }

    // 3. Wishlist Heart Toggle Action
    const wishlistButtons = document.querySelectorAll('.wishlist-btn');

    wishlistButtons.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            btn.classList.toggle('active');
            
            // Subtle pop animation
            btn.style.transform = 'scale(1.3)';
            setTimeout(() => {
                btn.style.transform = '';
            }, 200);
            
            const isWishlisted = btn.classList.contains('active');
            const heartSvg = btn.querySelector('svg');
            if (heartSvg) {
                if (isWishlisted) {
                    heartSvg.setAttribute('fill', 'var(--color-primary)');
                    heartSvg.setAttribute('stroke', 'var(--color-primary)');
                } else {
                    heartSvg.setAttribute('fill', 'none');
                    heartSvg.setAttribute('stroke', 'currentColor');
                }
            }
        });
    });

    // 4. Search Bar Hints on Focus
    const searchInput = document.querySelector('.search-input');
    const searchWrapper = document.querySelector('.search-wrapper');

    if (searchInput && searchWrapper) {
        // Create suggestion dropdown HTML dynamically
        const suggestions = document.createElement('div');
        suggestions.className = 'search-suggestions-panel';
        suggestions.style.cssText = `
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background-color: #ffffff;
            border: 1px solid var(--color-gray-border);
            border-radius: 12px;
            margin-top: 8px;
            box-shadow: var(--shadow-md);
            padding: 16px;
            z-index: 10;
            display: none;
            animation: fadeIn 0.2s ease-out;
        `;
        
        suggestions.innerHTML = `
            <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--color-gray-medium); margin-bottom: 10px; letter-spacing: 0.5px;">Trending Searches</div>
            <ul style="list-style: none; display: flex; flex-direction: column; gap: 8px;">
                <li class="suggest-item" style="font-size: 13px; font-weight: 500; cursor: pointer; padding: 4px 0; display: flex; align-items: center; gap: 8px; color: var(--color-dark);">
                    <svg width="12" height="12" fill="none" stroke="var(--color-primary)" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    <span>Red Rose Flower Bouquets</span>
                </li>
                <li class="suggest-item" style="font-size: 13px; font-weight: 500; cursor: pointer; padding: 4px 0; display: flex; align-items: center; gap: 8px; color: var(--color-dark);">
                    <svg width="12" height="12" fill="none" stroke="var(--color-primary)" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    <span>Eggless Red Velvet Cake</span>
                </li>
                <li class="suggest-item" style="font-size: 13px; font-weight: 500; cursor: pointer; padding: 4px 0; display: flex; align-items: center; gap: 8px; color: var(--color-dark);">
                    <svg width="12" height="12" fill="none" stroke="var(--color-primary)" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    <span>Anniversary Balloon Decor</span>
                </li>
                <li class="suggest-item" style="font-size: 13px; font-weight: 500; cursor: pointer; padding: 4px 0; display: flex; align-items: center; gap: 8px; color: var(--color-dark);">
                    <svg width="12" height="12" fill="none" stroke="var(--color-primary)" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    <span>Bento Cakes Special</span>
                </li>
            </ul>
        `;
        
        searchWrapper.appendChild(suggestions);

        searchInput.addEventListener('focus', () => {
            suggestions.style.display = 'block';
        });

        // Hide suggestions when clicking outside
        document.addEventListener('click', (e) => {
            if (!searchWrapper.contains(e.target)) {
                suggestions.style.display = 'none';
            }
        });

        // Click suggestions to fill search input
        const suggestItems = suggestions.querySelectorAll('.suggest-item');
        suggestItems.forEach(item => {
            item.addEventListener('click', () => {
                const queryText = item.querySelector('span').textContent;
                searchInput.value = queryText;
                suggestions.style.display = 'none';
            });
        });
    }

    // 5. Testimonial Reviews Slider Sliding Animation
    const btnReviewPrev = document.getElementById('btn-review-prev');
    const btnReviewNext = document.getElementById('btn-review-next');
    const reviewsCardsContainer = document.getElementById('reviews-cards-container');

    if (btnReviewPrev && btnReviewNext && reviewsCardsContainer) {
        btnReviewNext.addEventListener('click', () => {
            // Scroll right by 300px
            reviewsCardsContainer.scrollBy({
                left: 320,
                behavior: 'smooth'
            });
        });

        btnReviewPrev.addEventListener('click', () => {
            // Scroll left by 300px
            reviewsCardsContainer.scrollBy({
                left: -320,
                behavior: 'smooth'
            });
        });
    }

    // 6. Global Product Card Click Redirect to Product Detail Page
    const productCards = document.querySelectorAll('.product-card');
    productCards.forEach(card => {
        card.addEventListener('click', (e) => {
            // If user clicks quick-add or wishlist, do not redirect
            if (e.target.closest('.quick-add-btn') || e.target.closest('.wishlist-btn')) {
                return;
            }
            window.location.href = '/product';
        });
        card.style.cursor = 'pointer';
    });
});

