<?php
/**
 * The template for displaying archive pages
 * アーカイブページテンプレート
 */

get_header(); ?>

<main class="site-content">
    <section class="archive-header">
        <div class="container">
            <div class="archive-title-wrapper fade-in">
                <?php the_archive_title('<h1 class="archive-title">', '</h1>'); ?>
                <?php the_archive_description('<div class="archive-description">', '</div>'); ?>
            </div>
        </div>
    </section>

    <section class="archive-content section-padding">
        <div class="container">
            <div class="content-layout">
                
                <!-- Main Content -->
                <div class="main-content">
                    <?php if (have_posts()) : ?>
                        
                        <div class="posts-grid">
                            <?php while (have_posts()) : the_post(); ?>
                                <article <?php post_class('post-card card fade-in'); ?>>
                                    <?php if (has_post_thumbnail()) : ?>
                                        <div class="post-thumbnail">
                                            <a href="<?php the_permalink(); ?>">
                                                <?php the_post_thumbnail('medium', array('class' => 'post-image')); ?>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="post-content">
                                        <div class="post-meta">
                                            <time class="post-date" datetime="<?php echo get_the_date('c'); ?>">
                                                <?php echo get_the_date('Y年n月j日'); ?>
                                            </time>
                                            <div class="post-categories">
                                                <?php the_category(', '); ?>
                                            </div>
                                        </div>
                                        
                                        <header class="post-header">
                                            <h2 class="post-title">
                                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                            </h2>
                                        </header>
                                        
                                        <div class="post-excerpt">
                                            <?php the_excerpt(); ?>
                                        </div>
                                        
                                        <footer class="post-footer">
                                            <a href="<?php the_permalink(); ?>" class="read-more-btn">
                                                続きを読む
                                            </a>
                                        </footer>
                                    </div>
                                </article>
                            <?php endwhile; ?>
                        </div>

                        <!-- Pagination -->
                        <nav class="pagination-wrapper">
                            <?php
                            the_posts_pagination(array(
                                'prev_text' => '<span class="pagination-label">前のページ</span>',
                                'next_text' => '<span class="pagination-label">次のページ</span>',
                                'before_page_number' => '<span class="screen-reader-text">ページ </span>',
                            ));
                            ?>
                        </nav>

                    <?php else : ?>
                        
                        <div class="no-posts card fade-in">
                            <h2>投稿が見つかりません</h2>
                            <p>申し訳ございませんが、該当する投稿が見つかりませんでした。</p>
                            <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary">
                                ホームに戻る
                            </a>
                        </div>
                        
                    <?php endif; ?>
                </div>

                <!-- Sidebar -->
                <aside class="sidebar">
                    <?php get_sidebar(); ?>
                </aside>
            </div>
        </div>
    </section>
</main>

<style>
/* Archive Page Styles */
.archive-header {
    background: linear-gradient(135deg, var(--warm-brown) 0%, var(--nostalgic-gray) 100%);
    color: white;
    padding: 3rem 0 2rem;
    text-align: center;
}

.archive-title {
    font-size: 2.5rem;
    margin-bottom: 1rem;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}

.archive-description {
    font-size: 1.1rem;
    opacity: 0.9;
    max-width: 600px;
    margin: 0 auto;
}

.content-layout {
    display: grid;
    grid-template-columns: 1fr 300px;
    gap: 3rem;
}

.posts-grid {
    display: grid;
    gap: 2rem;
}

.post-card {
    display: grid;
    grid-template-columns: 200px 1fr;
    gap: 1.5rem;
    overflow: hidden;
    transition: transform 0.3s ease;
}

.post-card:hover {
    transform: translateY(-5px);
}

.post-thumbnail {
    overflow: hidden;
    border-radius: 10px;
}

.post-image {
    width: 100%;
    height: 150px;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.post-card:hover .post-image {
    transform: scale(1.1);
}

.post-content {
    padding: 0.5rem 0;
}

.post-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
    font-size: 0.9rem;
}

.post-date {
    color: var(--nostalgic-gray);
}

.post-categories a {
    background: var(--sunset-orange);
    color: white;
    padding: 0.25rem 0.75rem;
    border-radius: 15px;
    text-decoration: none;
    font-size: 0.8rem;
    transition: background 0.3s ease;
}

.post-categories a:hover {
    background: var(--sunset-pink);
}

.post-title {
    margin-bottom: 1rem;
}

.post-title a {
    color: var(--warm-brown);
    text-decoration: none;
    transition: color 0.3s ease;
}

.post-title a:hover {
    color: var(--sunset-orange);
}

.post-excerpt {
    color: var(--nostalgic-gray);
    line-height: 1.6;
    margin-bottom: 1rem;
}

.read-more-btn {
    color: var(--sunset-orange);
    font-weight: 600;
    text-decoration: none;
    transition: color 0.3s ease;
}

.read-more-btn:hover {
    color: var(--sunset-pink);
}

.pagination-wrapper {
    margin-top: 3rem;
    text-align: center;
}

.pagination .nav-links {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
}

.pagination a,
.pagination span {
    padding: 0.75rem 1rem;
    border-radius: 25px;
    text-decoration: none;
    transition: all 0.3s ease;
}

.pagination a {
    background: white;
    color: var(--warm-brown);
    border: 2px solid var(--sepia-medium);
}

.pagination a:hover {
    background: var(--sunset-orange);
    color: white;
    border-color: var(--sunset-orange);
}

.pagination .current {
    background: var(--sunset-orange);
    color: white;
}

.sidebar {
    position: sticky;
    top: 120px;
    height: fit-content;
}

.no-posts {
    text-align: center;
    padding: 3rem;
}

.no-posts h2 {
    color: var(--warm-brown);
    margin-bottom: 1rem;
}

/* Mobile Responsiveness */
@media (max-width: 768px) {
    .archive-title {
        font-size: 2rem;
    }
    
    .content-layout {
        grid-template-columns: 1fr;
    }
    
    .post-card {
        grid-template-columns: 1fr;
    }
    
    .post-meta {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
    
    .pagination .nav-links {
        gap: 0.5rem;
    }
    
    .pagination a,
    .pagination span {
        padding: 0.5rem 0.75rem;
        font-size: 0.9rem;
    }
}
</style>

<?php get_footer(); ?>