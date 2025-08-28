<?php
/**
 * Template for Characters Page
 * キャラクター紹介ページ
 */

get_header(); ?>

<main class="site-content">
    <section class="page-header">
        <div class="container">
            <h1 class="page-title fade-in">Characters</h1>
            <p class="page-subtitle fade-in">
                個性豊かな6人の少女たちとの出会いが、あなたの人生を変える
            </p>
        </div>
    </section>

    <section class="characters-main section-padding">
        <div class="container">
            
            <!-- Character Introduction -->
            <div class="characters-intro fade-in">
                <p class="intro-text">
                    1999年、世紀末の学園で出会う6人の少女たち。<br>
                    それぞれが異なる魅力と背景を持ち、主人公との関係を通じて愛の形を教えてくれます。
                </p>
            </div>

            <!-- Character Grid -->
            <div class="character-detailed-grid">
                
                <!-- 舞田沙那子 -->
                <div class="character-detailed-card card fade-in">
                    <div class="character-visual">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/sanako-full.jpg" 
                             alt="舞田沙那子" class="character-full-image">
                        <div class="character-badge">三年生</div>
                    </div>
                    <div class="character-details">
                        <h2 class="character-name">舞田沙那子</h2>
                        <p class="character-reading">まいた さなこ</p>
                        <p class="character-class-info">三年生 帰宅部</p>
                        
                        <div class="character-profile">
                            <h3>プロフィール</h3>
                            <ul>
                                <li><strong>年齢：</strong>18歳</li>
                                <li><strong>身長：</strong>165cm</li>
                                <li><strong>趣味：</strong>読書、映画鑑賞</li>
                                <li><strong>好きな食べ物：</strong>紅茶、チーズケーキ</li>
                            </ul>
                        </div>
                        
                        <div class="character-description">
                            <p>
                                図書室でよく見かける知的で物静かな先輩。いつも一人で本を読んでいて、
                                近寄りがたい雰囲気を醸し出している。しかし、その瞳の奥には深い優しさと
                                寂しさを秘めている。文学への造詣が深く、時折見せる微笑みが印象的。
                            </p>
                        </div>
                        
                        <div class="character-actions">
                            <a href="<?php echo esc_url(get_permalink(get_page_by_path('character-sanako'))); ?>" 
                               class="btn btn-primary">詳細を見る</a>
                        </div>
                    </div>
                </div>

                <!-- 伊織紅 -->
                <div class="character-detailed-card card fade-in">
                    <div class="character-visual">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/kou-full.jpg" 
                             alt="伊織紅" class="character-full-image">
                        <div class="character-badge">一年生</div>
                    </div>
                    <div class="character-details">
                        <h2 class="character-name">伊織紅</h2>
                        <p class="character-reading">いおり こう</p>
                        <p class="character-class-info">一年生 弓道部</p>
                        
                        <div class="character-profile">
                            <h3>プロフィール</h3>
                            <ul>
                                <li><strong>年齢：</strong>16歳</li>
                                <li><strong>身長：</strong>158cm</li>
                                <li><strong>趣味：</strong>弓道、和装</li>
                                <li><strong>好きな食べ物：</strong>和菓子、お茶</li>
                            </ul>
                        </div>
                        
                        <div class="character-description">
                            <p>
                                凛とした佇まいが美しい弓道部の後輩。真面目で礼儀正しく、
                                伝統的な価値観を大切にしている。弓道に対する情熱は人一倍強く、
                                その真っ直ぐな性格と美しい所作に多くの人が魅了される。
                                時には頑固すぎる一面も。
                            </p>
                        </div>
                        
                        <div class="character-actions">
                            <a href="<?php echo esc_url(get_permalink(get_page_by_path('character-kou'))); ?>" 
                               class="btn btn-primary">詳細を見る</a>
                        </div>
                    </div>
                </div>

                <!-- 桔梗美鈴 -->
                <div class="character-detailed-card card fade-in">
                    <div class="character-visual">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/misuzu-full.jpg" 
                             alt="桔梗美鈴" class="character-full-image">
                        <div class="character-badge">三年生</div>
                    </div>
                    <div class="character-details">
                        <h2 class="character-name">桔梗美鈴</h2>
                        <p class="character-reading">ききょう みすず</p>
                        <p class="character-class-info">三年生 元吹奏楽部</p>
                        
                        <div class="character-profile">
                            <h3>プロフィール</h3>
                            <ul>
                                <li><strong>年齢：</strong>18歳</li>
                                <li><strong>身長：</strong>162cm</li>
                                <li><strong>趣味：</strong>音楽鑑賞、作曲</li>
                                <li><strong>好きな食べ物：</strong>パスタ、コーヒー</li>
                            </ul>
                        </div>
                        
                        <div class="character-description">
                            <p>
                                音楽に深い愛情を注ぐ元吹奏楽部の先輩。なぜか部活を辞めてしまい、
                                今は一人で音楽と向き合っている。メロディーへの感性は人一倍鋭く、
                                時折聞こえてくる彼女の歌声は心を揺さぶる。過去に何かあったのか、
                                時に寂しげな表情を見せる。
                            </p>
                        </div>
                        
                        <div class="character-actions">
                            <a href="<?php echo esc_url(get_permalink(get_page_by_path('character-misuzu'))); ?>" 
                               class="btn btn-primary">詳細を見る</a>
                        </div>
                    </div>
                </div>

                <!-- 愛沼桃子 -->
                <div class="character-detailed-card card fade-in">
                    <div class="character-visual">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/momoko-full.jpg" 
                             alt="愛沼桃子" class="character-full-image">
                        <div class="character-badge">二年生</div>
                    </div>
                    <div class="character-details">
                        <h2 class="character-name">愛沼桃子</h2>
                        <p class="character-reading">あいぬま ももこ</p>
                        <p class="character-class-info">二年生 バドミントン部</p>
                        
                        <div class="character-profile">
                            <h3>プロフィール</h3>
                            <ul>
                                <li><strong>年齢：</strong>17歳</li>
                                <li><strong>身長：</strong>155cm</li>
                                <li><strong>趣味：</strong>スポーツ、料理</li>
                                <li><strong>好きな食べ物：</strong>カレー、フルーツ</li>
                            </ul>
                        </div>
                        
                        <div class="character-description">
                            <p>
                                いつも笑顔を絶やさない明るく活発な同級生。バドミントン部のエースとして
                                活躍し、その前向きな性格で周囲を明るくする太陽のような存在。
                                料理も得意で、手作りのお弁当をよく作ってくる。時に天然な発言で
                                周りを和ませてくれる。
                            </p>
                        </div>
                        
                        <div class="character-actions">
                            <a href="<?php echo esc_url(get_permalink(get_page_by_path('character-momoko'))); ?>" 
                               class="btn btn-primary">詳細を見る</a>
                        </div>
                    </div>
                </div>

                <!-- 烏丸神無 -->
                <div class="character-detailed-card card fade-in">
                    <div class="character-visual">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/kanna-full.jpg" 
                             alt="烏丸神無" class="character-full-image">
                        <div class="character-badge">二年生</div>
                    </div>
                    <div class="character-details">
                        <h2 class="character-name">烏丸神無</h2>
                        <p class="character-reading">からすま かんな</p>
                        <p class="character-class-info">二年生 水泳部</p>
                        
                        <div class="character-profile">
                            <h3>プロフィール</h3>
                            <ul>
                                <li><strong>年齢：</strong>17歳</li>
                                <li><strong>身長：</strong>170cm</li>
                                <li><strong>趣味：</strong>水泳、ファッション</li>
                                <li><strong>好きな食べ物：</strong>サラダ、魚料理</li>
                            </ul>
                        </div>
                        
                        <div class="character-description">
                            <p>
                                クールで大人っぽい水泳部の同級生。長身で美しいプロポーションを持ち、
                                その存在感は圧倒的。一見近寄りがたい印象だが、実は面倒見がよく、
                                後輩たちからも慕われている。ファッションセンスも抜群で、
                                いつもスタイリッシュな装いが印象的。
                            </p>
                        </div>
                        
                        <div class="character-actions">
                            <a href="<?php echo esc_url(get_permalink(get_page_by_path('character-kanna'))); ?>" 
                               class="btn btn-primary">詳細を見る</a>
                        </div>
                    </div>
                </div>

                <!-- 宮月深依 -->
                <div class="character-detailed-card card fade-in">
                    <div class="character-visual">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/miyo-full.jpg" 
                             alt="宮月深依" class="character-full-image">
                        <div class="character-badge">二年生</div>
                    </div>
                    <div class="character-details">
                        <h2 class="character-name">宮月深依</h2>
                        <p class="character-reading">みやつき みよ</p>
                        <p class="character-class-info">二年生 帰宅部</p>
                        
                        <div class="character-profile">
                            <h3>プロフィール</h3>
                            <ul>
                                <li><strong>年齢：</strong>17歳</li>
                                <li><strong>身長：</strong>160cm</li>
                                <li><strong>趣味：</strong>園芸、手芸</li>
                                <li><strong>好きな食べ物：</strong>和食、お菓子作り</li>
                            </ul>
                        </div>
                        
                        <div class="character-description">
                            <p>
                                おっとりとした優しい性格の同級生。家庭的で料理や手芸が得意。
                                いつも穏やかで、一緒にいると心が安らぐ癒し系の存在。
                                小さな花を大切に育てる姿が印象的で、その優しさは植物にも
                                人にも向けられている。天然な一面もあり、それがまた愛らしい。
                            </p>
                        </div>
                        
                        <div class="character-actions">
                            <a href="<?php echo esc_url(get_permalink(get_page_by_path('character-miyo'))); ?>" 
                               class="btn btn-primary">詳細を見る</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Character Relationship Chart -->
            <section class="character-relationships section-padding">
                <h2 class="section-title fade-in">キャラクター相関図</h2>
                <div class="relationship-chart fade-in">
                    <div class="chart-container">
                        <div class="protagonist-center">
                            <div class="protagonist-node">
                                <span>主人公</span>
                            </div>
                        </div>
                        
                        <div class="character-nodes">
                            <div class="character-node" data-character="sanako">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/sanako-icon.jpg" alt="沙那子">
                                <span>沙那子</span>
                            </div>
                            <div class="character-node" data-character="kou">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/kou-icon.jpg" alt="紅">
                                <span>紅</span>
                            </div>
                            <div class="character-node" data-character="misuzu">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/misuzu-icon.jpg" alt="美鈴">
                                <span>美鈴</span>
                            </div>
                            <div class="character-node" data-character="momoko">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/momoko-icon.jpg" alt="桃子">
                                <span>桃子</span>
                            </div>
                            <div class="character-node" data-character="kanna">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/kanna-icon.jpg" alt="神無">
                                <span>神無</span>
                            </div>
                            <div class="character-node" data-character="miyo">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/miyo-icon.jpg" alt="深依">
                                <span>深依</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Character Poll -->
            <section class="character-poll section-padding">
                <h2 class="section-title fade-in">お気に入りキャラクター投票</h2>
                <div class="poll-container card fade-in">
                    <p>あなたのお気に入りのキャラクターに投票してください！</p>
                    
                    <form class="poll-form" method="post" action="#">
                        <div class="poll-options">
                            <label class="poll-option">
                                <input type="radio" name="favorite_character" value="sanako">
                                <span class="poll-character">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/sanako-icon.jpg" alt="沙那子">
                                    <span>舞田沙那子</span>
                                </span>
                            </label>
                            
                            <label class="poll-option">
                                <input type="radio" name="favorite_character" value="kou">
                                <span class="poll-character">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/kou-icon.jpg" alt="紅">
                                    <span>伊織紅</span>
                                </span>
                            </label>
                            
                            <label class="poll-option">
                                <input type="radio" name="favorite_character" value="misuzu">
                                <span class="poll-character">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/misuzu-icon.jpg" alt="美鈴">
                                    <span>桔梗美鈴</span>
                                </span>
                            </label>
                            
                            <label class="poll-option">
                                <input type="radio" name="favorite_character" value="momoko">
                                <span class="poll-character">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/momoko-icon.jpg" alt="桃子">
                                    <span>愛沼桃子</span>
                                </span>
                            </label>
                            
                            <label class="poll-option">
                                <input type="radio" name="favorite_character" value="kanna">
                                <span class="poll-character">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/kanna-icon.jpg" alt="神無">
                                    <span>烏丸神無</span>
                                </span>
                            </label>
                            
                            <label class="poll-option">
                                <input type="radio" name="favorite_character" value="miyo">
                                <span class="poll-character">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/miyo-icon.jpg" alt="深依">
                                    <span>宮月深依</span>
                                </span>
                            </label>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">投票する</button>
                    </form>
                    
                    <div class="poll-results">
                        <h3>現在の結果</h3>
                        <div class="result-bars">
                            <div class="result-bar">
                                <span class="character-name">舞田沙那子</span>
                                <div class="bar"><div class="fill" style="width: 18%;"></div></div>
                                <span class="percentage">18%</span>
                            </div>
                            <div class="result-bar">
                                <span class="character-name">伊織紅</span>
                                <div class="bar"><div class="fill" style="width: 15%;"></div></div>
                                <span class="percentage">15%</span>
                            </div>
                            <div class="result-bar">
                                <span class="character-name">桔梗美鈴</span>
                                <div class="bar"><div class="fill" style="width: 22%;"></div></div>
                                <span class="percentage">22%</span>
                            </div>
                            <div class="result-bar">
                                <span class="character-name">愛沼桃子</span>
                                <div class="bar"><div class="fill" style="width: 20%;"></div></div>
                                <span class="percentage">20%</span>
                            </div>
                            <div class="result-bar">
                                <span class="character-name">烏丸神無</span>
                                <div class="bar"><div class="fill" style="width: 16%;"></div></div>
                                <span class="percentage">16%</span>
                            </div>
                            <div class="result-bar">
                                <span class="character-name">宮月深依</span>
                                <div class="bar"><div class="fill" style="width: 9%;"></div></div>
                                <span class="percentage">9%</span>
                            </div>
                        </div>
                        <p class="total-votes">総投票数: 1,247票</p>
                    </div>
                </div>
            </section>
        </div>
    </section>
</main>

<style>
/* Character Page Specific Styles */
.page-header {
    background: linear-gradient(135deg, var(--sunset-orange) 0%, var(--sunset-pink) 100%);
    color: white;
    padding: 4rem 0 2rem;
    text-align: center;
}

.page-title {
    font-size: 3rem;
    margin-bottom: 1rem;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}

.page-subtitle {
    font-size: 1.2rem;
    opacity: 0.9;
}

.characters-intro {
    text-align: center;
    margin-bottom: 3rem;
}

.intro-text {
    font-size: 1.1rem;
    line-height: 1.8;
    color: var(--nostalgic-gray);
}

.character-detailed-grid {
    display: grid;
    gap: 3rem;
    margin-bottom: 4rem;
}

.character-detailed-card {
    display: grid;
    grid-template-columns: 300px 1fr;
    gap: 2rem;
    align-items: start;
}

.character-detailed-card:nth-child(even) {
    grid-template-columns: 1fr 300px;
}

.character-detailed-card:nth-child(even) .character-visual {
    order: 2;
}

.character-detailed-card:nth-child(even) .character-details {
    order: 1;
}

.character-visual {
    position: relative;
}

.character-full-image {
    width: 100%;
    height: auto;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(139, 69, 19, 0.2);
}

.character-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    background: var(--sunset-orange);
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 15px;
    font-size: 0.9rem;
    font-weight: 600;
}

.character-name {
    color: var(--warm-brown);
    font-size: 2rem;
    margin-bottom: 0.5rem;
}

.character-reading {
    color: var(--nostalgic-gray);
    font-size: 1rem;
    margin-bottom: 0.5rem;
}

.character-class-info {
    color: var(--sunset-orange);
    font-weight: 600;
    margin-bottom: 1.5rem;
}

.character-profile h3 {
    color: var(--warm-brown);
    font-size: 1.2rem;
    margin-bottom: 1rem;
}

.character-profile ul {
    list-style: none;
    margin-bottom: 1.5rem;
}

.character-profile li {
    margin-bottom: 0.5rem;
    padding-left: 1rem;
    position: relative;
}

.character-profile li::before {
    content: "•";
    color: var(--sunset-orange);
    position: absolute;
    left: 0;
}

.character-description {
    line-height: 1.7;
    margin-bottom: 2rem;
}

/* Relationship Chart */
.relationship-chart {
    max-width: 600px;
    margin: 0 auto;
}

.chart-container {
    position: relative;
    height: 400px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.protagonist-center {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 10;
}

.protagonist-node {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--warm-brown), var(--nostalgic-gray));
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    box-shadow: 0 4px 15px rgba(139, 69, 19, 0.3);
}

.character-nodes {
    position: absolute;
    width: 100%;
    height: 100%;
}

.character-node {
    position: absolute;
    width: 60px;
    height: 60px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.character-node img {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid var(--sunset-orange);
}

.character-node span {
    position: absolute;
    top: 65px;
    left: 50%;
    transform: translateX(-50%);
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--warm-brown);
    white-space: nowrap;
}

.character-node:hover {
    transform: scale(1.1);
}

/* Position character nodes in a circle */
.character-node:nth-child(1) { top: 20px; left: 50%; transform: translateX(-50%); }
.character-node:nth-child(2) { top: 80px; right: 40px; }
.character-node:nth-child(3) { bottom: 80px; right: 40px; }
.character-node:nth-child(4) { bottom: 20px; left: 50%; transform: translateX(-50%); }
.character-node:nth-child(5) { bottom: 80px; left: 40px; }
.character-node:nth-child(6) { top: 80px; left: 40px; }

/* Poll Styles */
.poll-container {
    max-width: 800px;
    margin: 0 auto;
}

.poll-options {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin: 2rem 0;
}

.poll-option {
    cursor: pointer;
}

.poll-option input[type="radio"] {
    display: none;
}

.poll-character {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    border: 2px solid var(--sepia-medium);
    border-radius: 10px;
    transition: all 0.3s ease;
}

.poll-character img {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: cover;
}

.poll-option input:checked + .poll-character {
    border-color: var(--sunset-orange);
    background: linear-gradient(135deg, var(--sunset-orange), var(--sunset-pink));
    color: white;
}

.poll-results {
    margin-top: 2rem;
    padding-top: 2rem;
    border-top: 1px solid var(--sepia-medium);
}

.result-bar {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1rem;
}

.character-name {
    width: 120px;
    font-size: 0.9rem;
    font-weight: 600;
}

.bar {
    flex: 1;
    height: 20px;
    background: var(--sepia-medium);
    border-radius: 10px;
    overflow: hidden;
}

.fill {
    height: 100%;
    background: linear-gradient(135deg, var(--sunset-orange), var(--sunset-pink));
    transition: width 0.5s ease;
}

.percentage {
    width: 50px;
    text-align: right;
    font-weight: 600;
    color: var(--warm-brown);
}

.total-votes {
    text-align: center;
    margin-top: 1rem;
    color: var(--nostalgic-gray);
}

/* Mobile Responsiveness */
@media (max-width: 768px) {
    .character-detailed-card {
        grid-template-columns: 1fr;
    }
    
    .character-detailed-card:nth-child(even) {
        grid-template-columns: 1fr;
    }
    
    .character-detailed-card:nth-child(even) .character-visual {
        order: 1;
    }
    
    .character-detailed-card:nth-child(even) .character-details {
        order: 2;
    }
    
    .poll-options {
        grid-template-columns: 1fr;
    }
    
    .result-bar {
        flex-direction: column;
        align-items: stretch;
        gap: 0.5rem;
    }
    
    .character-name {
        width: auto;
    }
}
</style>

<?php get_footer(); ?>