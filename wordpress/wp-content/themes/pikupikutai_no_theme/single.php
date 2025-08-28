<?php
/**
 * Single Post Template
 * 
 * 投稿の個別ページのテンプレート
 * カテゴリーごとに表示を分岐
 */

get_header(); // ヘッダーを読み込み

// ▼ここから追記
if ( in_category( 'game' ) ) {          // スラッグ指定
    get_template_part( 'single', 'game' ); // partial: single-game.php
    get_footer();
    return;                             // 以後の通常レイアウトをスキップ
}
// ▲ここまで

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Erica+One&family=Zen+Maru+Gothic:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            border: none;
        }
        
        body {
            font-family: 'Zen Maru Gothic', sans-serif;
            background-color: #ffed00;
            line-height: 1.6;
        }
        
        .content-container {
            width: 80%;
            max-width: 1000px;
            margin: 0 auto;
            padding: 50px 10%;
            position: relative;
        }
        
        /* コンテンツヘッダー */
        .content-header {
            margin-bottom: 40px;
            position: relative;
        }
        
        .category-name {
            font-family: 'Erica One', sans-serif;
            font-weight: normal;
            font-size: 42px;
            letter-spacing: 2px;
            margin-bottom: 15px;
        }
        
        .post-date {
            font-size: 16px;
            margin-bottom: 10px;
        }
        
        .post-title {
            font-size: 30px;
            font-weight: bold;
            margin-bottom: 20px;
            line-height: 1.4;
        }
        
        /* NEWS特有のスタイル */
        .news-label {
            display: inline-block;
            color: red;
            font-size: 14px;
            font-weight: bold;
            margin-left: 10px;
        }
        
        /* MUSIC（SONG/ALBUM）特有のスタイル */
        .music-info-container {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 40px;
            gap: 30px;
        }
        
        .music-thumbnail {
            width: 300px;
            height: 300px;
            border: 3px solid #000;
            overflow: hidden;
        }
        
        .music-thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .music-details {
            flex: 1;
            min-width: 300px;
        }
        
        .music-meta {
            margin-bottom: 20px;
        }
        
        .music-meta-item {
            margin-bottom: 10px;
            font-size: 16px;
        }
        
        .meta-label {
            font-weight: bold;
            margin-right: 10px;
        }
        
        .spotify-embed,
        .youtube-embed {
            margin-top: 30px;
            margin-bottom: 30px;
        }
        
        /* LIVE特有のスタイル */
        .live-info-container {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 40px;
            gap: 30px;
        }
        
        .live-thumbnail {
            width: 400px;
            max-width: 100%;
            border: 3px solid #000;
            overflow: hidden;
        }
        
        .live-thumbnail img {
            width: 100%;
            height: auto;
            display: block;
        }
        
        .live-details {
            flex: 1;
            min-width: 300px;
        }
        
        .live-meta {
            margin-bottom: 20px;
        }
        
        .live-meta-item {
            margin-bottom: 10px;
            font-size: 16px;
        }
        
        .event-date {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 15px;
        }
        
        /* 共通コンテンツエリア */
        .post-content {
            margin-bottom: 40px;
            font-size: 16px;
        }
        
        .post-content p,
        .post-content ul,
        .post-content ol {
            margin-bottom: 20px;
        }
        
        .post-content img {
            max-width: 100%;
            height: auto;
            margin: 20px 0;
        }
        
        .post-content h2 {
            font-size: 24px;
            margin: 30px 0 15px;
        }
        
        .post-content h3 {
            font-size: 20px;
            margin: 25px 0 15px;
        }
        
        /* 関連コンテンツ */
        .related-posts {
            margin-top: 60px;
            margin-bottom: 40px;
        }
        
        .related-title {
            font-family: 'Erica One', sans-serif;
            font-weight: normal;
            font-size: 28px;
            margin-bottom: 20px;
        }
        
        .related-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            justify-content: flex-start;
        }
        
        .related-item {
            width: calc(33.333% - 20px);
            max-width: 180px;
            background-color: #fff;
            border: 3px solid #000;
            overflow: hidden;
            position: relative;
            aspect-ratio: 1/1;
        }
        
        .related-link {
            display: block;
            text-decoration: none;
            color: inherit;
            width: 100%;
            height: 100%;
        }
        
        .related-thumbnail {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        /* 戻るボタン */
        .back-link-container {
            margin-top: 40px;
            text-align: center;
        }
        
        .back-link {
            display: inline-block;
            padding: 10px 30px;
            background-color: #fff;
            border: 3px solid #000;
            text-decoration: none;
            color: #000;
            font-family: 'Erica One', sans-serif;
            font-size: 18px;
            font-weight: normal;
            transition: all 0.3s ease;
        }
        
        .back-link:hover {
            background-color: #000;
            color: #ffed00;
        }
        
        /* トップへ戻るボタン */
        .top-button {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: #ffed00;
            border: 3px solid #000;
            width: 50px;
            height: 50px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 1000;
            box-shadow: 0 5px 5px rgba(0,0,0,0.2);
            transition: opacity 0.3s, visibility 0.3s;
            opacity: 0;
            visibility: hidden;
        }
        
        .top-button-arrow {
            width: 0;
            height: 0;
            border-left: 15px solid transparent;
            border-right: 15px solid transparent;
            border-bottom: 15px solid #000;
            margin-top: 5px;
            margin-bottom: 2px;
        }
        
        .top-button-text {
            font-family: 'Erica One', cursive;
            font-size: 14px;
        }
        
        /* Responsive design */
        @media screen and (max-width: 1200px) {
            .content-container {
                width: 85%;
                padding: 50px 8%;
            }
        }
        
        @media screen and (max-width: 992px) {
            .content-container {
                padding: 40px 7%;
            }
            
            .category-name {
                font-size: 36px;
            }
            
            .post-title {
                font-size: 26px;
            }
            
            .music-thumbnail,
            .live-thumbnail {
                max-width: 100%;
                width: 100%;
                height: auto;
            }
            
            .music-details,
            .live-details {
                width: 100%;
            }
            
            .related-item {
                width: calc(50% - 15px);
            }
        }
        
        @media screen and (max-width: 768px) {
            .content-container {
                width: 90%;
                padding: 30px 5%;
            }
            
            .category-name {
                font-size: 32px;
            }
            
            .post-title {
                font-size: 22px;
            }
            
            .music-meta-item,
            .live-meta-item,
            .post-content {
                font-size: 15px;
            }
        }
        
        @media screen and (max-width: 480px) {
            .content-container {
                width: 92%;
                padding: 20px 4%;
            }
            
            .category-name {
                font-size: 28px;
            }
            
            .post-title {
                font-size: 20px;
            }
            
            .event-date {
                font-size: 20px;
            }
            
            .related-item {
                width: calc(50% - 10px);
            }
            
            .related-title {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="content-container">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        
        <?php
        // カテゴリーの取得
        $categories = get_the_category();
        $category_name = '';
        $category_slug = '';
        $back_link_url = home_url(); // デフォルトはホーム
        
        if (!empty($categories)) {
            $category_name = $categories[0]->name;
            $category_slug = $categories[0]->slug;
            $back_link_url = get_category_link($categories[0]->term_id);
        }
        
        // 最新の投稿から3日以内ならNEWラベルを表示（ニュース用）
        $is_new = false;
        if ($category_slug === 'news') {
            $three_days_ago = time() - (3 * 24 * 60 * 60);
            $post_time = get_the_time('U');
            $is_new = ($post_time > $three_days_ago);
        }
        
        // イベント日の取得（LIVE用）
        $event_date = '';
        $formatted_event_date = '';
        if ($category_slug === 'live') {
            $event_date = get_post_meta(get_the_ID(), 'event_date', true);
            if ($event_date) {
                $formatted_event_date = date('Y年m月d日', strtotime($event_date));
            }
        }
        ?>
        
        <div class="content-header">
            <h1 class="category-name">
                <?php echo strtoupper($category_name); ?>
            </h1>
            
            <?php if ($category_slug === 'news') : ?>
            <!-- NEWS表示 -->
            <div class="post-date">
                <?php the_time('Y.m.d'); ?>
                <?php if ($is_new) : ?>
                <span class="news-label">NEW!</span>
                <?php endif; ?>
            </div>
            <h2 class="post-title"><?php the_title(); ?></h2>
            
            <?php elseif ($category_slug === 'songs' || $category_slug === 'albums') : ?>
            <!-- MUSIC（SONGS/ALBUMS）表示 -->
            <div class="music-info-container">
                <div class="music-thumbnail">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('large'); ?>
                    <?php else : ?>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/default-music.jpg" alt="<?php the_title(); ?>">
                    <?php endif; ?>
                </div>
                
                <div class="music-details">
                    <h2 class="post-title"><?php the_title(); ?></h2>
                    <div class="post-date"><?php the_time('Y.m.d'); ?></div>
                    
                    <div class="music-meta">
                        <?php if ($category_slug === 'songs') : ?>
                            <?php if ($album = get_post_meta(get_the_ID(), 'song_album', true)) : ?>
                            <div class="music-meta-item">
                                <span class="meta-label">アルバム:</span> <?php echo $album; ?>
                            </div>
                            <?php endif; ?>
                            
                            <?php if ($release_date = get_post_meta(get_the_ID(), 'song_release_date', true)) : ?>
                            <div class="music-meta-item">
                                <span class="meta-label">リリース日:</span> <?php echo date('Y年m月d日', strtotime($release_date)); ?>
                            </div>
                            <?php endif; ?>
                        <?php endif; ?>
                        
                        <?php if ($category_slug === 'albums') : ?>
                            <?php if ($release_date = get_post_meta(get_the_ID(), 'album_release_date', true)) : ?>
                            <div class="music-meta-item">
                                <span class="meta-label">リリース日:</span> <?php echo date('Y年m月d日', strtotime($release_date)); ?>
                            </div>
                            <?php endif; ?>
                            
                            <?php if ($tracklist = get_post_meta(get_the_ID(), 'album_tracklist', true)) : ?>
                            <div class="music-meta-item">
                                <span class="meta-label">収録曲:</span>
                                <div class="tracklist">
                                    <?php echo nl2br($tracklist); ?>
                                </div>
                            </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                    
                    <?php
                    // Spotifyの埋め込みコード
                    $spotify_embed = get_post_meta(get_the_ID(), 'spotify_embed', true);
                    if ($spotify_embed) {
                        echo '<div class="spotify-embed">' . $spotify_embed . '</div>';
                    }
                    
                    // YouTubeの埋め込みコード
                    $youtube_embed = get_post_meta(get_the_ID(), 'youtube_embed', true);
                    if ($youtube_embed) {
                        echo '<div class="youtube-embed">' . $youtube_embed . '</div>';
                    }
                    ?>
                </div>
            </div>
            
            <?php elseif ($category_slug === 'live') : ?>
            <!-- LIVE表示 -->
            <div class="live-info-container">
                <div class="live-thumbnail">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('large'); ?>
                    <?php else : ?>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/default-live.jpg" alt="<?php the_title(); ?>">
                    <?php endif; ?>
                </div>
                
                <div class="live-details">
                    <h2 class="post-title"><?php the_title(); ?></h2>
                    
                    <?php if ($formatted_event_date) : ?>
                    <div class="event-date"><?php echo $formatted_event_date; ?></div>
                    <?php endif; ?>
                    
                    <div class="live-meta">
                        <?php if ($venue = get_post_meta(get_the_ID(), 'live_venue', true)) : ?>
                        <div class="live-meta-item">
                            <span class="meta-label">会場:</span> <?php echo $venue; ?>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($time = get_post_meta(get_the_ID(), 'live_time', true)) : ?>
                        <div class="live-meta-item">
                            <span class="meta-label">時間:</span> <?php echo $time; ?>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($price = get_post_meta(get_the_ID(), 'live_price', true)) : ?>
                        <div class="live-meta-item">
                            <span class="meta-label">料金:</span> <?php echo $price; ?>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($ticket_link = get_post_meta(get_the_ID(), 'live_ticket_link', true)) : ?>
                        <div class="live-meta-item">
                            <a href="<?php echo esc_url($ticket_link); ?>" target="_blank" class="ticket-link">チケット購入</a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php else : ?>
            <!-- その他のカテゴリー -->
            <div class="post-date"><?php the_time('Y.m.d'); ?></div>
            <h2 class="post-title"><?php the_title(); ?></h2>
            <?php endif; ?>
        </div>
        
        <div class="post-content">
            <?php the_content(); ?>
        </div>
        
        <?php 
        // 関連投稿を表示（同じカテゴリーの他の投稿）
        if (!empty($category_slug)) {
            $related_args = array(
                'post_type' => 'post',
                'posts_per_page' => 3,
                'post__not_in' => array(get_the_ID()),
                'category_name' => $category_slug,
                'orderby' => 'date',
                'order' => 'DESC'
            );
            
            $related_query = new WP_Query($related_args);
            
            if ($related_query->have_posts()) :
            ?>
            <div class="related-posts">
                <h3 class="related-title">RELATED <?php echo strtoupper($category_name); ?></h3>
                
                <div class="related-grid">
                    <?php while ($related_query->have_posts()) : $related_query->the_post(); ?>
                    <div class="related-item">
                        <a href="<?php the_permalink(); ?>" class="related-link">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('medium', array('class' => 'related-thumbnail')); ?>
                            <?php else : ?>
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/default-thumbnail.jpg" class="related-thumbnail" alt="<?php the_title(); ?>">
                            <?php endif; ?>
                        </a>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
            <?php
            endif;
            wp_reset_postdata();
        }
        ?>
        
        <div class="back-link-container">
            <a href="<?php echo esc_url($back_link_url); ?>" class="back-link">BACK</a>
        </div>
        
        <?php endwhile; endif; ?>
    </div>
    
    <!-- トップへスクロールするボタン -->
    <div id="scroll-to-top-button" class="top-button">
        <div class="top-button-arrow"></div>
        <span class="top-button-text">TOP</span>
    </div>
    
    <script>
        // スクロール位置に応じてボタンの表示/非表示を切り替える
        window.addEventListener('scroll', function() {
            var button = document.getElementById('scroll-to-top-button');
            if (window.scrollY > 300) {
                button.style.opacity = '1';
                button.style.visibility = 'visible';
            } else {
                button.style.opacity = '0';
                button.style.visibility = 'hidden';
            }
        });
        
        // ボタンクリック時にページ上部にスクロール
        document.getElementById('scroll-to-top-button').addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    </script>
</body>
</html>

<?php
get_footer(); // フッターを読み込み
?>