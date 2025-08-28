<?php
/**
 * Template Name: GAME
 * 固定ページ「GAME」専用テンプレート
 * スラッグ: game
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Erica+One&family=Zen+Maru+Gothic:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/game-list.css" type="text/css">
    <title><?php the_title(); ?> - <?php bloginfo('name'); ?></title>
    <?php wp_head(); ?>
</head>
<body style="font-family: 'Zen Maru Gothic', sans-serif;">
<?php get_header(); ?>

<main id="game-main">
    <!-- ページタイトル -->
    <div class="game-title-container">
        <h1 class="game-title">GAME</h1>
        <p class="game-subtitle">ぴくぴく隊のオリジナルゲーム集</p>
    </div>

    <!-- ゲーム一覧 -->
    <div class="game-list-container">
        <div class="game-grid">
            <?php
            // カテゴリー「GAME」の投稿を取得
            $args = array(
                'category_name' => 'game', // カテゴリースラッグ
                'posts_per_page' => 100,   // 最大100件
                'orderby' => 'date',       // 日付順
                'order' => 'DESC'          // 新しい順
            );
            
            $game_query = new WP_Query($args);
            
            if ($game_query->have_posts()) :
                while ($game_query->have_posts()) : $game_query->the_post();
                    // アイキャッチ画像のURL取得
                    $thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'large');
                    if (!$thumbnail_url) {
                        // デフォルト画像を設定
                        $thumbnail_url = get_template_directory_uri() . '/assets/images/default-game.png';
                    }
                    
                    // 抜粋テキストの取得
                    $excerpt = get_the_excerpt();
                    if (empty($excerpt)) {
                        $excerpt = 'このゲームの説明はありません。';
                    }
            ?>
                <div class="game-card" data-game-id="<?php the_ID(); ?>">
                    <!-- アイキャッチ画像 -->
                    <div class="game-thumbnail" 
                         data-action="open-modal"
                         data-title="<?php echo esc_attr(get_the_title()); ?>"
                         data-excerpt="<?php echo esc_attr($excerpt); ?>"
                         data-url="<?php echo esc_url(get_permalink()); ?>">
                        <img src="<?php echo esc_url($thumbnail_url); ?>" 
                             alt="<?php echo esc_attr(get_the_title()); ?>" 
                             loading="lazy">
                        <div class="game-thumbnail-overlay">
                            <span>詳細を見る</span>
                        </div>
                    </div>
                    
                    <!-- ゲームタイトル -->
                    <h2 class="game-card-title"><?php the_title(); ?></h2>
                    
                    <!-- ボタン領域 -->
                    <div class="game-buttons">
                        <button class="game-btn game-btn-detail" 
                                data-action="open-modal"
                                data-title="<?php echo esc_attr(get_the_title()); ?>"
                                data-excerpt="<?php echo esc_attr($excerpt); ?>"
                                data-url="<?php echo esc_url(get_permalink()); ?>">
                            詳細
                        </button>
                        <a href="<?php the_permalink(); ?>" class="game-btn game-btn-play">
                            遊ぶ
                        </a>
                    </div>
                </div>
            <?php
                endwhile;
                wp_reset_postdata();
            else :
            ?>
                <div class="no-games-message">
                    <p>現在、ゲームはありません。</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<!-- モーダル -->
<div id="gameModal" class="game-modal" role="dialog" aria-modal="true" aria-hidden="true">
    <div class="game-modal-overlay" data-action="close-modal"></div>
    <div class="game-modal-content">
        <button class="game-modal-close" data-action="close-modal" aria-label="閉じる">&times;</button>
        <h2 class="game-modal-title" id="modalTitle"></h2>
        <div class="game-modal-body" id="modalBody"></div>
        <div class="game-modal-buttons">
            <button class="game-btn game-btn-back" data-action="close-modal">戻る</button>
            <a href="#" class="game-btn game-btn-play" id="modalPlayBtn">遊ぶ</a>
        </div>
    </div>
</div>

<?php get_footer(); ?>

<script src="<?php echo get_stylesheet_directory_uri(); ?>/game-list.js"></script>
<?php wp_footer(); ?>
</body>
</html>