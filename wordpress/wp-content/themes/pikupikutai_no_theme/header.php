<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Erica+One&family=Zen+Maru+Gothic:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/header_style.css" type="text/css">
    <script id="applicationScript" src="<?php echo get_stylesheet_directory_uri(); ?>/header_script.js"></script>
</head>
<body>
    <div id="header_container">
        
        <a href="<?php echo home_url('/'); ?>">
            <img id="iconPikupikutai" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/icon_pikupikutai.png" srcset="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/icon_pikupikutai.png 1x, <?php echo get_stylesheet_directory_uri(); ?>/assets/images/icon_pikupikutai@2x.png 2x" alt="Pikupikutai">
        </a>
                
        <div class="header-links-container">
            <div id="header-link-home" class="header-link">
                <a href="<?php echo home_url('/'); ?>">
                    <span style="font-family: 'Erica One', cursive; letter-spacing: 1px;">HOME</span>
                </a>
            </div>
            <div id="header-link-live" class="header-link">
                <a href="<?php echo home_url('/live/'); ?>">
                    <span style="font-family: 'Erica One', cursive; letter-spacing: 1px;">LIVE</span>
                </a>
            </div>
            <div id="header-link-music" class="header-link">
                <a href="<?php echo home_url('/music/'); ?>">
                    <span style="font-family: 'Erica One', cursive; letter-spacing: 1px;">MUSIC</span>
                </a>
            </div>
            <div id="header-link-photo" class="header-link">
                <a href="<?php echo home_url('/photo/'); ?>">
                    <span style="font-family: 'Erica One', cursive; letter-spacing: 1px;">PHOTO</span>
                </a>
            </div>
            <div id="header-link-game" class="header-link">
                <a href="<?php echo home_url('/game/'); ?>">
                    <span style="font-family: 'Erica One', cursive; letter-spacing: 1px;">GAME</span>
                </a>
            </div>
            <div id="header-link-contact" class="header-link">
                <a href="<?php echo home_url('/contact/'); ?>">
                    <span style="font-family: 'Erica One', cursive; letter-spacing: 1px;">CONTACT</span>
                </a>
            </div>
        </div>

        <div id="social-icons-container">
            <div id="social-icon-container">
                <a href="https://www.instagram.com/piku_piku_tai/" target="_blank" rel="noopener noreferrer">
                    <img id="social-icon" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/icon_instagram.png" srcset="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/icon_instagram.png 1x, <?php echo get_stylesheet_directory_uri(); ?>/assets/images/icon_instagram@2x.png 2x" alt="Instagram">
                </a>
            </div>
            <div id="social-icon-container">
                <a href="https://www.youtube.com/@piku_piku_tai" target="_blank" rel="noopener noreferrer">
                    <img id="social-icon" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/afg.png" srcset="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/afg.png 1x, <?php echo get_stylesheet_directory_uri(); ?>/assets/images/afg@2x.png 2x" alt="YouTube">
                </a>
            </div>
            <div id="social-icon-container">
                <a href="https://x.com/piku_piku_tai" target="_blank" rel="noopener noreferrer">
                    <svg class="social-icon-twitter" viewBox="0 0 34.118 31.091">
                        <path id="social-icon-twitter-path" d="M 24.88076972961426 27.80882453918457 L 6.053112506866455 3.029582738876343 L 9.237325668334961 3.281887769699097 L 27.78791618347168 28.06305694580078 L 24.88076972961426 27.80882453918457 Z M 26.68872451782227 0 L 18.29718399047852 9.900140762329102 L 10.59294700622559 0 L 0 0 L 12.61771392822266 16.96962547302246 L 0.5502830147743225 31.09098815917969 L 6.05283784866333 31.09098815917969 L 15.27007865905762 20.36542129516602 L 23.52459716796875 31.09098815917969 L 34.11754608154297 31.09098815917969 L 20.70660018920898 13.34793853759766 L 32.19155502319336 0 L 26.68872451782227 0 Z">
                        </path>
                    </svg>
                </a>
            </div>
            <div id="social-icon-container">
                <a href="https://www.tiktok.com/@piku_piku_tai" target="_blank" rel="noopener noreferrer">
                    <img id="social-icon" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/afj.png" srcset="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/afj.png 1x, <?php echo get_stylesheet_directory_uri(); ?>/assets/images/afj@2x.png 2x" alt="TikTok">
                </a>
            </div>
        </div>
            
        <div id="hamburger-menu" class="mobile-menu">
            <svg class="hamburger-line-top">
                <rect id="hamburger-rect-top" rx="3" ry="3" x="0" y="0" width="36" height="4"></rect>
            </svg>
            <svg class="hamburger-line-middle">
                <rect id="hamburger-rect-middle" rx="3" ry="3" x="0" y="0" width="36" height="4"></rect>
            </svg>
            <svg class="hamburger-line-bottom">
                <rect id="hamburger-rect-bottom" rx="3" ry="3" x="0" y="0" width="36" height="4"></rect>
            </svg>
        </div>
        
        <!-- スライドメニュー -->
        <div id="slide-menu" class="slide-menu">
            <div class="slide-menu-header">
                <img class="slide-menu-logo" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/icon_pikupikutai.png" srcset="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/icon_pikupikutai.png 1x, <?php echo get_stylesheet_directory_uri(); ?>/assets/images/icon_pikupikutai@2x.png 2x" alt="Pikupikutai">
                <div id="close-menu" class="close-menu">x</div>
            </div>
            <div class="slide-menu-links">
                <a href="<?php echo home_url('/'); ?>">
                    <div id="mobile-link-home" class="mobile-link" style="font-family: 'Erica One', cursive; letter-spacing: 1px;">HOME</div>
                </a>
                <a href="<?php echo home_url('/live/'); ?>">
                    <div id="mobile-link-live" class="mobile-link" style="font-family: 'Erica One', cursive; letter-spacing: 1px;">LIVE</div>
                </a>
                <a href="<?php echo home_url('/music/'); ?>">
                    <div id="mobile-link-music" class="mobile-link" style="font-family: 'Erica One', cursive; letter-spacing: 1px;">MUSIC</div>
                </a>
                <a href="<?php echo home_url('/photo/'); ?>">
                    <div id="mobile-link-photo" class="mobile-link" style="font-family: 'Erica One', cursive; letter-spacing: 1px;">PHOTO</div>
                </a>
                <a href="<?php echo home_url('/game/'); ?>">
                    <div id="mobile-link-game" class="mobile-link" style="font-family: 'Erica One', cursive; letter-spacing: 1px;">GAME</div>
                </a>
                <a href="<?php echo home_url('/contact/'); ?>">
                    <div id="mobile-link-contact" class="mobile-link" style="font-family: 'Erica One', cursive; letter-spacing: 1px;">CONTACT</div>
                </a>
            </div>
            <div id="social-icons-container">
                <div id="social-icon-container">
                    <a href="https://www.instagram.com/piku_piku_tai/" target="_blank" rel="noopener noreferrer">
                        <img id="social-icon" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/icon_instagram.png" srcset="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/icon_instagram.png 1x, <?php echo get_stylesheet_directory_uri(); ?>/assets/images/icon_instagram@2x.png 2x" alt="Instagram">
                    </a>
                </div>
                <div id="social-icon-container">
                    <a href="https://www.youtube.com/@piku_piku_tai" target="_blank" rel="noopener noreferrer">
                        <img id="social-icon" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/afg.png" srcset="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/afg.png 1x, <?php echo get_stylesheet_directory_uri(); ?>/assets/images/afg@2x.png 2x" alt="YouTube">
                    </a>
                </div>
                <div id="social-icon-container">
                    <a href="https://x.com/piku_piku_tai" target="_blank" rel="noopener noreferrer">
                        <svg class="social-icon-twitter" viewBox="0 0 34.118 31.091">
                            <path id="social-icon-twitter-path" d="M 24.88076972961426 27.80882453918457 L 6.053112506866455 3.029582738876343 L 9.237325668334961 3.281887769699097 L 27.78791618347168 28.06305694580078 L 24.88076972961426 27.80882453918457 Z M 26.68872451782227 0 L 18.29718399047852 9.900140762329102 L 10.59294700622559 0 L 0 0 L 12.61771392822266 16.96962547302246 L 0.5502830147743225 31.09098815917969 L 6.05283784866333 31.09098815917969 L 15.27007865905762 20.36542129516602 L 23.52459716796875 31.09098815917969 L 34.11754608154297 31.09098815917969 L 20.70660018920898 13.34793853759766 L 32.19155502319336 0 L 26.68872451782227 0 Z">
                            </path>
                        </svg>
                    </a>
                </div>
                <div id="social-icon-container">
                    <a href="https://www.tiktok.com/@piku_piku_tai" target="_blank" rel="noopener noreferrer">
                        <img id="social-icon" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/afj.png" srcset="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/afj.png 1x, <?php echo get_stylesheet_directory_uri(); ?>/assets/images/afj@2x.png 2x" alt="TikTok">
                    </a>
                </div>
            </div>
        </div>
        
        <!-- オーバーレイ -->
        <div id="menu-overlay" class="menu-overlay"></div>

    </div>
    <div class="header_sectionline_container">
        <svg class="header_sectionline_svg" width="100%" height="4" preserveAspectRatio="none">
            <rect id="header_sectionline_rect" x="0" y="0" width="100%" height="4"></rect>
        </svg>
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
        <span style="font-family: 'Erica One', cursive; font-size: 14px; margin-bottom: 5px;">TOP</span>
    </div>