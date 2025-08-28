<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8"/>
<meta http-equiv="X-UA-Compatible" content="IE=edge"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/home_style.css" type="text/css">
<script id="applicationScript" src="<?php echo get_stylesheet_directory_uri(); ?>/home_script.js"></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Erica+One&family=Zen+Maru+Gothic:wght@400;500;700&display=swap" rel="stylesheet">
<title>ぴくぴく隊 Official Website HOME</title>
<?php wp_head(); ?>
</head>
<body style="font-family: 'Zen Maru Gothic', sans-serif;">
<?php
/**
 * Template Name: HOME
 * Description: HOMEページのテンプレート
 */

get_header(); // ヘッダーを読み込み
?>

<div id="home-top-container">
	<div id="home-top-logo-container">
		<img id="home-top-logo" 
        src="<?php echo get_template_directory_uri(); ?>/assets/images/abj.png" 
        srcset="<?php echo get_template_directory_uri(); ?>/assets/images/abj.png 1x, 
        <?php echo get_template_directory_uri(); ?>/assets/images/abj@2x.png 2x" alt="ぴくぴく隊ロゴ">
		<span id="home-top-logo-text" style="font-family: 'Erica One', sans-serif;">Official Web Site</span>
	</div>
	<div id="home-top-image-container">
		<img id="home-top-image" 
        src="<?php echo get_template_directory_uri(); ?>/assets/images/aam.png" 
        srcset="<?php echo get_template_directory_uri(); ?>/assets/images/aam.png 1x, 
        <?php echo get_template_directory_uri(); ?>/assets/images/aam@2x.png 2x" alt="ぴくぴく隊トップ画像">
	</div>
</div>

<div class="video-section-container">
  <div id="home-video" class="responsive-video-container"></div>
</div>

<div class="yt-subscriber-container"> 
  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo_youtube.svg" alt="YouTube Logo" class="yt-subscriber-logo">
  <p class="yt-subscriber-title">チャンネル登録者数</p>
  
  <div class="yt-subscriber-current">
    <span class="yt-subscriber-label">現在</span>
    <span class="yt-subscriber-count" id="yt-subscriber-current-count">loading</span>
    <span> 人</span>
  </div>
  
  <div class="yt-subscriber-arrow">↓</div>
  
  <div class="yt-subscriber-target">
    <span class="yt-subscriber-label">目標</span>
    <span class="yt-subscriber-count" id="yt-subscriber-target-count">loading</span>
    <span>人</span>
  </div>
  
  <div class="yt-subscriber-divider"></div>
  
  <!-- YouTube subscriber section modification -->
<div class="yt-subscriber-message-box">
  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon_pikupikun.png" alt="Pikupikun Character" class="yt-subscriber-character">
  <div class="yt-subscriber-message">あと一人だぜ！</div>
</div>
</div>

<div id="info-section-container">
  <div class="info-section-inner">
    <div class="info-section-box">
      <div class="info-sections">
        
        <!-- LIVE Section -->
        <div class="info-section">
          <h2>LIVE</h2>
          <div style="border-bottom: 1px solid #000; margin-bottom: 20px;"></div>
          
          <!-- LIVE Item 1 -->
          <div class="info-item">
            <div style="display: flex; align-items: center; margin-bottom: 5px;">
              <span style="font-size: 14px;">2024.12.24</span>
              <span style="color: red; font-size: 14px; margin-left: 10px; font-weight: bold;">NEW!</span>
            </div>
            <h3>クリスマスライブ</h3>
          </div>
          <div style="border-bottom: 1px solid rgba(0,0,0,0.2); margin-bottom: 15px;"></div>
          
          <!-- LIVE Item 2 -->
          <div class="info-item">
            <div style="display: flex; align-items: center; margin-bottom: 5px;">
              <span style="font-size: 14px;">2024.12.20</span>
            </div>
            <h3>早実ライブ</h3>
          </div>
          <div style="border-bottom: 1px solid rgba(0,0,0,0.2); margin-bottom: 15px;"></div>
          
          <!-- LIVE Item 3 -->
          <div class="info-item">
            <div style="display: flex; align-items: center; margin-bottom: 5px;">
              <span style="font-size: 14px;">2024.12.14</span>
            </div>
            <h3>EMERGENZA JAPAN 2025</h3>
          </div>
        </div>
        
        <!-- NEWS Section -->
        <div class="info-section">
          <h2>NEWS</h2>
          <div style="border-bottom: 1px solid #000; margin-bottom: 20px;"></div>
          
          <!-- NEWS Item 1 -->
          <div class="info-item">
            <div style="display: flex; align-items: center; margin-bottom: 5px;">
              <span style="font-size: 14px;">2024.12.24</span>
              <span style="color: red; font-size: 14px; margin-left: 10px; font-weight: bold;">NEW!</span>
            </div>
            <h3>クリスマスライブ開催決定！</h3>
          </div>
          <div style="border-bottom: 1px solid rgba(0,0,0,0.2); margin-bottom: 15px;"></div>
          
          <!-- NEWS Item 2 -->
          <div class="info-item">
            <div style="display: flex; align-items: center; margin-bottom: 5px;">
              <span style="font-size: 14px;">2024.12.20</span>
            </div>
            <h3>早実ライブ開催決定！</h3>
          </div>
          <div style="border-bottom: 1px solid rgba(0,0,0,0.2); margin-bottom: 15px;"></div>
          
          <!-- NEWS Item 3 -->
          <div class="info-item">
            <div style="display: flex; align-items: center; margin-bottom: 5px;">
              <span style="font-size: 14px;">2024.12.18</span>
            </div>
            <h3>公式HP開設！</h3>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <!-- キャラクターが右からのぞいている部分 -->
  <div class="character-peek">
    <div>
      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon_pikupikun.png" alt="Pikupikun Character" class="peek-character">
    </div>
  </div>
  
  <!-- プリン画像（下部） -->
  <div class="pudding-image">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon_staringPudding.png" alt="Pudding Character" class="pudding">
  </div>
</div>

<?php get_footer(); ?>
<?php wp_footer(); ?>
</body>
</html>