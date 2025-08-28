<?php
/**
 * The main template file
 * モーキス公式サイト - メインテンプレート
 */

get_header(); ?>

<main class="site-content">
    <?php if (is_home() || is_front_page()) : ?>
        <!-- Homepage Hero Section -->
        <section class="hero-section" id="hero">
            <div class="hero-background">
                <div class="time-overlay"></div>
                <div class="parallax-layers">
                    <div class="layer" data-speed="0.2"></div>
                    <div class="layer" data-speed="0.5"></div>
                    <div class="layer" data-speed="0.8"></div>
                </div>
            </div>
            
            <div class="hero-content container">
                <div class="hero-text fade-in">
                    <h1 class="hero-title">
                        終わりゆく世界で<br>
                        6人の少女と生きる<br>
                        喜びを模索する
                    </h1>
                    <p class="hero-subtitle">
                        1999年、世紀末。運命の扉が今、開かれる。
                    </p>
                </div>
                
                <div class="hero-characters">
                    <div class="character-showcase">
                        <?php for ($i = 1; $i <= 6; $i++) : ?>
                            <div class="character-slide" data-character="<?php echo $i; ?>">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/character-<?php echo $i; ?>.png" 
                                     alt="キャラクター<?php echo $i; ?>" 
                                     class="character-image">
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>
                
                <div class="hero-actions fade-in">
                    <a href="#story" class="btn btn-primary">物語を見る</a>
                    <a href="<?php echo esc_url(get_permalink(get_page_by_path('purchase'))); ?>" class="btn btn-secondary">
                        今すぐ購入
                    </a>
                </div>
                
                <div class="scroll-indicator">
                    <div class="scroll-arrow"></div>
                </div>
            </div>
        </section>

        <!-- Latest News Ticker -->
        <section class="news-ticker">
            <div class="ticker-container">
                <div class="ticker-content">
                    <?php
                    $latest_posts = get_posts(array(
                        'numberposts' => 5,
                        'post_status' => 'publish',
                        'category_name' => 'news'
                    ));
                    foreach ($latest_posts as $post) :
                        setup_postdata($post);
                    ?>
                        <span class="ticker-item">
                            【<?php echo get_the_date('Y.m.d'); ?>】
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </span>
                    <?php endforeach; wp_reset_postdata(); ?>
                </div>
            </div>
        </section>

        <!-- Story Preview -->
        <section class="story-preview section-padding" id="story">
            <div class="container">
                <h2 class="section-title fade-in">Story</h2>
                <div class="story-content">
                    <div class="story-text fade-in">
                        <h3>1999年、世紀末の物語</h3>
                        <p>
                            コンピューターの2000年問題、ノストラダムスの大予言...<br>
                            世界が終わると言われた1999年。<br>
                            そんな時代の片隅で、ひとりの少年が6人の少女と出会い、<br>
                            本当の愛とは何かを学んでいく。
                        </p>
                        <p>
                            恋愛に不器用な主人公が、それぞれ異なる魅力を持つ少女たちとの関係を通じて、<br>
                            愛のロールモデルを見つけ、成長していく物語。
                        </p>
                        <a href="<?php echo esc_url(get_permalink(get_page_by_path('story'))); ?>" class="btn btn-primary">
                            詳しいストーリーを読む
                        </a>
                    </div>
                    <div class="story-visual fade-in">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/story-visual.jpg" 
                             alt="ストーリービジュアル" class="story-image">
                    </div>
                </div>
            </div>
        </section>

        <!-- Character Introduction -->
        <section class="characters-preview section-padding" id="characters">
            <div class="container">
                <h2 class="section-title fade-in">Characters</h2>
                <div class="character-grid">
                    <?php
                    $characters = array(
                        array(
                            'name' => '舞田沙那子',
                            'class' => '三年生 帰宅部',
                            'description' => '物静かで知的な印象の先輩。図書室でよく見かける謎めいた存在。'
                        ),
                        array(
                            'name' => '伊織紅',
                            'class' => '一年生 弓道部',
                            'description' => '凛とした佇まいの後輩。弓道への情熱と真っ直ぐな性格が魅力。'
                        ),
                        array(
                            'name' => '桔梗美鈴',
                            'class' => '三年生 元吹奏楽部',
                            'description' => '音楽への深い愛情を持つ先輩。過去に何らかの想いを抱えている。'
                        ),
                        array(
                            'name' => '愛沼桃子',
                            'class' => '二年生 バドミントン部',
                            'description' => '明るく活発な同級生。いつも笑顔を絶やさない太陽のような存在。'
                        ),
                        array(
                            'name' => '烏丸神無',
                            'class' => '二年生 水泳部',
                            'description' => 'クールで大人っぽい同級生。水泳で鍛えた美しいプロポーションが自慢。'
                        ),
                        array(
                            'name' => '宮月深依',
                            'class' => '二年生 帰宅部',
                            'description' => 'おっとりとした性格の同級生。家庭的で優しい、癒し系の存在。'
                        )
                    );

                    foreach ($characters as $index => $character) :
                    ?>
                        <div class="character-card card fade-in">
                            <div class="character-image-container">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/character-<?php echo $index + 1; ?>-thumb.jpg" 
                                     alt="<?php echo esc_attr($character['name']); ?>" 
                                     class="character-image">
                            </div>
                            <div class="character-info">
                                <h3 class="character-name"><?php echo esc_html($character['name']); ?></h3>
                                <p class="character-class"><?php echo esc_html($character['class']); ?></p>
                                <p class="character-description"><?php echo esc_html($character['description']); ?></p>
                                <a href="<?php echo esc_url(get_permalink(get_page_by_path('character-' . ($index + 1)))); ?>" 
                                   class="btn btn-secondary">詳しく見る</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="text-center">
                    <a href="<?php echo esc_url(get_permalink(get_page_by_path('characters'))); ?>" 
                       class="btn btn-primary">すべてのキャラクターを見る</a>
                </div>
            </div>
        </section>

        <!-- Game System Preview -->
        <section class="game-system section-padding" id="system">
            <div class="container">
                <h2 class="section-title fade-in">Game System</h2>
                <div class="system-content">
                    <div class="system-features">
                        <div class="feature-card card fade-in">
                            <h3>選択肢システム</h3>
                            <p>あなたの選択が物語の展開を決める。6人の少女との関係性は、あなた次第。</p>
                        </div>
                        <div class="feature-card card fade-in">
                            <h3>マルチエンディング</h3>
                            <p>キャラクターごとに用意された個別エンディング。真のエンディングを目指そう。</p>
                        </div>
                        <div class="feature-card card fade-in">
                            <h3>愛のロールモデル</h3>
                            <p>恋愛に不器用な主人公が、本当の愛を学んでいく成長物語。</p>
                        </div>
                    </div>
                    <div class="system-screenshots fade-in">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/screenshot-1.jpg" 
                             alt="ゲーム画面1" class="screenshot">
                    </div>
                </div>
                <div class="text-center">
                    <a href="<?php echo esc_url(get_permalink(get_page_by_path('system'))); ?>" 
                       class="btn btn-primary">システム詳細を見る</a>
                </div>
            </div>
        </section>

        <!-- Purchase Section -->
        <section class="purchase-section section-padding">
            <div class="container">
                <h2 class="section-title fade-in">Purchase</h2>
                <div class="purchase-platforms">
                    <div class="platform-card card fade-in">
                        <h3>Steam</h3>
                        <p class="price">¥1,200</p>
                        <a href="#" class="btn btn-primary">Steam で購入</a>
                    </div>
                    <div class="platform-card card fade-in">
                        <h3>Nintendo Switch</h3>
                        <p class="price">¥1,500</p>
                        <a href="#" class="btn btn-primary">eShop で購入</a>
                    </div>
                    <div class="platform-card card fade-in">
                        <h3>iOS / Android</h3>
                        <p class="price">¥800</p>
                        <a href="#" class="btn btn-primary">モバイル版を購入</a>
                    </div>
                </div>
            </div>
        </section>

    <?php else : ?>
        <!-- Regular Blog/Page Content -->
        <div class="container section-padding">
            <?php while (have_posts()) : the_post(); ?>
                <article <?php post_class('card fade-in'); ?>>
                    <header class="entry-header">
                        <h1 class="entry-title"><?php the_title(); ?></h1>
                        <?php if (!is_page()) : ?>
                            <div class="entry-meta">
                                <time datetime="<?php echo get_the_date('c'); ?>">
                                    <?php echo get_the_date('Y年n月j日'); ?>
                                </time>
                                <span class="category">
                                    <?php the_category(', '); ?>
                                </span>
                            </div>
                        <?php endif; ?>
                    </header>

                    <div class="entry-content">
                        <?php the_content(); ?>
                    </div>

                    <?php if (!is_page()) : ?>
                        <footer class="entry-footer">
                            <?php the_tags('<div class="tags">タグ: ', ', ', '</div>'); ?>
                        </footer>
                    <?php endif; ?>
                </article>
            <?php endwhile; ?>

            <?php if (!is_page()) : ?>
                <nav class="pagination">
                    <?php
                    the_posts_pagination(array(
                        'prev_text' => '« 前のページ',
                        'next_text' => '次のページ »',
                    ));
                    ?>
                </nav>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</main>

<?php get_footer(); ?>