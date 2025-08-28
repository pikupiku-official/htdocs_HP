<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="恋愛シミュレーションゲーム「モーキス」公式サイト - 1999年、終わりゆく世界で6人の少女と生きる喜びを模索する">
    <meta name="keywords" content="モーキス,恋愛ゲーム,ビジュアルノベル,1999年,世紀末,美少女ゲーム">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="<?php wp_title('|', true, 'right'); ?>">
    <meta property="og:description" content="1999年、終わりゆく世界で6人の少女と生きる喜びを模索する恋愛シミュレーションゲーム">
    <meta property="og:image" content="<?php echo get_template_directory_uri(); ?>/assets/images/og-image.jpg">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo home_url(); ?>">
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php wp_title('|', true, 'right'); ?>">
    <meta name="twitter:description" content="1999年、終わりゆく世界で6人の少女と生きる喜びを模索する恋愛シミュレーションゲーム">
    <meta name="twitter:image" content="<?php echo get_template_directory_uri(); ?>/assets/images/twitter-card.jpg">
    
    <link rel="icon" type="image/x-icon" href="<?php echo get_template_directory_uri(); ?>/assets/images/favicon.ico">
    <link rel="apple-touch-icon" href="<?php echo get_template_directory_uri(); ?>/assets/images/apple-touch-icon.png">
    
    <!-- Preload Critical Resources -->
    <link rel="preload" href="<?php echo get_template_directory_uri(); ?>/assets/fonts/japanese-font.woff2" as="font" type="font/woff2" crossorigin>
    
    <?php wp_head(); ?>
    
    <!-- Time-based Background Script -->
    <script>
        // Set time-based body class
        (function() {
            const hour = new Date().getHours();
            let timeClass = 'day';
            
            if (hour >= 6 && hour < 12) timeClass = 'morning';
            else if (hour >= 12 && hour < 17) timeClass = 'day';
            else if (hour >= 17 && hour < 21) timeClass = 'evening';
            else timeClass = 'night';
            
            document.documentElement.classList.add(timeClass);
        })();
    </script>
</head>

<body <?php body_class(); ?>>

<!-- Loading Screen -->
<div class="loading" id="loading">
    <div class="spinner"></div>
</div>

<!-- Background Music Control -->
<div class="bgm-control" id="bgm-control">
    <button type="button" id="bgm-toggle" class="bgm-toggle" title="BGM のオン/オフ">
        <span class="bgm-icon">♪</span>
    </button>
    <audio id="bgm" loop preload="metadata">
        <source src="<?php echo get_template_directory_uri(); ?>/assets/audio/bgm.mp3" type="audio/mpeg">
        <source src="<?php echo get_template_directory_uri(); ?>/assets/audio/bgm.ogg" type="audio/ogg">
    </audio>
</div>

<div id="page" class="site">
    
    <header class="site-header" id="site-header">
        <div class="header-container">
            <div class="site-branding">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo" rel="home">
                    <?php bloginfo('name'); ?>
                </a>
            </div>

            <nav class="main-navigation" id="main-navigation" role="navigation" aria-label="メインメニュー">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'menu_id' => 'primary-menu',
                    'menu_class' => 'nav-menu',
                    'container' => false,
                    'fallback_cb' => 'mokisu_fallback_menu'
                ));
                ?>
            </nav>

            <button class="mobile-menu-toggle" id="mobile-menu-toggle" aria-controls="main-navigation" aria-expanded="false">
                <span class="screen-reader-text">メニュー</span>
                <span class="hamburger"></span>
            </button>
        </div>
    </header>

<?php
/**
 * Fallback menu function
 */
function mokisu_fallback_menu() {
    echo '<ul id="primary-menu" class="nav-menu">';
    echo '<li><a href="' . home_url('/') . '">ホーム</a></li>';
    echo '<li><a href="' . home_url('/story/') . '">ストーリー</a></li>';
    echo '<li><a href="' . home_url('/characters/') . '">キャラクター</a></li>';
    echo '<li><a href="' . home_url('/system/') . '">ゲームシステム</a></li>';
    echo '<li><a href="' . home_url('/gallery/') . '">ギャラリー</a></li>';
    echo '<li><a href="' . home_url('/news/') . '">ニュース</a></li>';
    echo '<li><a href="' . home_url('/purchase/') . '">購入</a></li>';
    echo '<li><a href="' . home_url('/support/') . '">サポート</a></li>';
    echo '</ul>';
}
?>