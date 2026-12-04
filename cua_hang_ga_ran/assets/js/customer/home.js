document.addEventListener('DOMContentLoaded', function () {
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.hero-dot');
    const prevBtn = document.querySelector('.hero-prev');
    const nextBtn = document.querySelector('.hero-next');

    if (slides.length) {
        let currentIndex = 0;
        let autoSlide = null;

        function showSlide(index) {
            slides.forEach((slide, i) => {
                slide.classList.toggle('active', i === index);
            });

            dots.forEach((dot, i) => {
                dot.classList.toggle('active', i === index);
            });

            currentIndex = index;
        }

        function nextSlide() {
            const nextIndex = (currentIndex + 1) % slides.length;
            showSlide(nextIndex);
        }

        function prevSlide() {
            const prevIndex = (currentIndex - 1 + slides.length) % slides.length;
            showSlide(prevIndex);
        }

        function startAutoSlide() {
            clearInterval(autoSlide);
            autoSlide = setInterval(nextSlide, 4000);
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                nextSlide();
                startAutoSlide();
            });
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                prevSlide();
                startAutoSlide();
            });
        }

        dots.forEach((dot) => {
            dot.addEventListener('click', function () {
                const index = Number(this.dataset.slide);
                showSlide(index);
                startAutoSlide();
            });
        });

        showSlide(0);
        startAutoSlide();
    }
});

document.addEventListener('DOMContentLoaded', function () {
    const promoSlider = document.querySelector('[data-promo-slider]');
    if (!promoSlider) return;

    const track = promoSlider.querySelector('.promo-track');
    const cards = promoSlider.querySelectorAll('.promo-card');
    const prevBtn = promoSlider.querySelector('.promo-prev');
    const nextBtn = promoSlider.querySelector('.promo-next');

    if (!track || !cards.length) return;

    let currentIndex = 0;
    let autoRun = null;

    function getVisibleCount() {
        if (window.innerWidth <= 640) return 1;
        if (window.innerWidth <= 900) return 2;
        return 4;
    }

    function getMaxIndex() {
        return Math.max(0, cards.length - getVisibleCount());
    }

    function updateSlider() {
        const cardWidth = cards[0].offsetWidth;
        const gap = 28;
        const translateX = currentIndex * (cardWidth + gap);
        track.style.transform = `translateX(-${translateX}px)`;
    }

    function nextSlide() {
        const maxIndex = getMaxIndex();
        currentIndex = currentIndex >= maxIndex ? 0 : currentIndex + 1;
        updateSlider();
    }

    function prevSlide() {
        const maxIndex = getMaxIndex();
        currentIndex = currentIndex <= 0 ? maxIndex : currentIndex - 1;
        updateSlider();
    }

    function startAuto() {
        clearInterval(autoRun);
        autoRun = setInterval(nextSlide, 3000);
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', function () {
            nextSlide();
            startAuto();
        });
    }

    if (prevBtn) {
        prevBtn.addEventListener('click', function () {
            prevSlide();
            startAuto();
        });
    }

    window.addEventListener('resize', function () {
        const maxIndex = getMaxIndex();
        if (currentIndex > maxIndex) currentIndex = maxIndex;
        updateSlider();
    });

    updateSlider();
    startAuto();
});

document.addEventListener('DOMContentLoaded', function () {
    const page = document.body.dataset.page || '';

    if (page === 'menu') {
        const cartFab = document.getElementById('menuCartFab');
        const cartCount = document.getElementById('menuCartCount');
        const addButtons = document.querySelectorAll('[data-add-to-cart]');

        function setCartCount(count) {
            if (!cartCount) return;
            cartCount.textContent = String(count);
            if (cartFab) {
                cartFab.classList.remove('is-bump');
                void cartFab.offsetWidth;
                cartFab.classList.add('is-bump');
            }
        }

        function createFlyImage(src, startRect, endRect) {
            const flyer = document.createElement('div');
            flyer.className = 'cart-fly-clone';
            flyer.style.left = `${startRect.left}px`;
            flyer.style.top = `${startRect.top}px`;
            flyer.style.width = `${startRect.width}px`;
            flyer.style.height = `${startRect.height}px`;

            const img = document.createElement('img');
            img.src = src;
            img.alt = '';
            flyer.appendChild(img);
            document.body.appendChild(flyer);

            requestAnimationFrame(() => {
                flyer.style.left = `${endRect.left + (endRect.width / 2) - 18}px`;
                flyer.style.top = `${endRect.top + (endRect.height / 2) - 18}px`;
                flyer.style.width = '36px';
                flyer.style.height = '36px';
                flyer.style.opacity = '0.35';
                flyer.style.transform = 'scale(.6)';
            });

            setTimeout(() => {
                flyer.remove();
            }, 720);
        }

        addButtons.forEach((button) => {
            button.addEventListener('click', async function (event) {
                event.preventDefault();

                if (this.classList.contains('is-adding')) return;
                this.classList.add('is-adding');

                const imageSrc = this.dataset.itemImage || '';
                const imageEl = this.closest('.menu-item-card')?.querySelector('.menu-item-thumb');
                const startRect = imageEl ? imageEl.getBoundingClientRect() : this.getBoundingClientRect();
                const endRect = cartFab ? cartFab.getBoundingClientRect() : this.getBoundingClientRect();

                if (imageSrc && cartFab) {
                    createFlyImage(imageSrc, startRect, endRect);
                }

                try {
                    const response = await fetch(this.href, {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    const data = await response.json();

                    if (typeof data.cart_count !== 'undefined') {
                        setCartCount(data.cart_count);
                    } else {
                        window.location.href = 'index.php?page=cart_view';
                    }
                } catch (error) {
                    window.location.href = this.href.replace('&ajax=1', '');
                } finally {
                    setTimeout(() => {
                        this.classList.remove('is-adding');
                    }, 420);
                }
            });
        });
    }

    if (page === 'checkout') {
        const paymentOptions = document.querySelectorAll('.payment-option');
        const momoDemo = document.getElementById('momoDemo');

        function syncPaymentState() {
            const checked = document.querySelector('input[name="payment_method"]:checked');
            paymentOptions.forEach((item) => item.classList.remove('active'));

            if (checked) {
                checked.closest('.payment-option')?.classList.add('active');
                if (momoDemo) {
                    momoDemo.classList.toggle('is-show', checked.value === 'momo');
                }
            }
        }

        paymentOptions.forEach((option) => {
            option.addEventListener('click', function () {
                const input = this.querySelector('input[type="radio"]');
                if (input) {
                    input.checked = true;
                    syncPaymentState();
                }
            });
        });

        syncPaymentState();
    }
});