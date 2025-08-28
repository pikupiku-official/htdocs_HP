<?php
/**
 * Template Name: MUSIC一覧ページ
 * Description: MUSIC（曲とアルバム）のカテゴリーの記事一覧を表示するテンプレート
 */

get_header(); // ヘッダーを読み込み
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
            padding: 50px 5%;
            position: relative;
        }
        
        /* メインタイトル */
        .music-main-title {
            font-family: 'Erica One', sans-serif;
            font-weight: normal;
            font-size: 72px;
            letter-spacing: 2px;
            text-align: center;
            margin-bottom: 40px;
        }
        
        /* セクションタイトル */
        .section-title {
            font-family: 'Erica One', sans-serif;
            font-weight: normal;
            font-size: 36px;
            letter-spacing: 1px;
            margin-bottom: 30px;
        }
        
        /* 音楽グリッド共通スタイル */
        .music-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
            margin-bottom: 30px;
            justify-content: center;
        }
        
        .music-item {
            width: calc(33.333% - 40px);
            background-color: #fff;
            border: 3px solid #000;
            overflow: hidden;
            position: relative;
            aspect-ratio: 1/1;
            max-width: 220px;
        }
        
        .music-link {
            display: block;
            text-decoration: none;
            color: inherit;
            width: 100%;
            height: 100%;
        }
        
        .music-thumbnail {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        /* VIEW ALL ボタン */
        .view-all-container {
            text-align: right;
            margin-bottom: 60px;
            margin-top: 10px;
        }
        
        .view-all-link {
            text-decoration: none;
            display: inline-block;
        }
        
        .view-all-text {
            font-family: 'Erica One', sans-serif;
            font-size: 18px;
            color: #000;
            letter-spacing: 1px;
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
            .music-main-title {
                font-size: 60px;
            }
            
            .section-title {
                font-size: 32px;
            }
            
            .music-item {
                width: calc(33.333% - 30px);
                max-width: 180px;
            }
            
            .content-container {
                padding: 40px 7%;
            }
        }
        
        @media screen and (max-width: 768px) {
            .content-container {
                width: 90%;
                padding: 30px 5%;
            }
            
            .music-main-title {
                font-size: 48px;
            }
            
            .section-title {
                font-size: 28px;
            }
            
            .music-item {
                width: calc(50% - 20px);
                max-width: 160px;
            }
            
            .music-grid {
                gap: 30px;
            }
        }
        
        @media screen and (max-width: 480px) {
            .content-container {
                width: 90%;
                padding: 20px 5%;
            }
            
            .music-main-title {
                font-size: 36px;
            }
            
            .section-title {
                font-size: 24px;
            }
            
            .music-item {
                width: calc(50% - 15px);
                max-width: 140px;
            }
            
            .music-grid {
                gap: 20px;
            }
            
            .view-all-text {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="content-container">
        <!-- メインタイトル -->
        <h1 class="music-main-title">MUSIC</h1>
        
        <!-- SONGSセクション -->
        <h2 class="section-title">SONGS</h2>
        
        <div class="music-grid">
            <?php
            // 曲のカテゴリーから最新の6件を取得
            $args = array(
                'post_type' => 'post',
                'posts_per_page' => 6,
                'category_name' => 'songs', // songsカテゴリー
                'orderby' => 'date',
                'order' => 'DESC'
            );
            
            $songs_query = new WP_Query($args);
            
            if ($songs_query->have_posts()) :
                while ($songs_query->have_posts()) : $songs_query->the_post();
            ?>
                <div class="music-item">
                    <a href="<?php the_permalink(); ?>" class="music-link">
                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('medium', array('class' => 'music-thumbnail')); ?>
                        <?php else : ?>
                            <!-- サムネイルがない場合のデフォルト画像 -->
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/default-song.jpg" class="music-thumbnail" alt="<?php the_title(); ?>">
                        <?php endif; ?>
                    </a>
                </div>
            <?php 
                endwhile;
                wp_reset_postdata();
            else :
            ?>
                <p style="text-align: center; width: 100%;">曲はまだ投稿されていません。</p>
            <?php endif; ?>
        </div>
        
        <!-- VIEW ALL -->
        <div class="view-all-container">
            <a href="<?php echo esc_url(get_category_link(get_cat_ID('songs'))); ?>" class="view-all-link">
                <span class="view-all-text">VIEW ALL</span>
            </a>
        </div>
        
        <!-- ALBUMSセクション -->
        <h2 class="section-title">ALBUMS</h2>
        
        <div class="music-grid">
            <?php
            // アルバムのカテゴリーから最新の6件を取得
            $args = array(
                'post_type' => 'post',
                'posts_per_page' => 6,
                'category_name' => 'albums', // albumsカテゴリー
                'orderby' => 'date',
                'order' => 'DESC'
            );
            
            $albums_query = new WP_Query($args);
            
            if ($albums_query->have_posts()) :
                while ($albums_query->have_posts()) : $albums_query->the_post();
            ?>
                <div class="music-item">
                    <a href="<?php the_permalink(); ?>" class="music-link">
                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('medium', array('class' => 'music-thumbnail')); ?>
                        <?php else : ?>
                            <!-- サムネイルがない場合のデフォルト画像 -->
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/default-album.jpg" class="music-thumbnail" alt="<?php the_title(); ?>">
                        <?php endif; ?>
                    </a>
                </div>
            <?php 
                endwhile;
                wp_reset_postdata();
            else :
            ?>
                <p style="text-align: center; width: 100%;">アルバムはまだ投稿されていません。</p>
            <?php endif; ?>
        </div>
        
        <!-- VIEW ALL -->
        <div class="view-all-container">
            <a href="<?php echo esc_url(get_category_link(get_cat_ID('albums'))); ?>" class="view-all-link">
                <span class="view-all-text">VIEW ALL</span>
            </a>
        </div>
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