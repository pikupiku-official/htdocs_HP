<?php
/**
 * The sidebar containing the main widget area
 * サイドバーテンプレート
 */

if (!is_active_sidebar('sidebar-1')) {
    return;
}
?>

<div class="widget-area">
    <?php if (is_active_sidebar('sidebar-1')) : ?>
        <?php dynamic_sidebar('sidebar-1'); ?>
    <?php else : ?>
        
        <!-- Default Widgets when no widgets are set -->
        
        <!-- Latest News -->
        <div class="widget widget-latest-news card fade-in">
            <h3 class="widget-title">最新ニュース</h3>
            <div class="widget-content">
                <?php
                $latest_news = get_posts(array(
                    'numberposts' => 5,
                    'post_status' => 'publish',
                    'category_name' => 'news'
                ));
                
                if ($latest_news) :
                ?>
                    <ul class="news-list">
                        <?php foreach ($latest_news as $post) : setup_postdata($post); ?>
                            <li class="news-item">
                                <time class="news-date"><?php echo get_the_date('m.d'); ?></time>
                                <a href="<?php the_permalink(); ?>" class="news-title">
                                    <?php echo wp_trim_words(get_the_title(), 8, '...'); ?>
                                </a>
                            </li>
                        <?php endforeach; wp_reset_postdata(); ?>
                    </ul>
                    <div class="widget-more">
                        <a href="<?php echo esc_url(get_category_link(get_cat_ID('news'))); ?>" class="more-link">
                            すべてのニュースを見る
                        </a>
                    </div>
                <?php else : ?>
                    <p>現在、ニュースはありません。</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Character Poll Widget -->
        <div class="widget widget-character-poll card fade-in">
            <h3 class="widget-title">お気に入りキャラクター投票</h3>
            <div class="widget-content">
                <?php echo do_shortcode('[character_poll]'); ?>
            </div>
        </div>

        <!-- Categories -->
        <div class="widget widget-categories card fade-in">
            <h3 class="widget-title">カテゴリー</h3>
            <div class="widget-content">
                <ul class="categories-list">
                    <?php
                    $categories = get_categories(array(
                        'hide_empty' => true,
                        'exclude' => array(1) // Exclude Uncategorized
                    ));
                    
                    foreach ($categories as $category) :
                    ?>
                        <li class="category-item">
                            <a href="<?php echo get_category_link($category->term_id); ?>" class="category-link">
                                <span class="category-name"><?php echo $category->name; ?></span>
                                <span class="category-count">(<?php echo $category->count; ?>)</span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <!-- Archives -->
        <div class="widget widget-archives card fade-in">
            <h3 class="widget-title">アーカイブ</h3>
            <div class="widget-content">
                <ul class="archives-list">
                    <?php
                    wp_get_archives(array(
                        'type' => 'monthly',
                        'limit' => 12,
                        'format' => 'html',
                        'show_post_count' => true
                    ));
                    ?>
                </ul>
            </div>
        </div>

        <!-- Popular Tags -->
        <?php
        $popular_tags = get_terms(array(
            'taxonomy' => 'post_tag',
            'orderby' => 'count',
            'order' => 'DESC',
            'number' => 20,
            'hide_empty' => true
        ));
        
        if ($popular_tags && !is_wp_error($popular_tags)) :
        ?>
            <div class="widget widget-tags card fade-in">
                <h3 class="widget-title">人気のタグ</h3>
                <div class="widget-content">
                    <div class="tag-cloud">
                        <?php foreach ($popular_tags as $tag) : ?>
                            <a href="<?php echo get_term_link($tag); ?>" 
                               class="tag-item" 
                               style="font-size: <?php echo min(16 + $tag->count, 20); ?>px;">
                                <?php echo $tag->name; ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Game Information -->
        <div class="widget widget-game-info card fade-in">
            <h3 class="widget-title">ゲーム情報</h3>
            <div class="widget-content">
                <div class="game-info-item">
                    <div class="info-label">発売日</div>
                    <div class="info-value">2024年予定</div>
                </div>
                <div class="game-info-item">
                    <div class="info-label">価格</div>
                    <div class="info-value">¥800 - ¥1,500</div>
                </div>
                <div class="game-info-item">
                    <div class="info-label">対応機種</div>
                    <div class="info-value">PC / Switch / モバイル</div>
                </div>
                <div class="game-info-item">
                    <div class="info-label">ジャンル</div>
                    <div class="info-value">恋愛シミュレーション</div>
                </div>
                
                <div class="widget-cta">
                    <a href="<?php echo esc_url(get_permalink(get_page_by_path('purchase'))); ?>" 
                       class="btn btn-primary btn-small">
                        購入ページへ
                    </a>
                </div>
            </div>
        </div>

        <!-- Social Links -->
        <div class="widget widget-social card fade-in">
            <h3 class="widget-title">フォローする</h3>
            <div class="widget-content">
                <div class="social-links-widget">
                    <a href="#" class="social-link twitter" target="_blank" rel="noopener">
                        <span class="social-icon">🐦</span>
                        <span class="social-name">Twitter</span>
                    </a>
                    <a href="#" class="social-link youtube" target="_blank" rel="noopener">
                        <span class="social-icon">📺</span>
                        <span class="social-name">YouTube</span>
                    </a>
                    <a href="#" class="social-link discord" target="_blank" rel="noopener">
                        <span class="social-icon">💬</span>
                        <span class="social-name">Discord</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Newsletter Signup -->
        <div class="widget widget-newsletter card fade-in">
            <h3 class="widget-title">最新情報をお届け</h3>
            <div class="widget-content">
                <p class="newsletter-description">
                    ゲームの最新情報やアップデート情報をいち早くお届けします。
                </p>
                <form class="newsletter-form" method="post" action="#" id="sidebar-newsletter">
                    <div class="form-group">
                        <input type="email" 
                               name="email" 
                               placeholder="メールアドレス" 
                               required 
                               class="form-input">
                    </div>
                    <button type="submit" class="btn btn-primary btn-small btn-full">
                        登録する
                    </button>
                </form>
            </div>
        </div>

    <?php endif; ?>
</div>

<style>
/* Sidebar Styles */
.widget-area {
    display: flex;
    flex-direction: column;
    gap: 2rem;
}

.widget {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    transition: transform 0.3s ease;
}

.widget:hover {
    transform: translateY(-3px);
}

.widget-title {
    background: linear-gradient(135deg, var(--warm-brown), var(--nostalgic-gray));
    color: white;
    margin: 0;
    padding: 1rem 1.5rem;
    font-size: 1.1rem;
    font-weight: 600;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
}

.widget-content {
    padding: 1.5rem;
}

/* Latest News Widget */
.news-list {
    list-style: none;
    margin: 0;
}

.news-item {
    display: flex;
    gap: 1rem;
    align-items: flex-start;
    padding: 0.75rem 0;
    border-bottom: 1px solid var(--sepia-medium);
}

.news-item:last-child {
    border-bottom: none;
}

.news-date {
    background: var(--sunset-orange);
    color: white;
    padding: 0.25rem 0.5rem;
    border-radius: 5px;
    font-size: 0.8rem;
    font-weight: 600;
    white-space: nowrap;
}

.news-title {
    color: var(--nostalgic-gray);
    text-decoration: none;
    line-height: 1.4;
    transition: color 0.3s ease;
}

.news-title:hover {
    color: var(--sunset-orange);
}

.widget-more {
    margin-top: 1rem;
    text-align: center;
}

.more-link {
    color: var(--warm-brown);
    font-size: 0.9rem;
    font-weight: 600;
    text-decoration: none;
    transition: color 0.3s ease;
}

.more-link:hover {
    color: var(--sunset-orange);
}

/* Character Poll Widget Specific Styles */
.poll-results-mini {
    margin: 1rem 0;
}

.mini-result-bar {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
}

.mini-result-bar .character-name {
    width: 80px;
    font-size: 0.8rem;
    color: var(--warm-brown);
}

.mini-bar {
    flex: 1;
    height: 12px;
    background: var(--sepia-medium);
    border-radius: 6px;
    overflow: hidden;
}

.mini-fill {
    height: 100%;
    background: linear-gradient(135deg, var(--sunset-orange), var(--sunset-pink));
    transition: width 0.5s ease;
}

.mini-percentage {
    width: 30px;
    text-align: right;
    font-size: 0.8rem;
    color: var(--nostalgic-gray);
}

.total-votes-mini {
    font-size: 0.8rem;
    color: var(--nostalgic-gray);
    margin: 0.5rem 0;
}

.btn-small {
    padding: 0.5rem 1rem;
    font-size: 0.9rem;
}

/* Categories Widget */
.categories-list {
    list-style: none;
    margin: 0;
}

.category-item {
    margin-bottom: 0.5rem;
}

.category-link {
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: var(--nostalgic-gray);
    text-decoration: none;
    padding: 0.5rem;
    border-radius: 5px;
    transition: all 0.3s ease;
}

.category-link:hover {
    background: var(--sepia-light);
    color: var(--sunset-orange);
}

.category-count {
    font-size: 0.8rem;
    color: var(--nostalgic-gray);
}

/* Archives Widget */
.archives-list {
    list-style: none;
    margin: 0;
}

.archives-list li {
    margin-bottom: 0.5rem;
}

.archives-list a {
    color: var(--nostalgic-gray);
    text-decoration: none;
    transition: color 0.3s ease;
}

.archives-list a:hover {
    color: var(--sunset-orange);
}

/* Tags Widget */
.tag-cloud {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.tag-item {
    background: var(--sepia-light);
    color: var(--nostalgic-gray);
    padding: 0.25rem 0.75rem;
    border-radius: 15px;
    text-decoration: none;
    font-size: 0.9rem;
    transition: all 0.3s ease;
}

.tag-item:hover {
    background: var(--sunset-orange);
    color: white;
}

/* Game Info Widget */
.game-info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 0;
    border-bottom: 1px solid var(--sepia-medium);
}

.game-info-item:last-child {
    border-bottom: none;
}

.info-label {
    font-weight: 600;
    color: var(--warm-brown);
}

.info-value {
    color: var(--nostalgic-gray);
    text-align: right;
}

.widget-cta {
    margin-top: 1rem;
    text-align: center;
}

.btn-full {
    width: 100%;
}

/* Social Links Widget */
.social-links-widget {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.social-link {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 0.75rem;
    border-radius: 10px;
    text-decoration: none;
    transition: all 0.3s ease;
}

.social-link.twitter {
    background: rgba(29, 161, 242, 0.1);
    color: #1da1f2;
}

.social-link.youtube {
    background: rgba(255, 0, 0, 0.1);
    color: #ff0000;
}

.social-link.discord {
    background: rgba(114, 137, 218, 0.1);
    color: #7289da;
}

.social-link:hover {
    transform: translateX(5px);
}

.social-icon {
    font-size: 1.2rem;
}

.social-name {
    font-weight: 600;
}

/* Newsletter Widget */
.newsletter-description {
    font-size: 0.9rem;
    color: var(--nostalgic-gray);
    margin-bottom: 1rem;
    line-height: 1.5;
}

.newsletter-form {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.form-group {
    margin: 0;
}

.form-input {
    width: 100%;
    padding: 0.75rem;
    border: 2px solid var(--sepia-medium);
    border-radius: 5px;
    font-size: 0.9rem;
    transition: border-color 0.3s ease;
}

.form-input:focus {
    outline: none;
    border-color: var(--sunset-orange);
}

.form-input::placeholder {
    color: var(--nostalgic-gray);
}

/* Mobile Responsiveness */
@media (max-width: 768px) {
    .widget-area {
        margin-top: 2rem;
    }
    
    .social-links-widget {
        flex-direction: row;
        flex-wrap: wrap;
        justify-content: center;
    }
    
    .social-link {
        flex: 0 1 auto;
        justify-content: center;
    }
    
    .social-name {
        display: none;
    }
}

/* Widget Animation on Scroll */
.widget.fade-in {
    opacity: 0;
    transform: translateY(20px);
    transition: all 0.6s ease;
}

.widget.fade-in.visible {
    opacity: 1;
    transform: translateY(0);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Newsletter form submission
    const newsletterForm = document.getElementById('sidebar-newsletter');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const email = this.querySelector('input[name="email"]').value;
            const submitBtn = this.querySelector('button[type="submit"]');
            
            // Validate email
            if (!email || !email.includes('@')) {
                alert('有効なメールアドレスを入力してください。');
                return;
            }
            
            // Simulate form submission
            submitBtn.textContent = '登録中...';
            submitBtn.disabled = true;
            
            setTimeout(() => {
                alert('ありがとうございます！メール配信に登録されました。');
                this.reset();
                submitBtn.textContent = '登録する';
                submitBtn.disabled = false;
            }, 1000);
        });
    }
    
    // Smooth animation for widget elements
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -30px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, observerOptions);

    const widgets = document.querySelectorAll('.widget.fade-in');
    widgets.forEach(widget => observer.observe(widget));
});
</script>