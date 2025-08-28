<?php
/**
 * Template Name: Single Game
 * Template Post Type: GAME
 * 
 * 個別ゲームページ用テンプレート
 */

get_header(); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Erica+One&family=Zen+Maru+Gothic:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/game-page.css" type="text/css">
</head>
<body>
    <div id="primary" class="content-area">
    <main id="main" class="site-main">
        <?php
        while ( have_posts() ) :
            the_post();
        ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <header class="entry-header">
                    <h1 class="entry-title"><?php the_title(); ?></h1>
                </header>

                <div class="entry-content">
                    <?php the_content(); ?>
                    
                    <!-- ゲームUI コンテナ -->
                    <div id="game-container" class="game-container">
                        <!-- PC版レイアウト用ラッパー -->
                        <div class="game-layout">
                            <!-- 左ボタン領域 -->
                            <div class="left-controls">
                                <button id="menu-btn" class="control-btn menu-btn" aria-label="メニューを開く">
                                    <span class="btn-icon">?</span>
                                    <span class="btn-text">Menu</span>
                                </button>
                                <button id="reset-btn" class="control-btn reset-btn" aria-label="ゲームをリセット">
                                    <span class="btn-icon">?</span>
                                    <span class="btn-text">Reset</span>
                                </button>
                            </div>

                            <!-- 画面領域 -->
                            <div class="screen-area">
                                <div class="game-screen">
                                    <iframe id="game-frame" src="<?php echo get_template_directory_uri(); ?>/games/<?php echo get_post_field('post_name'); ?>/index.html" frameborder="0"></iframe>
                                </div>
                                <div class="game-info">
                                    <span class="stage-info">STAGE: <span id="current-stage">-</span></span>
                                    <span class="bgm-info">BGM: <span id="current-bgm">-</span></span>
                                </div>
                            </div>

                            <!-- 右ボタン領域（十字キー） -->
                            <div class="right-controls">
                                <div class="dpad-container">
                                    <button class="dpad-btn dpad-up" data-direction="up" aria-label="上">▲</button>
                                    <div class="dpad-horizontal">
                                        <button class="dpad-btn dpad-left" data-direction="left" aria-label="左">?</button>
                                        <button class="dpad-btn dpad-right" data-direction="right" aria-label="右">?</button>
                                    </div>
                                    <button class="dpad-btn dpad-down" data-direction="down" aria-label="下">▼</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- メニューダイアログ -->
                    <dialog id="menu-dialog" class="menu-dialog" role="dialog" aria-modal="true" aria-labelledby="menu-title">
                        <div class="dialog-content">
                            <!-- Menu_1.htmlの内容がここに動的に読み込まれる -->
                        </div>
                    </dialog>

                    <!-- トースト通知 -->
                    <div id="toast" class="toast" role="alert" aria-live="polite"></div>
                </div>
            </article>
        <?php
        endwhile;
        ?>
    </main>
    </div>
<script src="<?php echo get_stylesheet_directory_uri(); ?>/game-page.js"></script>
</body>
<?php
// スタイルとスクリプトのエンキュー
function enqueue_game_assets() {
    if ( is_singular( 'game' ) ) {
        wp_enqueue_style( 'game-page-style', get_template_directory_uri() . 'game-page.css', array(), '1.0.0' );
        wp_enqueue_script( 'game-page-script', get_template_directory_uri() . 'game-page.js', array(), '1.0.0', true );
        
        // ゲーム固有のデータをJSに渡す
        wp_localize_script( 'game-page-script', 'gameData', array(
            'gameSlug' => get_post_field( 'post_name' ),
            'templateUrl' => get_template_directory_uri()
        ) );
    }
}
add_action( 'wp_enqueue_scripts', 'enqueue_game_assets' );

get_footer();
?>