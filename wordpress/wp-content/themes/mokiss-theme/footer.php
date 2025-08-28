    <footer class="site-footer">
        <div class="footer-content">
            <div class="container">
                <div class="footer-sections">
                    
                    <!-- Game Information -->
                    <div class="footer-section">
                        <h3>Game Information</h3>
                        <ul>
                            <li><a href="<?php echo esc_url(get_permalink(get_page_by_path('story'))); ?>">ストーリー</a></li>
                            <li><a href="<?php echo esc_url(get_permalink(get_page_by_path('characters'))); ?>">キャラクター紹介</a></li>
                            <li><a href="<?php echo esc_url(get_permalink(get_page_by_path('system'))); ?>">ゲームシステム</a></li>
                            <li><a href="<?php echo esc_url(get_permalink(get_page_by_path('gallery'))); ?>">ギャラリー</a></li>
                        </ul>
                    </div>

                    <!-- Platform Links -->
                    <div class="footer-section">
                        <h3>Purchase</h3>
                        <ul class="platform-links">
                            <li><a href="#" target="_blank" rel="noopener">Steam</a></li>
                            <li><a href="#" target="_blank" rel="noopener">Nintendo eShop</a></li>
                            <li><a href="#" target="_blank" rel="noopener">App Store</a></li>
                            <li><a href="#" target="_blank" rel="noopener">Google Play</a></li>
                        </ul>
                    </div>

                    <!-- Support -->
                    <div class="footer-section">
                        <h3>Support</h3>
                        <ul>
                            <li><a href="<?php echo esc_url(get_permalink(get_page_by_path('support'))); ?>">よくある質問</a></li>
                            <li><a href="<?php echo esc_url(get_permalink(get_page_by_path('contact'))); ?>">お問い合わせ</a></li>
                            <li><a href="<?php echo esc_url(get_permalink(get_page_by_path('system-requirements'))); ?>">動作環境</a></li>
                            <li><a href="<?php echo esc_url(get_permalink(get_page_by_path('privacy-policy'))); ?>">プライバシーポリシー</a></li>
                        </ul>
                    </div>

                    <!-- Social Media & News -->
                    <div class="footer-section">
                        <h3>Follow Us</h3>
                        <div class="social-links">
                            <a href="#" class="social-link twitter" target="_blank" rel="noopener" aria-label="Twitter">
                                <span class="social-icon">🐦</span>
                            </a>
                            <a href="#" class="social-link youtube" target="_blank" rel="noopener" aria-label="YouTube">
                                <span class="social-icon">📺</span>
                            </a>
                            <a href="#" class="social-link discord" target="_blank" rel="noopener" aria-label="Discord">
                                <span class="social-icon">💬</span>
                            </a>
                        </div>
                        
                        <div class="newsletter-signup">
                            <h4>最新情報を受け取る</h4>
                            <form class="newsletter-form" method="post" action="#">
                                <input type="email" placeholder="メールアドレス" required>
                                <button type="submit" class="btn btn-primary">登録</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="footer-bottom">
                    <div class="footer-logo">
                        <a href="<?php echo esc_url(home_url('/')); ?>">
                            <?php bloginfo('name'); ?>
                        </a>
                    </div>
                    
                    <div class="footer-info">
                        <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.</p>
                        <p>1999年、終わりゆく世界で6人の少女と生きる喜びを模索する</p>
                    </div>

                    <div class="footer-legal">
                        <a href="<?php echo esc_url(get_permalink(get_page_by_path('terms-of-service'))); ?>">利用規約</a>
                        <a href="<?php echo esc_url(get_permalink(get_page_by_path('privacy-policy'))); ?>">プライバシーポリシー</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button class="back-to-top" id="back-to-top" aria-label="ページの先頭に戻る">
        <span class="back-to-top-arrow">↑</span>
    </button>

</div><!-- #page -->

<?php wp_footer(); ?>

<!-- JavaScript for Theme Functionality -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // Loading Screen
    const loading = document.getElementById('loading');
    window.addEventListener('load', function() {
        loading.classList.add('hidden');
        setTimeout(() => {
            loading.style.display = 'none';
        }, 500);
    });

    // Mobile Menu Toggle
    const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
    const mainNavigation = document.getElementById('main-navigation');
    
    if (mobileMenuToggle && mainNavigation) {
        mobileMenuToggle.addEventListener('click', function() {
            const expanded = this.getAttribute('aria-expanded') === 'true';
            this.setAttribute('aria-expanded', !expanded);
            mainNavigation.classList.toggle('active');
        });
    }

    // Header Scroll Effect
    const header = document.getElementById('site-header');
    let lastScrollTop = 0;
    
    window.addEventListener('scroll', function() {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        
        if (scrollTop > 100) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
        
        lastScrollTop = scrollTop;
    });

    // Fade In Animation on Scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, observerOptions);

    const fadeElements = document.querySelectorAll('.fade-in');
    fadeElements.forEach(el => observer.observe(el));

    // Parallax Effect
    const parallaxElements = document.querySelectorAll('.parallax');
    
    window.addEventListener('scroll', function() {
        const scrolled = window.pageYOffset;
        const rate = scrolled * -0.5;
        
        parallaxElements.forEach(element => {
            element.style.transform = `translateY(${rate}px)`;
        });
    });

    // Character Showcase Animation (for homepage)
    const characterSlides = document.querySelectorAll('.character-slide');
    let currentSlide = 0;
    
    if (characterSlides.length > 0) {
        setInterval(function() {
            characterSlides.forEach(slide => slide.classList.remove('active'));
            characterSlides[currentSlide].classList.add('active');
            currentSlide = (currentSlide + 1) % characterSlides.length;
        }, 3000);
    }

    // BGM Control
    const bgmToggle = document.getElementById('bgm-toggle');
    const bgm = document.getElementById('bgm');
    let bgmPlaying = false;

    if (bgmToggle && bgm) {
        bgmToggle.addEventListener('click', function() {
            if (bgmPlaying) {
                bgm.pause();
                this.classList.remove('playing');
                this.title = 'BGM をオンにする';
            } else {
                bgm.play().catch(e => console.log('BGM autoplay prevented'));
                this.classList.add('playing');
                this.title = 'BGM をオフにする';
            }
            bgmPlaying = !bgmPlaying;
        });

        // Auto-play BGM (will be prevented by most browsers unless user interacts)
        bgm.volume = 0.3;
    }

    // News Ticker Animation
    const tickerContent = document.querySelector('.ticker-content');
    if (tickerContent) {
        const tickerItems = tickerContent.children;
        let tickerWidth = 0;
        
        Array.from(tickerItems).forEach(item => {
            tickerWidth += item.offsetWidth + 50; // 50px spacing
        });
        
        tickerContent.style.width = tickerWidth + 'px';
        tickerContent.style.animation = `ticker ${tickerWidth / 50}s linear infinite`;
    }

    // Back to Top Button
    const backToTop = document.getElementById('back-to-top');
    
    if (backToTop) {
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                backToTop.classList.add('visible');
            } else {
                backToTop.classList.remove('visible');
            }
        });

        backToTop.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    // Smooth Scroll for Anchor Links
    const anchorLinks = document.querySelectorAll('a[href^="#"]');
    anchorLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Form Validation
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('error');
                    isValid = false;
                } else {
                    field.classList.remove('error');
                }
            });

            if (!isValid) {
                e.preventDefault();
                alert('必須項目を入力してください。');
            }
        });
    });
});

// Keyboard Navigation Support
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const mobileNav = document.getElementById('main-navigation');
        const mobileToggle = document.getElementById('mobile-menu-toggle');
        
        if (mobileNav && mobileNav.classList.contains('active')) {
            mobileNav.classList.remove('active');
            mobileToggle.setAttribute('aria-expanded', 'false');
            mobileToggle.focus();
        }
    }
});
</script>

<!-- CSS Animations -->
<style>
/* Additional CSS for animations and effects */
@keyframes ticker {
    0% { transform: translateX(100%); }
    100% { transform: translateX(-100%); }
}

.character-slide {
    opacity: 0;
    transform: scale(0.8);
    transition: all 0.5s ease;
}

.character-slide.active {
    opacity: 1;
    transform: scale(1);
}

.bgm-control {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 1000;
}

.bgm-toggle {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    border: none;
    background: linear-gradient(135deg, var(--sunset-orange), var(--sunset-pink));
    color: white;
    font-size: 1.2rem;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(255, 140, 105, 0.3);
}

.bgm-toggle:hover {
    transform: scale(1.1);
}

.bgm-toggle.playing {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { box-shadow: 0 4px 15px rgba(255, 140, 105, 0.3); }
    50% { box-shadow: 0 4px 25px rgba(255, 140, 105, 0.6); }
    100% { box-shadow: 0 4px 15px rgba(255, 140, 105, 0.3); }
}

.back-to-top {
    position: fixed;
    bottom: 80px;
    right: 20px;
    width: 45px;
    height: 45px;
    border-radius: 50%;
    border: none;
    background: var(--warm-brown);
    color: white;
    cursor: pointer;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    z-index: 999;
}

.back-to-top.visible {
    opacity: 1;
    visibility: visible;
}

.back-to-top:hover {
    background: var(--sunset-orange);
    transform: translateY(-3px);
}

.site-footer {
    background: linear-gradient(135deg, var(--warm-brown) 0%, var(--nostalgic-gray) 100%);
    color: white;
    padding: 3rem 0 1rem;
    margin-top: 4rem;
}

.footer-sections {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
    margin-bottom: 2rem;
}

.footer-section h3 {
    color: var(--soft-yellow);
    margin-bottom: 1rem;
    font-size: 1.2rem;
}

.footer-section ul {
    list-style: none;
}

.footer-section ul li {
    margin-bottom: 0.5rem;
}

.footer-section a {
    color: rgba(255, 255, 255, 0.8);
    transition: color 0.3s ease;
}

.footer-section a:hover {
    color: var(--sunset-orange);
}

.social-links {
    display: flex;
    gap: 1rem;
    margin-bottom: 1rem;
}

.social-link {
    display: inline-block;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.1);
    text-align: center;
    line-height: 40px;
    transition: all 0.3s ease;
}

.social-link:hover {
    background: var(--sunset-orange);
    transform: translateY(-3px);
}

.newsletter-form {
    display: flex;
    gap: 0.5rem;
    margin-top: 0.5rem;
}

.newsletter-form input {
    flex: 1;
    padding: 0.5rem;
    border: none;
    border-radius: 5px;
    font-size: 0.9rem;
}

.newsletter-form .btn {
    padding: 0.5rem 1rem;
    font-size: 0.9rem;
    white-space: nowrap;
}

.footer-bottom {
    border-top: 1px solid rgba(255, 255, 255, 0.2);
    padding-top: 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
}

.footer-logo a {
    font-size: 1.5rem;
    font-weight: bold;
    color: var(--soft-yellow);
    text-decoration: none;
}

.footer-info p {
    margin: 0;
    font-size: 0.9rem;
    color: rgba(255, 255, 255, 0.7);
}

.footer-legal {
    display: flex;
    gap: 1rem;
}

.footer-legal a {
    font-size: 0.9rem;
    color: rgba(255, 255, 255, 0.7);
}

@media (max-width: 768px) {
    .footer-bottom {
        flex-direction: column;
        text-align: center;
    }
    
    .newsletter-form {
        flex-direction: column;
    }
}
</style>

</body>
</html>