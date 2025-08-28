<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package PikuPikuTai
 */

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8"/>
<meta http-equiv="X-UA-Compatible" content="IE=edge"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/404_style.css" type="text/css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Erica+One&family=Zen+Maru+Gothic:wght@400;500;700&display=swap" rel="stylesheet">
<title>404 - Page Not Found | ぴくぴく隊 Official Website</title>
<?php wp_head(); ?>
</head>
<body style="font-family: 'Zen Maru Gothic', sans-serif;">
<?php get_header(); ?>

<div id="error-container">
    <div class="error-content">
        <h1 class="error-code">404</h1>
        <h2 class="error-title" style="font-family: 'Erica One', sans-serif;">PAGE NOT FOUND</h2>
        
        <div class="error-message-box">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon_pikupikun.png" alt="Pikupikun Character" class="error-character">
            <div class="error-message">
            お探しのページが見つかりません！<br>
            トップページに戻りましょう！
            </div>
        </div>
        
        <a href="<?php echo esc_url(home_url('/')); ?>" class="back-home-btn">
            <span style="font-family: 'Erica One', cursive; letter-spacing: 1px;, font-weight: normal;">HOME</span>
        </a>
    </div>
    
    <!-- �v�����摜�i�����j -->
    <div class="pudding-image">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon_staringPudding.png" alt="Pudding Character" class="pudding">
    </div>
</div>

<?php get_footer(); ?>
<?php wp_footer(); ?>
</body>
</html>