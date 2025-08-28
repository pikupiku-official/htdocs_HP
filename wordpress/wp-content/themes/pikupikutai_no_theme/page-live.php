<?php
/**
 * Template Name: LIVE一覧ページ
 * Description: LIVEカテゴリーの記事一覧を表示するテンプレート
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
        
        /* LIVE SCHEDULEセクション */
        .live-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .live-title {
            font-family: 'Erica One', sans-serif;
            font-weight: normal;
            font-size: 48px;
            letter-spacing: 2px;
        }
        
        .live-grid {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .live-item {
            width: calc(33.333% - 40px);
            background-color: #fff;
            border: 3px solid #000;
            overflow: hidden;
            position: relative;
            aspect-ratio: 1/1;
            max-width: 220px;
        }
        
        .live-link {
            text-decoration: none;
            color: inherit;
            display: block;
        }
        
        .live-thumbnail {
            max-width: 100%;
            height: auto;
            display: block;
        }
        
        .live-dates {
            text-align: center;
            margin-bottom: 60px;
        }
        
        .event-date {
            font-family: 'Erica One', sans-serif;
            font-size: 24px;
            margin: 10px 0;
            color: #000;
        }
        
        /* LIVE ARCHIVEセクション */
        .archive-header {
            text-align: center;
            margin-bottom: 40px;
            margin-top: 60px;
        }
        
        .archive-grid {
            margin-bottom: 50px;
        }
        
        /* More Linkスタイル */
        .and-more-container {
            text-align: center;
            margin-top: 20px;
            margin-bottom: 20px;
        }
        
        .and-more-link {
            text-decoration: none;
            display: inline-block;
        }
        
        .and-more-text {
            font-family: 'Erica One', sans-serif;
            font-size: 24px;
            color: #000;
            letter-spacing: 1px;
        }
        
        /* キャラクターのぞき見 */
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
        
        /* Responsive design */
        @media screen and (max-width: 1200px) {
            .content-container {
                width: 90%;
                padding: 50px 3%;
            }
        }
        
        @media screen and (max-width: 992px) {
            .live-title {
                font-size: 42px;
            }
            
            .character-peek {
                right: -20px;
            }
            
            .peek-character {
                width: 70px;
            }
            
            .live-item {
                width: 220px;
            }
        }
        
        @media screen and (max-width: 768px) {
            .content-container {
                width: 94%;
                padding: 30px 3%;
            }
            
            .live-title {
                font-size: 36px;
            }
            
            .character-peek {
                display: none;
            }
            
            .live-item {
                width: 200px;
            }
            
            .event-date {
                font-size: 20px;
            }
        }
        
        @media screen and (max-width: 480px) {
            .content-container {
                width: 96%;
                padding: 20px 2%;
            }
            
            .live-title {
                font-size: 30px;
            }
            
            .live-item {
                width: 160px;
            }
            
            .and-more-text {
                font-size: 20px;
            }
            
            .event-date {
                font-size: 18px;
            }
        }
    </style>
</head>
<body>
    <div class="content-container">
        <!-- LIVE SCHEDULE SECTION -->
        <div class="live-header">
            <h1 class="live-title">LIVE SCHEDULE</h1>
        </div>
        
        <div class="live-grid">
            <?php
            // Get upcoming live events (posts with category 'live' and future dates)
            $args = array(
                'post_type' => 'post',
                'posts_per_page' => 6,
                'category_name' => 'live',
                'meta_key' => 'event_date', // イベント日用のカスタムフィールド
                'orderby' => 'meta_value',
                'order' => 'ASC',
                'meta_query' => array(
                    array(
                        'key' => 'event_date',
                        'value' => date('Ymd'),
                        'compare' => '>=',
                        'type' => 'DATE'
                    )
                )
            );
            
            $upcoming_lives = new WP_Query($args);
            
            if ($upcoming_lives->have_posts()) :
                while ($upcoming_lives->have_posts()) : $upcoming_lives->the_post();
                    // イベント日を取得（YYYY.MM.DD形式）
                    $event_date = get_post_meta(get_the_ID(), 'event_date', true);
                    $formatted_date = date('Y.m.d', strtotime($event_date));
            ?>
                <div class="live-item">
                    <a href="<?php the_permalink(); ?>" class="live-link">
                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('medium', array('class' => 'live-thumbnail')); ?>
                        <?php endif; ?>
                    </a>
                </div>
            <?php 
                endwhile;
                wp_reset_postdata();
            else : 
            ?>
                <p style="text-align: center; width: 100%;">Coming soon...</p>
            <?php endif; ?>
        </div>
        
        <!-- 直近のイベント日を表示 -->
        <div class="live-dates">
            <?php 
            if ($upcoming_lives->have_posts()) {
                $upcoming_lives->rewind_posts();
                $event_dates = array();
                
                while ($upcoming_lives->have_posts()) {
                    $upcoming_lives->the_post();
                    $event_date = get_post_meta(get_the_ID(), 'event_date', true);
                    if ($event_date) {
                        $formatted_date = date('Y年m月d日', strtotime($event_date));
                        $event_dates[] = $formatted_date;
                    }
                }
                
                // 最初の2つの日付のみ表示
                $dates_to_show = array_slice($event_dates, 0, 2);
                foreach ($dates_to_show as $date) {
                    echo '<div class="event-date">' . $date . '</div>';
                }
                
                wp_reset_postdata();
            }
            ?>
        </div>
        
        <!-- LIVE ARCHIVE SECTION -->
        <div class="archive-header">
            <h1 class="live-title">LIVE ARCHIVE</h1>
        </div>
        
        <div class="live-grid archive-grid">
            <?php
            // 過去のライブイベントを取得
            $args = array(
                'post_type' => 'post',
                'posts_per_page' => 6,
                'category_name' => 'live',
                'meta_key' => 'event_date',
                'orderby' => 'meta_value',
                'order' => 'DESC',
                'meta_query' => array(
                    array(
                        'key' => 'event_date',
                        'value' => date('Ymd'),
                        'compare' => '<',
                        'type' => 'DATE'
                    )
                )
            );
            
            $past_lives = new WP_Query($args);
            
            if ($past_lives->have_posts()) :
                while ($past_lives->have_posts()) : $past_lives->the_post();
            ?>
                <div class="live-item">
                    <a href="<?php the_permalink(); ?>" class="live-link">
                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('medium', array('class' => 'live-thumbnail')); ?>
                        <?php endif; ?>
                    </a>
                </div>
            <?php 
                endwhile;
                wp_reset_postdata(); 
            else :
            ?>
                <p style="text-align: center; width: 100%;">過去のライブはありません。</p>
            <?php endif; ?>
        </div>
        
        <!-- MORE LINK -->
        <div class="and-more-container">
            <a href="<?php echo esc_url(get_category_link(get_cat_ID('live'))); ?>" class="and-more-link">
                <span class="and-more-text">AND MORE</span>
            </a>
        </div>
        
        <!-- キャラクター覗き見 -->
        <div class="character-peek">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon_pikupikun.png" alt="Pikupikun Character" class="peek-character">
        </div>
    </div>

</body>
</html>

<?php
get_footer(); // フッターを読み込み
?>