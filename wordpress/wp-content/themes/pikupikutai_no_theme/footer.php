<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8"/>
<meta http-equiv="X-UA-Compatible" content="IE=edge"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Erica+One&family=Zen+Maru+Gothic:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/footer_style.css" type="text/css">
<script id="applicationScript" src="<?php echo get_template_directory_uri(); ?>/header_script.js"></script>
</head>
<body>
<footer id="footer">
    <div class="footer_sectionline">
        <svg class="footer_sectionline_svg" width="100%" height="4" preserveAspectRatio="none">
            <rect id="footer_sectionline_rect" x="0" y="0" width="100%" height="4" fill="rgba(0,0,0,1)"></rect>
        </svg>
    </div>
    
    <div id="footer_container">
        <div class="footer-logo-container">
            <a href="<?php echo home_url('/'); ?>">
                <img id="footer-iconPikupikutai" src="<?php echo get_template_directory_uri(); ?>/assets/images/aba.png" srcset="<?php echo get_template_directory_uri(); ?>/assets/images/aba.png 1x, <?php echo get_template_directory_uri(); ?>/assets/images/aba@2x.png 2x" alt="Pikupikutai">
            </a>
            <div class="footer-subtitle">
                <span style="font-family: 'Erica One', sans-serif;">Official Web Site</span>
            </div>
        </div>
        
        <div class="footer-links-container">
            <div class="footer-links-column">
                <a href="<?php echo home_url('/'); ?>">
                    <div id="footer-link-home" class="footer-link"><span style="font-family: 'Erica One', cursive; font-weight: normal; letter-spacing: 1px;">HOME</span></div>
                </a>
                <a href="<?php echo home_url('/news/'); ?>">
                    <div id="footer-link-news" class="footer-link"><span style="font-family: 'Erica One', cursive; font-weight: normal; letter-spacing: 1px;">NEWS</span></div>
                </a>
                <a href="<?php echo home_url('/live/'); ?>">
                    <div id="footer-link-live" class="footer-link"><span style="font-family: 'Erica One', cursive; font-weight: normal; letter-spacing: 1px;">LIVE</span></div>
                </a>
                <a href="<?php echo home_url('/music/'); ?>">
                    <div id="footer-link-music" class="footer-link"><span style="font-family: 'Erica One', cursive; font-weight: normal; letter-spacing: 1px;">MUSIC</span></div>
                </a>
                <a href="<?php echo home_url('/profile/'); ?>">
                    <div id="footer-link-profile" class="footer-link"><span style="font-family: 'Erica One', cursive; font-weight: normal; letter-spacing: 1px;">PROFILE</span></div>
                </a>
            </div>
            
            <div class="footer-links-column">
                <a href="<?php echo home_url('/photo/'); ?>">
                    <div id="footer-link-photo" class="footer-link"><span style="font-family: 'Erica One', cursive; font-weight: normal; letter-spacing: 1px;">PHOTO</span></div>
                </a>
                <a href="<?php echo home_url('/game/'); ?>">
                    <div id="footer-link-game" class="footer-link"><span style="font-family: 'Erica One', cursive; font-weight: normal; letter-spacing: 1px;">GAME</span></div>
                </a>
                <a href="<?php echo home_url('/store/'); ?>">
                    <div id="footer-link-store" class="footer-link"><span style="font-family: 'Erica One', cursive; font-weight: normal; letter-spacing: 1px;">STORE</span></div>
                </a>
                <a href="<?php echo home_url('/contact/'); ?>">
                    <div id="footer-link-contact" class="footer-link"><span style="font-family: 'Erica One', cursive; font-weight: normal; letter-spacing: 1px;">CONTACT</span></div>
                </a>
            </div>
        </div>
        
        <div id="footer-social-icons-container">
            <div class="footer-social-icon-container">
                <a href="https://www.instagram.com/piku_piku_tai/" target="_blank" rel="noopener noreferrer">
                    <img class="footer-social-icon" src="<?php echo get_template_directory_uri(); ?>/assets/images/aas.png" srcset="<?php echo get_template_directory_uri(); ?>/assets/images/aas.png 1x, <?php echo get_template_directory_uri(); ?>/assets/images/aas@2x.png 2x" alt="Instagram">
                </a>
            </div>
            <div class="footer-social-icon-container">
                <a href="https://www.youtube.com/@piku_piku_tai" target="_blank" rel="noopener noreferrer">
                    <img class="footer-social-icon" src="<?php echo get_template_directory_uri(); ?>/assets/images/aau.png" srcset="<?php echo get_template_directory_uri(); ?>/assets/images/aau.png 1x, <?php echo get_template_directory_uri(); ?>/assets/images/aau@2x.png 2x" alt="YouTube">
                </a>
            </div>
            <div class="footer-social-icon-container">
                <a href="https://x.com/piku_piku_tai" target="_blank" rel="noopener noreferrer">
                    <svg class="footer-social-icon-twitter" viewBox="0 0 42.645 38.862">
                        <path id="footer-social-icon-twitter-path" d="M 31.09922027587891 34.75908279418945 L 7.565966606140137 3.786766290664673 L 11.54601001739502 4.102129936218262 L 34.73294830322266 35.07685470581055 L 31.09922027587891 34.75908279418945 Z M 33.35903549194336 0 L 22.87019920349121 12.37448215484619 L 13.24044227600098 0 L 0 0 L 15.77125835418701 21.21084403991699 L 0.6878151893615723 38.86155700683594 L 7.56562328338623 38.86155700683594 L 19.08652877807617 25.45535087585449 L 29.40409851074219 38.86155700683594 L 42.6445426940918 38.86155700683594 L 25.88179969787598 16.68398857116699 L 40.23718643188477 0 L 33.35903549194336 0 Z">
                        </path>
                    </svg>
                </a>
            </div>
            <div class="footer-social-icon-container">
                <a href="https://www.tiktok.com/@piku_piku_tai" target="_blank" rel="noopener noreferrer">
                    <img class="footer-social-icon" src="<?php echo get_template_directory_uri(); ?>/assets/images/aax.png" srcset="<?php echo get_template_directory_uri(); ?>/assets/images/aax.png 1x, <?php echo get_template_directory_uri(); ?>/assets/images/aax@2x.png 2x" alt="TikTok">
                </a>
            </div>
        </div>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>