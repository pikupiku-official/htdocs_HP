<?php
/**
 * Mokisu Theme Functions
 * モーキステーマの機能関数
 */

// Theme Support
function mokisu_theme_support() {
    // Add theme support for various features
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script'
    ));
    add_theme_support('custom-logo');
    add_theme_support('custom-background');
    add_theme_support('customize-selective-refresh-widgets');
    
    // Add RSS feed support
    add_theme_support('automatic-feed-links');
    
    // Set content width
    if (!isset($content_width)) {
        $content_width = 1200;
    }
}
add_action('after_setup_theme', 'mokisu_theme_support');

// Enqueue Styles and Scripts
function mokisu_enqueue_scripts() {
    // Main stylesheet
    wp_enqueue_style('mokisu-style', get_stylesheet_uri(), array(), '1.0.0');
    
    // Custom animations and effects
    wp_enqueue_style('mokisu-animations', get_template_directory_uri() . '/assets/css/animations.css', array(), '1.0.0');
    
    // Main JavaScript
    wp_enqueue_script('mokisu-main', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), '1.0.0', true);
    
    // GSAP for animations (CDN)
    wp_enqueue_script('gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js', array(), '3.12.2', true);
    
    // Scroll trigger for GSAP
    wp_enqueue_script('gsap-scrolltrigger', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js', array('gsap'), '3.12.2', true);
    
    // Comment reply script
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
    
    // Localize script for AJAX
    wp_localize_script('mokisu-main', 'mokisu_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('mokisu_nonce'),
        'strings' => array(
            'loading' => 'ローディング中...',
            'error' => 'エラーが発生しました',
            'vote_success' => '投票ありがとうございます！',
            'vote_error' => '投票に失敗しました。もう一度お試しください。'
        )
    ));
}
add_action('wp_enqueue_scripts', 'mokisu_enqueue_scripts');

// Register Navigation Menus
function mokisu_register_menus() {
    register_nav_menus(array(
        'primary' => 'プライマリメニュー',
        'footer' => 'フッターメニュー',
        'character' => 'キャラクターメニュー'
    ));
}
add_action('init', 'mokisu_register_menus');

// Register Widget Areas
function mokisu_widgets_init() {
    register_sidebar(array(
        'name'          => 'サイドバー',
        'id'            => 'sidebar-1',
        'description'   => 'メインサイドバーウィジェットエリア',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
    
    register_sidebar(array(
        'name'          => 'フッター',
        'id'            => 'footer-widgets',
        'description'   => 'フッターウィジェットエリア',
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="footer-widget-title">',
        'after_title'   => '</h4>',
    ));
}
add_action('widgets_init', 'mokisu_widgets_init');

// Custom Post Types
function mokisu_custom_post_types() {
    // Character Post Type
    register_post_type('characters', array(
        'labels' => array(
            'name' => 'キャラクター',
            'singular_name' => 'キャラクター',
            'add_new' => '新規追加',
            'add_new_item' => '新しいキャラクターを追加',
            'edit_item' => 'キャラクターを編集',
            'new_item' => '新しいキャラクター',
            'view_item' => 'キャラクターを表示',
            'search_items' => 'キャラクターを検索',
            'not_found' => 'キャラクターが見つかりません',
            'not_found_in_trash' => 'ゴミ箱にキャラクターはありません'
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title', 'editor', 'thumbnail', 'custom-fields'),
        'menu_icon' => 'dashicons-groups',
        'rewrite' => array('slug' => 'character')
    ));
    
    // Gallery Post Type
    register_post_type('gallery', array(
        'labels' => array(
            'name' => 'ギャラリー',
            'singular_name' => 'ギャラリー',
            'add_new' => '新規追加',
            'add_new_item' => '新しいギャラリーを追加',
            'edit_item' => 'ギャラリーを編集',
            'new_item' => '新しいギャラリー',
            'view_item' => 'ギャラリーを表示',
            'search_items' => 'ギャラリーを検索',
            'not_found' => 'ギャラリーが見つかりません',
            'not_found_in_trash' => 'ゴミ箱にギャラリーはありません'
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title', 'editor', 'thumbnail', 'custom-fields'),
        'menu_icon' => 'dashicons-format-gallery',
        'rewrite' => array('slug' => 'gallery')
    ));
}
add_action('init', 'mokisu_custom_post_types');

// Custom Taxonomies
function mokisu_custom_taxonomies() {
    // Character Types taxonomy
    register_taxonomy('character_type', 'characters', array(
        'labels' => array(
            'name' => 'キャラクタータイプ',
            'singular_name' => 'キャラクタータイプ',
            'search_items' => 'キャラクタータイプを検索',
            'all_items' => 'すべてのキャラクタータイプ',
            'edit_item' => 'キャラクタータイプを編集',
            'update_item' => 'キャラクタータイプを更新',
            'add_new_item' => '新しいキャラクタータイプを追加',
            'new_item_name' => '新しいキャラクタータイプ名',
            'menu_name' => 'キャラクタータイプ'
        ),
        'hierarchical' => true,
        'public' => true,
        'rewrite' => array('slug' => 'character-type')
    ));
    
    // Gallery Categories taxonomy
    register_taxonomy('gallery_category', 'gallery', array(
        'labels' => array(
            'name' => 'ギャラリーカテゴリー',
            'singular_name' => 'ギャラリーカテゴリー',
            'search_items' => 'ギャラリーカテゴリーを検索',
            'all_items' => 'すべてのギャラリーカテゴリー',
            'edit_item' => 'ギャラリーカテゴリーを編集',
            'update_item' => 'ギャラリーカテゴリーを更新',
            'add_new_item' => '新しいギャラリーカテゴリーを追加',
            'new_item_name' => '新しいギャラリーカテゴリー名',
            'menu_name' => 'ギャラリーカテゴリー'
        ),
        'hierarchical' => true,
        'public' => true,
        'rewrite' => array('slug' => 'gallery-category')
    ));
}
add_action('init', 'mokisu_custom_taxonomies');

// Custom Image Sizes
function mokisu_image_sizes() {
    add_image_size('character-thumb', 300, 400, true);
    add_image_size('character-full', 600, 800, true);
    add_image_size('gallery-thumb', 250, 250, true);
    add_image_size('hero-image', 1920, 1080, true);
}
add_action('after_setup_theme', 'mokisu_image_sizes');

// AJAX Handler for Character Voting
function mokisu_character_vote() {
    check_ajax_referer('mokisu_nonce', 'nonce');
    
    $character = sanitize_text_field($_POST['character']);
    $current_votes = get_option('mokisu_character_votes', array());
    
    if (!isset($current_votes[$character])) {
        $current_votes[$character] = 0;
    }
    
    $current_votes[$character]++;
    
    update_option('mokisu_character_votes', $current_votes);
    
    wp_send_json_success(array(
        'message' => '投票ありがとうございます！',
        'votes' => $current_votes
    ));
}
add_action('wp_ajax_mokisu_character_vote', 'mokisu_character_vote');
add_action('wp_ajax_nopriv_mokisu_character_vote', 'mokisu_character_vote');

// Get Character Vote Results
function mokisu_get_vote_results() {
    $votes = get_option('mokisu_character_votes', array(
        'sanako' => 247,
        'kou' => 186,
        'misuzu' => 274,
        'momoko' => 251,
        'kanna' => 199,
        'miyo' => 112
    ));
    
    $total = array_sum($votes);
    $percentages = array();
    
    foreach ($votes as $character => $vote_count) {
        $percentages[$character] = $total > 0 ? round(($vote_count / $total) * 100) : 0;
    }
    
    return array('votes' => $votes, 'percentages' => $percentages, 'total' => $total);
}

// Shortcode for Character Poll
function mokisu_character_poll_shortcode($atts) {
    $results = mokisu_get_vote_results();
    
    ob_start();
    ?>
    <div class="character-poll-widget">
        <h3>お気に入りキャラクター投票</h3>
        <div class="poll-results-mini">
            <?php foreach ($results['percentages'] as $character => $percentage) : ?>
                <div class="mini-result-bar">
                    <span class="character-name"><?php echo esc_html(mokisu_get_character_name($character)); ?></span>
                    <div class="mini-bar">
                        <div class="mini-fill" style="width: <?php echo $percentage; ?>%;"></div>
                    </div>
                    <span class="mini-percentage"><?php echo $percentage; ?>%</span>
                </div>
            <?php endforeach; ?>
        </div>
        <p class="total-votes-mini">総投票数: <?php echo $results['total']; ?>票</p>
        <a href="<?php echo esc_url(get_permalink(get_page_by_path('characters'))); ?>" class="btn btn-primary btn-small">
            投票に参加する
        </a>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('character_poll', 'mokisu_character_poll_shortcode');

// Helper function to get character names
function mokisu_get_character_name($character_key) {
    $names = array(
        'sanako' => '舞田沙那子',
        'kou' => '伊織紅',
        'misuzu' => '桔梗美鈴',
        'momoko' => '愛沼桃子',
        'kanna' => '烏丸神無',
        'miyo' => '宮月深依'
    );
    
    return isset($names[$character_key]) ? $names[$character_key] : '';
}

// Add Open Graph meta tags
function mokisu_og_meta_tags() {
    if (is_singular()) {
        global $post;
        $title = get_the_title();
        $description = wp_trim_words(strip_tags(get_the_content()), 30, '...');
        $image = has_post_thumbnail() ? get_the_post_thumbnail_url($post->ID, 'large') : get_template_directory_uri() . '/assets/images/og-default.jpg';
        $url = get_permalink();
        
        echo '<meta property="og:title" content="' . esc_attr($title) . '">' . "\n";
        echo '<meta property="og:description" content="' . esc_attr($description) . '">' . "\n";
        echo '<meta property="og:image" content="' . esc_url($image) . '">' . "\n";
        echo '<meta property="og:url" content="' . esc_url($url) . '">' . "\n";
        echo '<meta property="og:type" content="article">' . "\n";
    }
}
add_action('wp_head', 'mokisu_og_meta_tags');

// Custom Excerpt Length
function mokisu_excerpt_length($length) {
    return 40;
}
add_filter('excerpt_length', 'mokisu_excerpt_length', 999);

// Custom Excerpt More
function mokisu_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'mokisu_excerpt_more');

// Add Schema.org structured data
function mokisu_schema_markup() {
    if (is_front_page()) {
        $schema = array(
            "@context" => "http://schema.org",
            "@type" => "VideoGame",
            "name" => "モーキス",
            "description" => "1999年、終わりゆく世界で6人の少女と生きる喜びを模索する恋愛シミュレーションゲーム",
            "genre" => "Romance Simulation",
            "url" => home_url(),
            "gameLocation" => "Online",
            "operatingSystem" => "Windows, macOS, Nintendo Switch, iOS, Android",
            "applicationCategory" => "Game"
        );
        
        echo '<script type="application/ld+json">' . json_encode($schema) . '</script>' . "\n";
    }
}
add_action('wp_head', 'mokisu_schema_markup');

// Security enhancements
function mokisu_security_headers() {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('X-XSS-Protection: 1; mode=block');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}
add_action('send_headers', 'mokisu_security_headers');

// Remove version number from scripts and styles
function mokisu_remove_version_strings($src) {
    if (strpos($src, 'ver=')) {
        $src = remove_query_arg('ver', $src);
    }
    return $src;
}
add_filter('style_loader_src', 'mokisu_remove_version_strings', 9999);
add_filter('script_loader_src', 'mokisu_remove_version_strings', 9999);

// Custom login page styling
function mokisu_login_styles() {
    wp_enqueue_style('mokisu-login', get_template_directory_uri() . '/assets/css/login.css');
}
add_action('login_enqueue_scripts', 'mokisu_login_styles');

// Custom admin footer text
function mokisu_admin_footer_text() {
    echo 'モーキス公式サイト管理画面 | Powered by WordPress';
}
add_filter('admin_footer_text', 'mokisu_admin_footer_text');

// Add custom fields support for pages
function mokisu_add_custom_fields() {
    add_meta_box(
        'mokisu_page_settings',
        'ページ設定',
        'mokisu_page_settings_callback',
        'page',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'mokisu_add_custom_fields');

function mokisu_page_settings_callback($post) {
    wp_nonce_field('mokisu_page_settings', 'mokisu_page_settings_nonce');
    
    $hero_image = get_post_meta($post->ID, '_mokisu_hero_image', true);
    $hide_header = get_post_meta($post->ID, '_mokisu_hide_header', true);
    $custom_css = get_post_meta($post->ID, '_mokisu_custom_css', true);
    
    echo '<table class="form-table">';
    echo '<tr><th><label for="mokisu_hero_image">ヒーロー画像URL</label></th>';
    echo '<td><input type="url" id="mokisu_hero_image" name="mokisu_hero_image" value="' . esc_attr($hero_image) . '" size="50" /></td></tr>';
    echo '<tr><th><label for="mokisu_hide_header">ヘッダーを隠す</label></th>';
    echo '<td><input type="checkbox" id="mokisu_hide_header" name="mokisu_hide_header" value="1" ' . checked(1, $hide_header, false) . ' /></td></tr>';
    echo '<tr><th><label for="mokisu_custom_css">カスタムCSS</label></th>';
    echo '<td><textarea id="mokisu_custom_css" name="mokisu_custom_css" rows="10" cols="50">' . esc_textarea($custom_css) . '</textarea></td></tr>';
    echo '</table>';
}

function mokisu_save_page_settings($post_id) {
    if (!isset($_POST['mokisu_page_settings_nonce']) || !wp_verify_nonce($_POST['mokisu_page_settings_nonce'], 'mokisu_page_settings')) {
        return;
    }
    
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    
    if (isset($_POST['mokisu_hero_image'])) {
        update_post_meta($post_id, '_mokisu_hero_image', sanitize_url($_POST['mokisu_hero_image']));
    }
    
    if (isset($_POST['mokisu_hide_header'])) {
        update_post_meta($post_id, '_mokisu_hide_header', 1);
    } else {
        delete_post_meta($post_id, '_mokisu_hide_header');
    }
    
    if (isset($_POST['mokisu_custom_css'])) {
        update_post_meta($post_id, '_mokisu_custom_css', wp_strip_all_tags($_POST['mokisu_custom_css']));
    }
}
add_action('save_post', 'mokisu_save_page_settings');

// Add custom CSS to head if specified
function mokisu_custom_page_css() {
    if (is_page()) {
        global $post;
        $custom_css = get_post_meta($post->ID, '_mokisu_custom_css', true);
        if (!empty($custom_css)) {
            echo '<style type="text/css">' . $custom_css . '</style>';
        }
    }
}
add_action('wp_head', 'mokisu_custom_page_css');

?>