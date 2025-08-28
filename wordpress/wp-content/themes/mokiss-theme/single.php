<?php
/**
 * The template for displaying single posts
 * 個別投稿ページテンプレート
 */

get_header(); ?>

<main class="site-content">
    <?php while (have_posts()) : the_post(); ?>
        
        <!-- Article Header -->
        <article <?php post_class('single-article'); ?>>
            <header class="article-header">
                <?php if (has_post_thumbnail()) : ?>
                    <div class="article-featured-image">
                        <?php the_post_thumbnail('hero-image', array('class' => 'featured-image')); ?>
                        <div class="image-overlay"></div>
                    </div>
                <?php endif; ?>
                
                <div class="container">
                    <div class="article-header-content fade-in">
                        <div class="article-meta">
                            <time class="article-date" datetime="<?php echo get_the_date('c'); ?>">
                                <?php echo get_the_date('Y年n月j日'); ?>
                            </time>
                            <div class="article-categories">
                                <?php the_category(', '); ?>
                            </div>
                        </div>
                        
                        <h1 class="article-title"><?php the_title(); ?></h1>
                        
                        <?php if (get_the_excerpt()) : ?>
                            <div class="article-excerpt">
                                <?php the_excerpt(); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </header>

            <!-- Article Content -->
            <div class="article-body section-padding">
                <div class="container">
                    <div class="content-layout">
                        
                        <!-- Main Content -->
                        <div class="main-content">
                            <div class="article-content fade-in">
                                <?php the_content(); ?>
                                
                                <?php
                                wp_link_pages(array(
                                    'before' => '<div class="page-links"><span class="page-links-title">ページ:</span>',
                                    'after'  => '</div>',
                                    'link_before' => '<span>',
                                    'link_after'  => '</span>',
                                ));
                                ?>
                            </div>

                            <!-- Tags -->
                            <?php if (has_tag()) : ?>
                                <div class="article-tags fade-in">
                                    <h3>タグ</h3>
                                    <div class="tags-list">
                                        <?php the_tags('', '', ''); ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- Author Info -->
                            <?php if (get_the_author_meta('description')) : ?>
                                <div class="author-info card fade-in">
                                    <div class="author-avatar">
                                        <?php echo get_avatar(get_the_author_meta('ID'), 80); ?>
                                    </div>
                                    <div class="author-details">
                                        <h3>執筆者: <?php the_author(); ?></h3>
                                        <p><?php the_author_meta('description'); ?></p>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- Social Share -->
                            <div class="social-share fade-in">
                                <h3>この記事をシェア</h3>
                                <div class="share-buttons">
                                    <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(get_permalink()); ?>&text=<?php echo urlencode(get_the_title()); ?>" 
                                       target="_blank" class="share-btn twitter-share">
                                        <span class="share-icon">🐦</span>
                                        <span>Twitter</span>
                                    </a>
                                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(get_permalink()); ?>" 
                                       target="_blank" class="share-btn facebook-share">
                                        <span class="share-icon">📘</span>
                                        <span>Facebook</span>
                                    </a>
                                    <a href="https://line.me/R/msg/text/?<?php echo urlencode(get_the_title() . ' ' . get_permalink()); ?>" 
                                       target="_blank" class="share-btn line-share">
                                        <span class="share-icon">💬</span>
                                        <span>LINE</span>
                                    </a>
                                </div>
                            </div>

                            <!-- Navigation -->
                            <nav class="post-navigation fade-in">
                                <div class="nav-links">
                                    <?php
                                    $prev_post = get_previous_post();
                                    $next_post = get_next_post();
                                    ?>
                                    
                                    <?php if ($prev_post) : ?>
                                        <div class="nav-previous">
                                            <span class="nav-subtitle">前の記事</span>
                                            <a href="<?php echo get_permalink($prev_post); ?>" class="nav-title">
                                                <?php echo get_the_title($prev_post); ?>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($next_post) : ?>
                                        <div class="nav-next">
                                            <span class="nav-subtitle">次の記事</span>
                                            <a href="<?php echo get_permalink($next_post); ?>" class="nav-title">
                                                <?php echo get_the_title($next_post); ?>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </nav>
                        </div>

                        <!-- Sidebar -->
                        <aside class="sidebar">
                            <?php get_sidebar(); ?>
                        </aside>
                    </div>
                </div>
            </div>

            <!-- Related Posts -->
            <?php
            $related_posts = get_posts(array(
                'numberposts' => 3,
                'post__not_in' => array(get_the_ID()),
                'category__in' => wp_get_post_categories(get_the_ID())
            ));
            
            if ($related_posts) :
            ?>
                <section class="related-posts section-padding bg-alternate">
                    <div class="container">
                        <h2 class="section-title fade-in">関連記事</h2>
                        <div class="related-posts-grid">
                            <?php foreach ($related_posts as $post) : setup_postdata($post); ?>
                                <article class="related-post-card card fade-in">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <div class="related-post-thumbnail">
                                            <a href="<?php the_permalink(); ?>">
                                                <?php the_post_thumbnail('medium', array('class' => 'related-post-image')); ?>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="related-post-content">
                                        <div class="related-post-meta">
                                            <time datetime="<?php echo get_the_date('c'); ?>">
                                                <?php echo get_the_date('Y.m.d'); ?>
                                            </time>
                                        </div>
                                        
                                        <h3 class="related-post-title">
                                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                        </h3>
                                        
                                        <div class="related-post-excerpt">
                                            <?php echo wp_trim_words(get_the_excerpt(), 20, '...'); ?>
                                        </div>
                                    </div>
                                </article>
                            <?php endforeach; wp_reset_postdata(); ?>
                        </div>
                    </div>
                </section>
            <?php endif; ?>

            <!-- Comments -->
            <?php if (comments_open() || get_comments_number()) : ?>
                <section class="comments-section section-padding">
                    <div class="container">
                        <div class="comments-wrapper fade-in">
                            <?php comments_template(); ?>
                        </div>
                    </div>
                </section>
            <?php endif; ?>
        </article>

    <?php endwhile; ?>
</main>

<style>
/* Single Post Styles */
.single-article {
    background: white;
}

.article-header {
    position: relative;
    background: var(--sepia-light);
}

.article-featured-image {
    position: relative;
    height: 400px;
    overflow: hidden;
}

.featured-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.image-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(transparent 0%, rgba(139, 69, 19, 0.7) 100%);
}

.article-header-content {
    position: relative;
    z-index: 2;
    padding: 2rem 0;
}

.article-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
    font-size: 0.9rem;
}

.article-date {
    background: var(--sunset-orange);
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 20px;
}

.article-categories a {
    background: var(--warm-brown);
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 15px;
    text-decoration: none;
    margin-right: 0.5rem;
    transition: background 0.3s ease;
}

.article-categories a:hover {
    background: var(--sunset-orange);
}

.article-title {
    font-size: 2.5rem;
    color: var(--warm-brown);
    margin-bottom: 1rem;
    line-height: 1.3;
}

.article-excerpt {
    font-size: 1.1rem;
    color: var(--nostalgic-gray);
    line-height: 1.6;
    max-width: 800px;
}

.content-layout {
    display: grid;
    grid-template-columns: 1fr 300px;
    gap: 3rem;
}

.article-content {
    font-size: 1.1rem;
    line-height: 1.8;
    color: var(--nostalgic-gray);
}

.article-content p {
    margin-bottom: 1.5rem;
}

.article-content h2,
.article-content h3,
.article-content h4 {
    color: var(--warm-brown);
    margin: 2rem 0 1rem;
}

.article-content h2 {
    font-size: 1.8rem;
    border-bottom: 2px solid var(--sunset-orange);
    padding-bottom: 0.5rem;
}

.article-content h3 {
    font-size: 1.5rem;
}

.article-content h4 {
    font-size: 1.3rem;
}

.article-content ul,
.article-content ol {
    margin: 1rem 0;
    padding-left: 2rem;
}

.article-content li {
    margin-bottom: 0.5rem;
}

.article-content blockquote {
    background: var(--sepia-light);
    border-left: 4px solid var(--sunset-orange);
    padding: 1rem 1.5rem;
    margin: 1.5rem 0;
    font-style: italic;
}

.article-content img {
    max-width: 100%;
    height: auto;
    border-radius: 10px;
    margin: 1rem 0;
    box-shadow: 0 4px 15px rgba(139, 69, 19, 0.2);
}

.page-links {
    background: var(--sepia-light);
    padding: 1rem;
    border-radius: 10px;
    margin: 2rem 0;
    text-align: center;
}

.page-links-title {
    font-weight: 600;
    color: var(--warm-brown);
    margin-right: 1rem;
}

.page-links a {
    background: var(--sunset-orange);
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 5px;
    text-decoration: none;
    margin: 0 0.25rem;
    transition: background 0.3s ease;
}

.page-links a:hover {
    background: var(--sunset-pink);
}

.article-tags {
    margin: 2rem 0;
    padding: 1.5rem;
    background: var(--sepia-light);
    border-radius: 10px;
}

.article-tags h3 {
    color: var(--warm-brown);
    margin-bottom: 1rem;
    font-size: 1.2rem;
}

.tags-list a {
    background: var(--sunset-orange);
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    text-decoration: none;
    margin: 0.25rem;
    display: inline-block;
    font-size: 0.9rem;
    transition: background 0.3s ease;
}

.tags-list a:hover {
    background: var(--sunset-pink);
}

.author-info {
    display: grid;
    grid-template-columns: 80px 1fr;
    gap: 1rem;
    align-items: center;
    margin: 2rem 0;
    padding: 1.5rem;
}

.author-avatar img {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    object-fit: cover;
}

.author-details h3 {
    color: var(--warm-brown);
    margin-bottom: 0.5rem;
    font-size: 1.1rem;
}

.social-share {
    margin: 2rem 0;
    padding: 1.5rem;
    background: white;
    border: 2px solid var(--sepia-medium);
    border-radius: 10px;
}

.social-share h3 {
    color: var(--warm-brown);
    margin-bottom: 1rem;
    font-size: 1.2rem;
}

.share-buttons {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.share-btn {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1rem;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.twitter-share {
    background: #1da1f2;
    color: white;
}

.facebook-share {
    background: #4267b2;
    color: white;
}

.line-share {
    background: #00b900;
    color: white;
}

.share-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

.post-navigation {
    margin: 3rem 0;
    padding: 2rem;
    background: var(--sepia-light);
    border-radius: 10px;
}

.nav-links {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
}

.nav-previous,
.nav-next {
    text-align: center;
}

.nav-next {
    text-align: right;
}

.nav-subtitle {
    display: block;
    font-size: 0.9rem;
    color: var(--nostalgic-gray);
    margin-bottom: 0.5rem;
}

.nav-title {
    color: var(--warm-brown);
    font-weight: 600;
    text-decoration: none;
    transition: color 0.3s ease;
}

.nav-title:hover {
    color: var(--sunset-orange);
}

.related-posts-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
    margin-top: 2rem;
}

.related-post-card {
    overflow: hidden;
    transition: transform 0.3s ease;
}

.related-post-card:hover {
    transform: translateY(-5px);
}

.related-post-thumbnail {
    overflow: hidden;
    height: 200px;
}

.related-post-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.related-post-card:hover .related-post-image {
    transform: scale(1.1);
}

.related-post-content {
    padding: 1.5rem;
}

.related-post-meta {
    font-size: 0.9rem;
    color: var(--nostalgic-gray);
    margin-bottom: 0.5rem;
}

.related-post-title {
    margin-bottom: 1rem;
}

.related-post-title a {
    color: var(--warm-brown);
    text-decoration: none;
    transition: color 0.3s ease;
}

.related-post-title a:hover {
    color: var(--sunset-orange);
}

.related-post-excerpt {
    color: var(--nostalgic-gray);
    line-height: 1.6;
}

.sidebar {
    position: sticky;
    top: 120px;
    height: fit-content;
}

.comments-wrapper {
    max-width: 800px;
}

/* Mobile Responsiveness */
@media (max-width: 768px) {
    .article-title {
        font-size: 2rem;
    }
    
    .article-meta {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
    
    .content-layout {
        grid-template-columns: 1fr;
    }
    
    .author-info {
        grid-template-columns: 1fr;
        text-align: center;
    }
    
    .share-buttons {
        justify-content: center;
    }
    
    .nav-links {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    
    .nav-next {
        text-align: left;
    }
    
    .related-posts-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?php get_footer(); ?>