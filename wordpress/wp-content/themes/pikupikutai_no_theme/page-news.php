<?php
/**
 * Template Name: NEWS一覧ページ
 * Description: NEWSカテゴリーの記事一覧を表示するテンプレート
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
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 50px 5%;
            position: relative;
        }
        
        .news-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }
        
        .news-title {
            font-family: 'Erica One', sans-serif;
            font-weight: normal;
            font-size: 72px;
            letter-spacing: 2px;
        }
        
        .page-number {
            font-family: 'Zen Maru Gothic', sans-serif;
            font-weight: bold;
            font-size: 72px;
        }
        
        .news-item {
            margin-bottom: 50px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.2);
            padding-bottom: 30px;
        }
        
        .news-date {
            font-size: 16px;
            margin-bottom: 5px;
        }
        
        .news-label {
            display: inline-block;
            color: red;
            font-size: 14px;
            font-weight: bold;
            margin-left: 10px;
        }
        
        .news-item-title {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .news-content {
            font-size: 16px;
            margin-bottom: 15px;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 40px;
            gap: 10px;
        }
        
        .page-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border: 3px solid #000;
            background-color: #ffed00;
            font-family: 'Zen Maru Gothic', sans-serif;
            font-size: 20px;
            font-weight: bold;
            text-decoration: none;
            color: black;
            box-sizing: border-box;
            padding: 0 0 0 0; /* 下部にパディングを追加して上に移動させる */
            line-height: 1;
            vertical-align: middle;
            position: relative; /* position指定で微調整できるようにする */
        }
        
        .page-link span {
            position: relative;
            top: -2px; /* 数字を2px上に移動 */
        }
        
        .page-link.active {
            background-color: #000;
            color: white;
        }
        
        .pagination-ellipsis {
            font-family: 'Zen Maru Gothic', sans-serif;
            font-size: 20px;
            margin: 0 5px;
            display: flex;
            align-items: center;
        }
        
        .character-peek {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
        }
        
        .peek-character {
            width: 80px;
            height: auto;
        }
        
        .news-item a {
            text-decoration: none;
            color: inherit;
        }
        
        /* Responsive design */
        @media screen and (max-width: 1200px) {
            .content-container {
                width: 90%;
                padding: 50px 3%;
            }
        }
        
        @media screen and (max-width: 992px) {
            .news-title, .page-number {
                font-size: 60px;
            }
            
            .character-peek {
                right: -20px;
            }
            
            .peek-character {
                width: 70px;
            }
        }
        
        @media screen and (max-width: 768px) {
            .content-container {
                width: 94%;
                padding: 30px 3%;
            }
            
            .news-title, .page-number {
                font-size: 48px;
            }
            
            .news-item-title {
                font-size: 20px;
            }
            
            .character-peek {
                display: none;
            }
            
            .news-header {
                margin-bottom: 30px;
            }
        }
        
        @media screen and (max-width: 480px) {
            .content-container {
                width: 96%;
                padding: 20px 2%;
            }
            
            .news-title, .page-number {
                font-size: 36px;
            }
            
            .page-link {
                width: 35px;
                height: 35px;
                font-size: 18px;
            }
            
            .page-link span {
                top: -2px;
            }
            
            .news-date {
                font-size: 14px;
            }
            
            .news-content {
                font-size: 14px;
            }
            
            .news-item {
                margin-bottom: 30px;
                padding-bottom: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="content-container">
    <?php
// 現在のページ番号を取得
$current_page = get_query_var('paged') ? get_query_var('paged') : 1;
?>

<div class="news-header">
    <h1 class="news-title">NEWS</h1>
    <div class="page-number"><?php echo $current_page; ?></div>
</div>

<?php
// 1ページあたりの表示件数
$posts_per_page = 5;

// NEWSカテゴリーの投稿を取得するためのクエリ引数
$args = array(
    'post_type' => 'post',           // 投稿タイプ
    'category_name' => 'news',       // NEWSカテゴリー
    'posts_per_page' => $posts_per_page, // 1ページあたりの表示件数
    'paged' => $current_page,        // ページネーション
    'orderby' => 'date',             // 日付順
    'order' => 'DESC'                // 新しい順
);

// 新しいクエリを作成
$news_query = new WP_Query($args);

// 投稿がある場合
if ($news_query->have_posts()) :
    // 最新の投稿から3日以内なら NEW! ラベルを表示
    $three_days_ago = time() - (3 * 24 * 60 * 60);
    
    // 各投稿をループ処理
    while ($news_query->have_posts()) : $news_query->the_post();
        // 投稿の公開日時を取得
        $post_time = get_the_time('U');
        
        // NEWラベルを表示するかどうか
        $show_new_label = ($post_time > $three_days_ago);
?>

<div class="news-item">
    <div class="news-date">
        <?php the_time('Y.m.d'); ?>
        <?php if ($show_new_label) : ?>
        <span class="news-label">NEW!</span>
        <?php endif; ?>
    </div>
    <h2 class="news-item-title">
        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
    </h2>
    <div class="news-content">
        <?php 
        // 記事の冒頭部分を表示（30単語程度）
        echo wp_trim_words(get_the_content(), 30, '...'); 
        ?>
    </div>
</div>

<?php
    endwhile;
    
    // ページネーションの表示
    $total_pages = $news_query->max_num_pages;
    
    if ($total_pages > 1) :
?>

<div class="pagination">
    <?php
    // 表示するページリンクの数
    $links_to_show = 2;
    
    // ページネーション計算用変数
    $start_page = max(1, $current_page - $links_to_show);
    $end_page = min($total_pages, $current_page + $links_to_show);
    
    // 省略記号表示の条件
    $show_start_ellipsis = ($start_page > 1);
    $show_end_ellipsis = ($end_page < $total_pages);
    
    // 1ページ目は必ず表示
    ?>
    <a href="<?php echo get_pagenum_link(1); ?>" class="page-link<?php echo ($current_page == 1) ? ' active' : ''; ?>">
        <span>1</span>
    </a>
    
    <?php
    // 省略記号（現在のページの前）
    if ($show_start_ellipsis && $start_page > 2) :
    ?>
        <span class="pagination-ellipsis">...</span>
    <?php endif; ?>
    
    <?php
    // 中間ページへのリンク（1と最終ページ以外）
    for ($i = max(2, $start_page); $i <= min($end_page, $total_pages - 1); $i++) :
    ?>
        <a href="<?php echo get_pagenum_link($i); ?>" class="page-link<?php echo ($current_page == $i) ? ' active' : ''; ?>">
            <span><?php echo $i; ?></span>
        </a>
    <?php endfor; ?>
    
    <?php
    // 省略記号（現在のページの後）
    if ($show_end_ellipsis && $end_page < $total_pages - 1) :
    ?>
        <span class="pagination-ellipsis">...</span>
    <?php endif; ?>
    
    <?php
    // 最後のページを表示（2ページ以上ある場合）
    if ($total_pages > 1) :
    ?>
        <a href="<?php echo get_pagenum_link($total_pages); ?>" class="page-link<?php echo ($current_page == $total_pages) ? ' active' : ''; ?>">
            <span><?php echo $total_pages; ?></span>
        </a>
    <?php endif; ?>
</div>

<?php
    endif;
    
    // クエリのリセット
    wp_reset_postdata();
    
// 投稿がない場合
else :
?>

<div class="no-news">
    <p>現在、NEWSはありません。</p>
</div>

<?php endif; ?>
        
        <!-- Character peeking -->
        <div class="character-peek">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon_pikupikun.png" alt="Pikupikun Character" class="peek-character">
        </div>
    </div>
    
    <!-- トップへスクロールするボタン -->
    <div id="scroll-to-top-button" style="
        position: fixed;
        bottom: 20px;
        right: 20px;
        width: 50px;
        height: 50px;
        background-color: #FFED00;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        cursor: pointer;
        z-index: 1000;
        box-shadow: 0 5px 5px rgba(0,0,0,0.2);
        border: 3px solid #000;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.3s, visibility 0.3s;
    ">
        <div style="
            width: 0;
            height: 0;
            border-left: 15px solid transparent;
            border-right: 15px solid transparent;
            border-bottom: 15px solid #000;
            margin-top: 5px;
            margin-bottom: 2px;
        "></div>
        <span style="font-family: 'Erica One', cursive; font-size: 14px;, margin-bottom: 5px;">TOP</span>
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