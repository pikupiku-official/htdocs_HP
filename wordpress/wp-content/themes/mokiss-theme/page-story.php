<?php
/**
 * Template for Story Page
 * ストーリーページ
 */

get_header(); ?>

<main class="site-content">
    <section class="story-hero">
        <div class="story-hero-bg">
            <div class="parallax-bg" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/story-hero-bg.jpg');"></div>
            <div class="hero-overlay"></div>
        </div>
        <div class="container">
            <div class="story-hero-content fade-in">
                <h1 class="story-title">Story</h1>
                <p class="story-tagline">1999年、終わりゆく世界で6人の少女と生きる喜びを模索する</p>
            </div>
        </div>
    </section>

    <!-- Timeline Navigation -->
    <section class="story-timeline-nav">
        <div class="container">
            <nav class="timeline-nav">
                <a href="#prologue" class="timeline-item active" data-section="prologue">
                    <span class="timeline-year">1999</span>
                    <span class="timeline-title">プロローグ</span>
                </a>
                <a href="#setting" class="timeline-item" data-section="setting">
                    <span class="timeline-year">世紀末</span>
                    <span class="timeline-title">世界設定</span>
                </a>
                <a href="#characters-story" class="timeline-item" data-section="characters-story">
                    <span class="timeline-year">出会い</span>
                    <span class="timeline-title">キャラクター</span>
                </a>
                <a href="#themes" class="timeline-item" data-section="themes">
                    <span class="timeline-year">成長</span>
                    <span class="timeline-title">テーマ</span>
                </a>
            </nav>
        </div>
    </section>

    <!-- Story Content Sections -->
    <div class="story-content-wrapper">
        
        <!-- Prologue Section -->
        <section id="prologue" class="story-section section-padding">
            <div class="container">
                <div class="story-content-grid">
                    <div class="story-text fade-in">
                        <h2 class="section-title">プロローグ - 1999年の記憶</h2>
                        <div class="story-paragraph">
                            <p>
                                1999年、世紀末。コンピューターの2000年問題やノストラダムスの大予言により、
                                世界の終わりが囁かれていた時代。そんな不安な空気が漂う中、
                                ひとりの少年が新しい学校に転校してきた。
                            </p>
                        </div>
                        <div class="story-paragraph">
                            <p>
                                恋愛に対して不器用で、人との関わりを避けがちな主人公。
                                彼にとって学校は、ただ時間を過ごすだけの場所でしかなかった。
                                しかし、この学校で出会う6人の少女たちが、彼の世界を大きく変えていく。
                            </p>
                        </div>
                    </div>
                    <div class="story-visual fade-in">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/prologue-visual.jpg" 
                             alt="プロローグビジュアル" class="story-image">
                        <div class="image-caption">
                            1999年の学園、新しい出会いが待っている
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- World Setting Section -->
        <section id="setting" class="story-section section-padding bg-alternate">
            <div class="container">
                <h2 class="section-title fade-in">世界設定 - 終わりゆく世界</h2>
                
                <div class="setting-cards">
                    <div class="setting-card card fade-in">
                        <div class="setting-icon">📅</div>
                        <h3>時代背景</h3>
                        <p>
                            1999年、日本。バブル経済崩壊後の失われた10年と呼ばれる時代の真っ只中。
                            世紀末という特別な年に、若者たちは将来への不安と希望を抱えていた。
                        </p>
                    </div>
                    
                    <div class="setting-card card fade-in">
                        <div class="setting-icon">🏫</div>
                        <h3>舞台 - 私立桜ヶ丘学園</h3>
                        <p>
                            緑豊かな丘の上に建つ共学の私立高校。伝統ある校舎と新しい施設が混在し、
                            様々なバックグラウンドを持つ生徒たちが通う。
                        </p>
                    </div>
                    
                    <div class="setting-card card fade-in">
                        <div class="setting-icon">💫</div>
                        <h3>世紀末の空気</h3>
                        <p>
                            2000年問題への不安、ノストラダムスの大予言、そして新しい千年紀への期待。
                            終わりと始まりが交錯する特別な時代の中で、青春を謳歌する少年少女たち。
                        </p>
                    </div>
                    
                    <div class="setting-card card fade-in">
                        <div class="setting-icon">🎵</div>
                        <h3>文化的背景</h3>
                        <p>
                            J-POP全盛期、携帯電話の普及開始、インターネットの黎明期。
                            アナログとデジタルが混在する、ノスタルジックな時代。
                        </p>
                    </div>
                </div>

                <div class="world-detail fade-in">
                    <h3>物語の核心</h3>
                    <div class="detail-content">
                        <p>
                            この世界では、愛とは何か、人とのつながりとは何かを模索する物語が描かれます。
                            世紀末という特別な時代背景の中で、主人公は6人の少女たちとの出会いを通じて、
                            自分なりの「愛のロールモデル」を見つけていきます。
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Characters in Story Section -->
        <section id="characters-story" class="story-section section-padding">
            <div class="container">
                <h2 class="section-title fade-in">出会いと成長 - 6人の少女たち</h2>
                
                <div class="character-story-timeline">
                    <div class="timeline-item-story fade-in">
                        <div class="timeline-content">
                            <div class="character-story-card">
                                <div class="character-story-image">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/sanako-story.jpg" 
                                         alt="舞田沙那子との出会い">
                                </div>
                                <div class="character-story-text">
                                    <h3>第一の出会い - 舞田沙那子</h3>
                                    <p>
                                        図書室で出会った知的で物静かな先輩。本を通じて言葉を交わし始めた主人公は、
                                        彼女の深い知識と優しさに惹かれていく。読書という共通の趣味が、
                                        二人の距離を縮めるきっかけとなる。
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="timeline-item-story fade-in">
                        <div class="timeline-content">
                            <div class="character-story-card reverse">
                                <div class="character-story-image">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/kou-story.jpg" 
                                         alt="伊織紅との出会い">
                                </div>
                                <div class="character-story-text">
                                    <h3>第二の出会い - 伊織紅</h3>
                                    <p>
                                        弓道部で見かけた凛とした後輩。その真っ直ぐな性格と美しい所作に魅了される主人公。
                                        伝統を重んじる彼女から、日本の心を学んでいく。
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="timeline-item-story fade-in">
                        <div class="timeline-content">
                            <div class="character-story-card">
                                <div class="character-story-image">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/misuzu-story.jpg" 
                                         alt="桔梗美鈴との出会い">
                                </div>
                                <div class="character-story-text">
                                    <h3>第三の出会い - 桔梗美鈴</h3>
                                    <p>
                                        音楽室から聞こえる美しいメロディーの主。音楽への深い愛情を持つ彼女から、
                                        芸術の持つ力と、過去の傷を乗り越える強さを学ぶ。
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="timeline-item-story fade-in">
                        <div class="timeline-content">
                            <div class="character-story-card reverse">
                                <div class="character-story-image">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/momoko-story.jpg" 
                                         alt="愛沼桃子との出会い">
                                </div>
                                <div class="character-story-text">
                                    <h3>第四の出会い - 愛沼桃子</h3>
                                    <p>
                                        いつも明るく元気な同級生。彼女の前向きな姿勢と屈託のない笑顔が、
                                        主人公の心を明るく照らす。スポーツを通じて、健全な競争心と友情を学ぶ。
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="timeline-item-story fade-in">
                        <div class="timeline-content">
                            <div class="character-story-card">
                                <div class="character-story-image">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/kanna-story.jpg" 
                                         alt="烏丸神無との出会い">
                                </div>
                                <div class="character-story-text">
                                    <h3>第五の出会い - 烏丸神無</h3>
                                    <p>
                                        クールで大人っぽい印象の同級生。その美しさの裏に隠された優しさと、
                                        リーダーシップを発見していく。自立した女性の魅力を学ぶ。
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="timeline-item-story fade-in">
                        <div class="timeline-content">
                            <div class="character-story-card reverse">
                                <div class="character-story-image">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/miyo-story.jpg" 
                                         alt="宮月深依との出会い">
                                </div>
                                <div class="character-story-text">
                                    <h3>第六の出会い - 宮月深依</h3>
                                    <p>
                                        優しく家庭的な同級生。彼女の温かさに包まれ、主人公は安らぎを覚える。
                                        日常の小さな幸せの大切さと、心の支えとなる存在の価値を学ぶ。
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Themes Section -->
        <section id="themes" class="story-section section-padding bg-alternate">
            <div class="container">
                <h2 class="section-title fade-in">物語のテーマ - 愛のロールモデル</h2>
                
                <div class="themes-grid">
                    <div class="theme-card card fade-in">
                        <div class="theme-number">01</div>
                        <h3>自己発見</h3>
                        <p>
                            恋愛に不器用な主人公が、様々な少女との関係を通じて自分自身を理解していく。
                            自分の弱さと向き合い、成長していく過程を描く。
                        </p>
                    </div>
                    
                    <div class="theme-card card fade-in">
                        <div class="theme-number">02</div>
                        <h3>多様な愛の形</h3>
                        <p>
                            6人の少女それぞれが異なる愛の形を教えてくれる。
                            友情、憧れ、保護欲、依存、成長...様々な感情を体験する。
                        </p>
                    </div>
                    
                    <div class="theme-card card fade-in">
                        <div class="theme-number">03</div>
                        <h3>コミュニケーションの重要性</h3>
                        <p>
                            言葉だけでなく、行動や思いやりを通じて人とつながることの大切さを学ぶ。
                            誤解を解き、真の理解を深めていく過程。
                        </p>
                    </div>
                    
                    <div class="theme-card card fade-in">
                        <div class="theme-number">04</div>
                        <h3>時代を超える普遍的な想い</h3>
                        <p>
                            1999年という特別な時代を背景に、どの時代にも通じる青春の悩みや喜び、
                            恋愛の純粋さを描く。
                        </p>
                    </div>
                </div>

                <div class="story-conclusion fade-in">
                    <h3>物語の結末へ</h3>
                    <p>
                        主人公は6人の少女たちとの出会いを通じて、自分なりの「愛のロールモデル」を見つけていきます。
                        それは完璧な答えではなく、これからも成長し続けるための土台となるものです。
                        1999年から2000年へ、新しい千年紀を迎える時、主人公は一歩成長した自分になっているでしょう。
                    </p>
                </div>
            </div>
        </section>

        <!-- Story Gallery -->
        <section class="story-gallery section-padding">
            <div class="container">
                <h2 class="section-title fade-in">Story Gallery</h2>
                <div class="gallery-grid">
                    <?php for ($i = 1; $i <= 8; $i++) : ?>
                        <div class="gallery-item fade-in">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/story-gallery-<?php echo $i; ?>.jpg" 
                                 alt="ストーリーシーン<?php echo $i; ?>" class="gallery-image">
                            <div class="gallery-overlay">
                                <h4>シーン <?php echo $i; ?></h4>
                                <p>物語の重要な場面</p>
                            </div>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>
        </section>
    </div>
</main>

<style>
/* Story Page Specific Styles */
.story-hero {
    height: 100vh;
    position: relative;
    display: flex;
    align-items: center;
    overflow: hidden;
}

.story-hero-bg {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 1;
}

.parallax-bg {
    width: 120%;
    height: 120%;
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    transform: translateZ(0);
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(139, 69, 19, 0.7), rgba(255, 140, 105, 0.5));
}

.story-hero-content {
    position: relative;
    z-index: 2;
    text-align: center;
    color: white;
}

.story-title {
    font-size: 4rem;
    margin-bottom: 1rem;
    text-shadow: 3px 3px 6px rgba(0,0,0,0.5);
}

.story-tagline {
    font-size: 1.5rem;
    opacity: 0.9;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
}

.story-timeline-nav {
    background: white;
    padding: 2rem 0;
    border-bottom: 3px solid var(--sepia-dark);
    position: sticky;
    top: 80px;
    z-index: 100;
    box-shadow: 0 4px 20px rgba(139, 69, 19, 0.1);
}

.timeline-nav {
    display: flex;
    justify-content: space-between;
    gap: 1rem;
    overflow-x: auto;
    padding: 0 1rem;
}

.timeline-item {
    text-decoration: none;
    color: var(--nostalgic-gray);
    text-align: center;
    padding: 1rem;
    border-radius: 10px;
    transition: all 0.3s ease;
    min-width: 120px;
    white-space: nowrap;
}

.timeline-item:hover,
.timeline-item.active {
    background: linear-gradient(135deg, var(--sunset-orange), var(--sunset-pink));
    color: white;
    transform: translateY(-3px);
}

.timeline-year {
    display: block;
    font-size: 0.9rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.timeline-title {
    display: block;
    font-size: 1rem;
}

.story-content-wrapper {
    padding-top: 2rem;
}

.story-section {
    padding: 4rem 0;
}

.bg-alternate {
    background: linear-gradient(135deg, var(--sepia-light), rgba(245, 222, 179, 0.5));
}

.story-content-grid {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 3rem;
    align-items: center;
    margin-bottom: 3rem;
}

.story-paragraph {
    margin-bottom: 2rem;
    padding: 1.5rem;
    background: rgba(255, 255, 255, 0.8);
    border-radius: 10px;
    border-left: 4px solid var(--sunset-orange);
}

.story-paragraph p {
    line-height: 1.8;
    margin: 0;
}

.story-image {
    width: 100%;
    height: auto;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(139, 69, 19, 0.2);
}

.image-caption {
    text-align: center;
    margin-top: 1rem;
    color: var(--nostalgic-gray);
    font-size: 0.9rem;
    font-style: italic;
}

.setting-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
    margin: 3rem 0;
}

.setting-card {
    text-align: center;
    padding: 2rem;
}

.setting-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
}

.setting-card h3 {
    color: var(--warm-brown);
    margin-bottom: 1rem;
}

.world-detail {
    background: white;
    padding: 3rem;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(139, 69, 19, 0.1);
    margin-top: 3rem;
}

.world-detail h3 {
    color: var(--warm-brown);
    font-size: 1.8rem;
    margin-bottom: 1.5rem;
    text-align: center;
}

.character-story-timeline {
    position: relative;
    padding: 2rem 0;
}

.character-story-timeline::before {
    content: '';
    position: absolute;
    left: 50%;
    top: 0;
    bottom: 0;
    width: 3px;
    background: linear-gradient(180deg, var(--sunset-orange), var(--sunset-pink));
    transform: translateX(-50%);
}

.timeline-item-story {
    position: relative;
    margin-bottom: 4rem;
}

.timeline-item-story::before {
    content: '';
    position: absolute;
    left: 50%;
    top: 2rem;
    width: 20px;
    height: 20px;
    background: var(--sunset-orange);
    border-radius: 50%;
    transform: translateX(-50%);
    z-index: 2;
    border: 4px solid white;
    box-shadow: 0 4px 10px rgba(139, 69, 19, 0.3);
}

.character-story-card {
    display: grid;
    grid-template-columns: 300px 1fr;
    gap: 2rem;
    align-items: center;
    background: white;
    border-radius: 15px;
    padding: 2rem;
    box-shadow: 0 8px 25px rgba(139, 69, 19, 0.1);
    margin-left: 2rem;
}

.character-story-card.reverse {
    grid-template-columns: 1fr 300px;
    margin-left: 0;
    margin-right: 2rem;
}

.character-story-card.reverse .character-story-image {
    order: 2;
}

.character-story-card.reverse .character-story-text {
    order: 1;
}

.character-story-image img {
    width: 100%;
    height: auto;
    border-radius: 10px;
}

.character-story-text h3 {
    color: var(--warm-brown);
    font-size: 1.5rem;
    margin-bottom: 1rem;
}

.character-story-text p {
    line-height: 1.7;
}

.themes-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
    margin: 3rem 0;
}

.theme-card {
    position: relative;
    padding: 2rem;
    padding-top: 3rem;
}

.theme-number {
    position: absolute;
    top: -10px;
    left: 2rem;
    background: linear-gradient(135deg, var(--sunset-orange), var(--sunset-pink));
    color: white;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 1.2rem;
}

.theme-card h3 {
    color: var(--warm-brown);
    margin-bottom: 1rem;
}

.story-conclusion {
    background: white;
    padding: 3rem;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(139, 69, 19, 0.1);
    margin-top: 3rem;
    text-align: center;
}

.story-conclusion h3 {
    color: var(--warm-brown);
    font-size: 1.8rem;
    margin-bottom: 1.5rem;
}

.story-conclusion p {
    font-size: 1.1rem;
    line-height: 1.8;
    color: var(--nostalgic-gray);
}

.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-top: 2rem;
}

.gallery-item {
    position: relative;
    overflow: hidden;
    border-radius: 10px;
    aspect-ratio: 16/9;
}

.gallery-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.gallery-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(transparent, rgba(139, 69, 19, 0.9));
    display: flex;
    flex-direction: column;
    justify-content: end;
    padding: 1rem;
    color: white;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.gallery-item:hover .gallery-image {
    transform: scale(1.1);
}

.gallery-item:hover .gallery-overlay {
    opacity: 1;
}

.gallery-overlay h4 {
    margin-bottom: 0.5rem;
    font-size: 1.1rem;
}

.gallery-overlay p {
    margin: 0;
    font-size: 0.9rem;
    opacity: 0.9;
}

/* Mobile Responsiveness */
@media (max-width: 768px) {
    .story-title {
        font-size: 2.5rem;
    }
    
    .story-tagline {
        font-size: 1.2rem;
    }
    
    .timeline-nav {
        justify-content: flex-start;
        gap: 0.5rem;
    }
    
    .story-content-grid {
        grid-template-columns: 1fr;
    }
    
    .character-story-timeline::before {
        left: 30px;
    }
    
    .timeline-item-story::before {
        left: 30px;
    }
    
    .character-story-card,
    .character-story-card.reverse {
        grid-template-columns: 1fr;
        margin-left: 60px;
        margin-right: 1rem;
    }
    
    .character-story-card.reverse .character-story-image {
        order: 1;
    }
    
    .character-story-card.reverse .character-story-text {
        order: 2;
    }
    
    .themes-grid {
        grid-template-columns: 1fr;
    }
}

/* Smooth scrolling for navigation */
html {
    scroll-behavior: smooth;
}

/* Active section highlighting */
.story-section {
    scroll-margin-top: 150px;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Timeline navigation active state
    const timelineItems = document.querySelectorAll('.timeline-item');
    const sections = document.querySelectorAll('.story-section');
    
    // Update active timeline item based on scroll position
    window.addEventListener('scroll', function() {
        let currentSection = '';
        
        sections.forEach(section => {
            const rect = section.getBoundingClientRect();
            if (rect.top <= 200 && rect.bottom >= 200) {
                currentSection = section.id;
            }
        });
        
        timelineItems.forEach(item => {
            item.classList.remove('active');
            if (item.getAttribute('data-section') === currentSection) {
                item.classList.add('active');
            }
        });
    });
    
    // Parallax effect for hero background
    const parallaxBg = document.querySelector('.parallax-bg');
    if (parallaxBg) {
        window.addEventListener('scroll', function() {
            const scrolled = window.pageYOffset;
            const rate = scrolled * -0.5;
            parallaxBg.style.transform = `translate3d(0, ${rate}px, 0)`;
        });
    }
});
</script>

<?php get_footer(); ?>