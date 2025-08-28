/**
 * GAMEページ用JavaScript
 * モーダル制御とインタラクション処理
 */

(function() {
    'use strict';

    // DOM要素の取得
    const modal = document.getElementById('gameModal');
    const modalTitle = document.getElementById('modalTitle');
    const modalBody = document.getElementById('modalBody');
    const modalPlayBtn = document.getElementById('modalPlayBtn');
    
    // モーダルを開くトリガー要素を取得
    const modalTriggers = document.querySelectorAll('[data-action="open-modal"]');
    const modalCloseTriggers = document.querySelectorAll('[data-action="close-modal"]');
    
    // モーダルの状態管理
    let isModalOpen = false;
    
    /**
     * モーダルを開く
     * @param {string} title - ゲームタイトル
     * @param {string} excerpt - ゲームの説明
     * @param {string} url - ゲームのURL
     */
    function openModal(title, excerpt, url) {
        // データをセット
        modalTitle.textContent = title;
        modalBody.textContent = excerpt;
        modalPlayBtn.href = url;
        
        // モーダルを表示
        modal.classList.add('active');
        modal.setAttribute('aria-hidden', 'false');
        
        // 状態を更新
        isModalOpen = true;
        
        // body のスクロールを無効化
        document.body.style.overflow = 'hidden';
        
        // フォーカス管理
        setTimeout(() => {
            modal.querySelector('.game-modal-close').focus();
        }, 100);
    }
    
    /**
     * モーダルを閉じる
     */
    function closeModal() {
        // モーダルを非表示
        modal.classList.remove('active');
        modal.setAttribute('aria-hidden', 'true');
        
        // 状態を更新
        isModalOpen = false;
        
        // body のスクロールを有効化
        document.body.style.overflow = '';
        
        // フォーカスを元の要素に戻す
        if (lastFocusedElement) {
            lastFocusedElement.focus();
        }
    }
    
    // 最後にフォーカスしていた要素を記録
    let lastFocusedElement = null;
    
    // モーダルを開くイベントリスナーを設定
    modalTriggers.forEach(trigger => {
        trigger.addEventListener('click', function(e) {
            e.preventDefault();
            
            // フォーカスしていた要素を記録
            lastFocusedElement = e.currentTarget;
            
            // データ属性から情報を取得
            const title = this.getAttribute('data-title');
            const excerpt = this.getAttribute('data-excerpt');
            const url = this.getAttribute('data-url');
            
            // モーダルを開く
            openModal(title, excerpt, url);
        });
    });
    
    // モーダルを閉じるイベントリスナーを設定
    modalCloseTriggers.forEach(trigger => {
        trigger.addEventListener('click', function(e) {
            e.preventDefault();
            closeModal();
        });
    });
    
    // ESCキーでモーダルを閉じる
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && isModalOpen) {
            closeModal();
        }
    });
    
    // フォーカストラップの実装
    modal.addEventListener('keydown', function(e) {
        if (e.key === 'Tab' && isModalOpen) {
            const focusableElements = modal.querySelectorAll(
                'button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])'
            );
            const firstFocusable = focusableElements[0];
            const lastFocusable = focusableElements[focusableElements.length - 1];
            
            if (e.shiftKey) {
                // Shift + Tab
                if (document.activeElement === firstFocusable) {
                    e.preventDefault();
                    lastFocusable.focus();
                }
            } else {
                // Tab
                if (document.activeElement === lastFocusable) {
                    e.preventDefault();
                    firstFocusable.focus();
                }
            }
        }
    });
    
    // アニメーション対応
    const animationDuration = 300; // ミリ秒
    
    // CSSトランジションを追加
    const style = document.createElement('style');
    style.textContent = `
        .game-modal {
            opacity: 0;
            visibility: hidden;
            transition: opacity ${animationDuration}ms ease, visibility ${animationDuration}ms ease;
        }
        
        .game-modal.active {
            opacity: 1;
            visibility: visible;
        }
        
        .game-modal-content {
            transform: translate(-50%, -50%) scale(0.9);
            transition: transform ${animationDuration}ms ease;
        }
        
        .game-modal.active .game-modal-content {
            transform: translate(-50%, -50%) scale(1);
        }
    `;
    document.head.appendChild(style);
    
    // ページ離脱時の処理
    window.addEventListener('beforeunload', function() {
        if (isModalOpen) {
            closeModal();
        }
    });
    
    // タッチデバイス対応
    let touchStartY = 0;
    let touchEndY = 0;
    
    modal.addEventListener('touchstart', function(e) {
        touchStartY = e.changedTouches[0].screenY;
    });
    
    modal.addEventListener('touchend', function(e) {
        touchEndY = e.changedTouches[0].screenY;
        handleSwipe();
    });
    
    function handleSwipe() {
        // 下方向へのスワイプでモーダルを閉じる
        if (touchStartY < touchEndY - 50) {
            closeModal();
        }
    }
    
    // 画像の遅延読み込みのフォールバック（古いブラウザ対応）
    if ('loading' in HTMLImageElement.prototype === false) {
        const images = document.querySelectorAll('img[loading="lazy"]');
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src || img.src;
                    img.removeAttribute('loading');
                    observer.unobserve(img);
                }
            });
        });
        
        images.forEach(img => imageObserver.observe(img));
    }
    
    // デバッグ用ログ（本番環境では削除）
    console.log('Game list JavaScript loaded successfully');
    
})();