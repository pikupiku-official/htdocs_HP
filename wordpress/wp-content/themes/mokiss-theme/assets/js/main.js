/**
 * Mokisu Theme JavaScript
 * 1999年のノスタルジックな体験を演出するメインスクリプト
 */

(function($) {
    'use strict';

    // Theme initialization
    $(document).ready(function() {
        MokisuTheme.init();
    });

    window.MokisuTheme = {
        
        // Initialize all theme functionality
        init: function() {
            this.setupTimeBasedTheming();
            this.setupScrollAnimations();
            this.setupParallaxEffects();
            this.setupCharacterShowcase();
            this.setupNavigationEffects();
            this.setupFormHandlers();
            this.setupModalSystem();
            this.setupRetroEffects();
            this.setupSoundSystem();
            this.setupLoadingScreen();
            this.setupNewsticker();
            
            // Initialize after small delay to ensure DOM is ready
            setTimeout(() => {
                this.setupFloatingParticles();
                this.triggerEntranceAnimations();
            }, 500);
        },

        // Time-based theming (morning, day, evening, night)
        setupTimeBasedTheming: function() {
            const hour = new Date().getHours();
            const body = document.body;
            
            // Remove existing time classes
            body.classList.remove('morning', 'day', 'evening', 'night');
            
            if (hour >= 6 && hour < 12) {
                body.classList.add('morning');
            } else if (hour >= 12 && hour < 17) {
                body.classList.add('day');
            } else if (hour >= 17 && hour < 21) {
                body.classList.add('evening');
            } else {
                body.classList.add('night');
            }

            // Update every hour
            setInterval(() => {
                this.setupTimeBasedTheming();
            }, 3600000);
        },

        // Scroll-triggered animations
        setupScrollAnimations: function() {
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const element = entry.target;
                        
                        // Add visible class for CSS animations
                        element.classList.add('visible');
                        
                        // Add specific animation classes
                        if (element.classList.contains('animate-on-scroll')) {
                            const animationType = element.dataset.animation || 'fadeInUp';
                            element.classList.add(`animate-${animationType}`);
                        }
                        
                        // Character entrance animations
                        if (element.classList.contains('character-card')) {
                            const characterName = element.dataset.character;
                            if (characterName) {
                                element.classList.add(`character-entrance-${characterName}`);
                            }
                        }
                        
                        // Stop observing this element
                        observer.unobserve(element);
                    }
                });
            }, observerOptions);

            // Observe all fade-in elements
            document.querySelectorAll('.fade-in, .animate-on-scroll, .character-card').forEach(el => {
                observer.observe(el);
            });
        },

        // Parallax scrolling effects
        setupParallaxEffects: function() {
            let ticking = false;

            const updateParallax = () => {
                const scrollTop = window.pageYOffset;
                
                // Parallax backgrounds
                document.querySelectorAll('.parallax').forEach(element => {
                    const speed = element.dataset.speed || 0.5;
                    const yPos = -(scrollTop * speed);
                    element.style.transform = `translateY(${yPos}px)`;
                });

                // Parallax layers
                document.querySelectorAll('.parallax-layer').forEach((layer, index) => {
                    const speed = 0.2 + (index * 0.1);
                    const yPos = -(scrollTop * speed);
                    layer.style.transform = `translateY(${yPos}px)`;
                });

                ticking = false;
            };

            const onScroll = () => {
                if (!ticking) {
                    requestAnimationFrame(updateParallax);
                    ticking = true;
                }
            };

            window.addEventListener('scroll', onScroll, { passive: true });
        },

        // Character showcase carousel
        setupCharacterShowcase: function() {
            const showcase = document.querySelector('.character-showcase');
            if (!showcase) return;

            const slides = showcase.querySelectorAll('.character-slide');
            if (slides.length === 0) return;

            let currentSlide = 0;
            const slideInterval = 4000;

            const showSlide = (index) => {
                slides.forEach((slide, i) => {
                    slide.classList.toggle('active', i === index);
                    
                    // Add floating animation to active slide
                    if (i === index) {
                        slide.style.animation = 'characterFloat 3s ease-in-out infinite';
                    } else {
                        slide.style.animation = '';
                    }
                });
            };

            const nextSlide = () => {
                currentSlide = (currentSlide + 1) % slides.length;
                showSlide(currentSlide);
            };

            // Initialize first slide
            showSlide(0);

            // Auto-advance slides
            const slideTimer = setInterval(nextSlide, slideInterval);

            // Pause on hover
            showcase.addEventListener('mouseenter', () => {
                clearInterval(slideTimer);
            });

            showcase.addEventListener('mouseleave', () => {
                setInterval(nextSlide, slideInterval);
            });
        },

        // Navigation effects
        setupNavigationEffects: function() {
            const header = document.querySelector('.site-header');
            if (!header) return;

            let lastScrollTop = 0;
            const scrollThreshold = 100;

            const onScroll = () => {
                const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                
                // Add/remove scrolled class
                if (scrollTop > scrollThreshold) {
                    header.classList.add('scrolled');
                } else {
                    header.classList.remove('scrolled');
                }

                // Hide/show header on scroll direction
                if (scrollTop > lastScrollTop && scrollTop > scrollThreshold) {
                    header.style.transform = 'translateY(-100%)';
                } else {
                    header.style.transform = 'translateY(0)';
                }

                lastScrollTop = scrollTop;
            };

            window.addEventListener('scroll', onScroll, { passive: true });

            // Mobile menu toggle
            const mobileToggle = document.querySelector('.mobile-menu-toggle');
            const navigation = document.querySelector('.main-navigation');

            if (mobileToggle && navigation) {
                mobileToggle.addEventListener('click', (e) => {
                    e.preventDefault();
                    
                    const isExpanded = mobileToggle.getAttribute('aria-expanded') === 'true';
                    mobileToggle.setAttribute('aria-expanded', !isExpanded);
                    navigation.classList.toggle('active');
                    
                    // Add animation class
                    navigation.classList.add('menu-animating');
                    setTimeout(() => {
                        navigation.classList.remove('menu-animating');
                    }, 300);
                });
            }

            // Smooth scrolling for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    
                    if (target) {
                        const headerHeight = header.offsetHeight;
                        const targetPosition = target.offsetTop - headerHeight - 20;
                        
                        window.scrollTo({
                            top: targetPosition,
                            behavior: 'smooth'
                        });
                    }
                });
            });
        },

        // Form handlers
        setupFormHandlers: function() {
            // Newsletter forms
            document.querySelectorAll('.newsletter-form').forEach(form => {
                form.addEventListener('submit', (e) => {
                    e.preventDefault();
                    this.handleNewsletterSubmit(form);
                });
            });

            // Character voting
            document.querySelectorAll('.poll-form').forEach(form => {
                form.addEventListener('submit', (e) => {
                    e.preventDefault();
                    this.handleCharacterVote(form);
                });
            });

            // Contact forms
            document.querySelectorAll('.contact-form').forEach(form => {
                form.addEventListener('submit', (e) => {
                    e.preventDefault();
                    this.handleContactSubmit(form);
                });
            });
        },

        // Newsletter submission
        handleNewsletterSubmit: function(form) {
            const email = form.querySelector('input[type="email"]').value;
            const submitBtn = form.querySelector('button[type="submit"]');
            
            if (!this.validateEmail(email)) {
                this.showNotification('有効なメールアドレスを入力してください。', 'error');
                return;
            }

            // Disable button and show loading
            submitBtn.disabled = true;
            submitBtn.textContent = '登録中...';

            // Simulate API call
            setTimeout(() => {
                this.showNotification('ありがとうございます！メール配信に登録されました。', 'success');
                form.reset();
                submitBtn.disabled = false;
                submitBtn.textContent = '登録する';
            }, 1500);
        },

        // Character voting
        handleCharacterVote: function(form) {
            const formData = new FormData(form);
            const character = formData.get('favorite_character');
            
            if (!character) {
                this.showNotification('キャラクターを選択してください。', 'error');
                return;
            }

            // AJAX call to WordPress
            $.post(mokisu_ajax.ajax_url, {
                action: 'mokisu_character_vote',
                character: character,
                nonce: mokisu_ajax.nonce
            })
            .done((response) => {
                if (response.success) {
                    this.showNotification(response.data.message, 'success');
                    this.updateVoteResults(response.data.votes);
                } else {
                    this.showNotification('投票に失敗しました。', 'error');
                }
            })
            .fail(() => {
                this.showNotification('投票に失敗しました。', 'error');
            });
        },

        // Update vote results display
        updateVoteResults: function(votes) {
            const total = Object.values(votes).reduce((sum, count) => sum + count, 0);
            
            Object.entries(votes).forEach(([character, count]) => {
                const percentage = total > 0 ? Math.round((count / total) * 100) : 0;
                const fillElement = document.querySelector(`[data-character="${character}"] .fill`);
                const percentageElement = document.querySelector(`[data-character="${character}"] .percentage`);
                
                if (fillElement) {
                    fillElement.style.width = `${percentage}%`;
                }
                if (percentageElement) {
                    percentageElement.textContent = `${percentage}%`;
                }
            });
            
            const totalElement = document.querySelector('.total-votes');
            if (totalElement) {
                totalElement.textContent = `総投票数: ${total}票`;
            }
        },

        // Modal system
        setupModalSystem: function() {
            // Modal triggers
            document.querySelectorAll('[data-modal]').forEach(trigger => {
                trigger.addEventListener('click', (e) => {
                    e.preventDefault();
                    const modalId = trigger.dataset.modal;
                    this.openModal(modalId);
                });
            });

            // Close modal buttons
            document.querySelectorAll('.modal-close, .modal-overlay').forEach(closer => {
                closer.addEventListener('click', (e) => {
                    if (e.target === closer) {
                        this.closeModal();
                    }
                });
            });

            // ESC key to close modal
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    this.closeModal();
                }
            });
        },

        // Retro effects (CRT, scanlines, etc.)
        setupRetroEffects: function() {
            // Add retro scanlines to specified elements
            document.querySelectorAll('.retro-effect').forEach(element => {
                element.classList.add('retro-scanlines', 'crt-effect');
            });

            // Glitch effect on certain elements
            document.querySelectorAll('.glitch-text').forEach(element => {
                setInterval(() => {
                    if (Math.random() > 0.95) { // 5% chance
                        element.style.animation = 'glitch 0.3s ease-in-out';
                        setTimeout(() => {
                            element.style.animation = '';
                        }, 300);
                    }
                }, 1000);
            });
        },

        // Sound system for immersive experience
        setupSoundSystem: function() {
            const bgm = document.getElementById('bgm');
            const bgmToggle = document.getElementById('bgm-toggle');
            
            if (!bgm || !bgmToggle) return;

            let isPlaying = false;

            bgmToggle.addEventListener('click', () => {
                if (isPlaying) {
                    bgm.pause();
                    bgmToggle.classList.remove('playing');
                    bgmToggle.title = 'BGM をオンにする';
                } else {
                    bgm.play().catch(e => {
                        console.log('BGM autoplay was prevented:', e);
                        this.showNotification('BGMの再生にはユーザーの操作が必要です', 'info');
                    });
                    bgmToggle.classList.add('playing');
                    bgmToggle.title = 'BGM をオフにする';
                }
                isPlaying = !isPlaying;
            });

            // Set volume
            bgm.volume = 0.3;

            // Sound effects for interactions
            this.setupSoundEffects();
        },

        // Setup sound effects for UI interactions
        setupSoundEffects: function() {
            const playSound = (type) => {
                // Create and play audio for UI feedback
                // In a real implementation, you'd load actual sound files
                if (window.AudioContext) {
                    const audioContext = new AudioContext();
                    const oscillator = audioContext.createOscillator();
                    const gainNode = audioContext.createGain();
                    
                    oscillator.connect(gainNode);
                    gainNode.connect(audioContext.destination);
                    
                    switch(type) {
                        case 'hover':
                            oscillator.frequency.setValueAtTime(800, audioContext.currentTime);
                            gainNode.gain.setValueAtTime(0.1, audioContext.currentTime);
                            break;
                        case 'click':
                            oscillator.frequency.setValueAtTime(1200, audioContext.currentTime);
                            gainNode.gain.setValueAtTime(0.2, audioContext.currentTime);
                            break;
                    }
                    
                    oscillator.start();
                    oscillator.stop(audioContext.currentTime + 0.1);
                }
            };

            // Add sound to buttons and links
            document.querySelectorAll('.btn, .nav-link').forEach(element => {
                element.addEventListener('mouseenter', () => playSound('hover'));
                element.addEventListener('click', () => playSound('click'));
            });
        },

        // Loading screen
        setupLoadingScreen: function() {
            const loading = document.getElementById('loading');
            if (!loading) return;

            window.addEventListener('load', () => {
                loading.classList.add('hidden');
                setTimeout(() => {
                    loading.style.display = 'none';
                    this.triggerEntranceAnimations();
                }, 500);
            });
        },

        // News ticker animation
        setupNewsticker: function() {
            const tickerContent = document.querySelector('.ticker-content');
            if (!tickerContent) return;

            const items = tickerContent.children;
            let totalWidth = 0;

            // Calculate total width
            Array.from(items).forEach(item => {
                totalWidth += item.offsetWidth + 100; // Add spacing
            });

            tickerContent.style.width = totalWidth + 'px';
            
            // Start animation
            tickerContent.style.animation = `marquee ${totalWidth / 50}s linear infinite`;
        },

        // Create floating particles effect
        setupFloatingParticles: function() {
            if (!document.querySelector('.hero-section')) return;

            const particlesContainer = document.createElement('div');
            particlesContainer.className = 'floating-particles';
            
            // Create particles
            for (let i = 0; i < 20; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.animationDelay = Math.random() * 10 + 's';
                particle.style.animationDuration = (Math.random() * 10 + 10) + 's';
                particlesContainer.appendChild(particle);
            }

            document.querySelector('.hero-section').appendChild(particlesContainer);
        },

        // Trigger entrance animations
        triggerEntranceAnimations: function() {
            // Hero title typewriter effect
            const heroTitle = document.querySelector('.hero-title');
            if (heroTitle) {
                heroTitle.classList.add('typewriter');
            }

            // Stagger character card animations
            document.querySelectorAll('.character-card').forEach((card, index) => {
                setTimeout(() => {
                    card.classList.add('animate-fadeInUp');
                }, index * 200);
            });
        },

        // Utility functions
        validateEmail: function(email) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
        },

        showNotification: function(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `notification notification-${type}`;
            notification.textContent = message;
            
            // Style the notification
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: ${type === 'success' ? '#4caf50' : type === 'error' ? '#f44336' : '#2196f3'};
                color: white;
                padding: 1rem 1.5rem;
                border-radius: 5px;
                z-index: 10000;
                animation: slideInRight 0.3s ease-out;
            `;

            document.body.appendChild(notification);

            setTimeout(() => {
                notification.style.animation = 'slideOutRight 0.3s ease-in';
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 300);
            }, 4000);
        },

        openModal: function(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        },

        closeModal: function() {
            document.querySelectorAll('.modal.active').forEach(modal => {
                modal.classList.remove('active');
            });
            document.body.style.overflow = '';
        }
    };

    // Expose theme object globally
    window.MokisuTheme = MokisuTheme;

})(jQuery);