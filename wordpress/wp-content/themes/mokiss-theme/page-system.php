<?php
/**
 * Template for Game System Page
 * ゲームシステムページ
 */

get_header(); ?>

<main class="site-content">
    <!-- Page Header -->
    <section class="page-header system-header">
        <div class="container">
            <div class="header-content fade-in">
                <h1 class="page-title">Game System</h1>
                <p class="page-subtitle">あなたの選択が織りなす、6つの愛の物語</p>
            </div>
        </div>
    </section>

    <!-- System Overview -->
    <section class="system-overview section-padding">
        <div class="container">
            <div class="overview-content">
                <div class="overview-text fade-in">
                    <h2 class="section-title">ゲームシステム概要</h2>
                    <p>
                        「モーキス」は、プレイヤーの選択によって物語が分岐していく恋愛シミュレーションゲームです。
                        6人の個性豊かなキャラクターとの関係性を築きながら、自分なりの「愛のロールモデル」を見つけていきます。
                    </p>
                </div>
                <div class="overview-visual fade-in">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/system-overview.jpg" 
                         alt="ゲームシステム概要" class="overview-image">
                </div>
            </div>
        </div>
    </section>

    <!-- Core Systems -->
    <section class="core-systems section-padding bg-alternate">
        <div class="container">
            <h2 class="section-title fade-in">コアシステム</h2>
            
            <div class="systems-grid">
                <!-- Choice System -->
                <div class="system-card card fade-in">
                    <div class="system-icon">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon-choice.svg" 
                             alt="選択システム">
                    </div>
                    <h3>選択システム</h3>
                    <div class="system-description">
                        <p>
                            物語の重要な場面でプレイヤーに選択肢が提示されます。
                            あなたの選択によってキャラクターとの関係性が変化し、
                            物語の展開が決まります。
                        </p>
                        <ul class="system-features">
                            <li>直感的な選択肢システム</li>
                            <li>選択の結果が即座に反映</li>
                            <li>複数の正解が存在する柔軟な設計</li>
                        </ul>
                    </div>
                </div>

                <!-- Relationship System -->
                <div class="system-card card fade-in">
                    <div class="system-icon">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon-relationship.svg" 
                             alt="関係性システム">
                    </div>
                    <h3>関係性システム</h3>
                    <div class="system-description">
                        <p>
                            6人のキャラクターそれぞれとの関係性が数値化されており、
                            プレイヤーの行動や選択によって変化します。
                            関係性の深さによって新しいイベントが解放されます。
                        </p>
                        <ul class="system-features">
                            <li>キャラクター別好感度システム</li>
                            <li>複数の感情パラメータ</li>
                            <li>関係性に応じたイベント分岐</li>
                        </ul>
                    </div>
                </div>

                <!-- Story Branching -->
                <div class="system-card card fade-in">
                    <div class="system-icon">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon-branching.svg" 
                             alt="ストーリー分岐">
                    </div>
                    <h3>ストーリー分岐</h3>
                    <div class="system-description">
                        <p>
                            プレイヤーの選択と関係性の構築によって、
                            物語は様々な方向へ分岐します。
                            一度のプレイでは体験できない豊富なストーリーが用意されています。
                        </p>
                        <ul class="system-features">
                            <li>複雑な分岐構造</li>
                            <li>隠されたルートとイベント</li>
                            <li>リプレイ価値の高い設計</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gameplay Features -->
    <section class="gameplay-features section-padding">
        <div class="container">
            <h2 class="section-title fade-in">ゲームプレイの特徴</h2>
            
            <div class="features-showcase">
                
                <!-- Feature 1: Multiple Endings -->
                <div class="feature-item fade-in">
                    <div class="feature-content">
                        <div class="feature-text">
                            <h3>マルチプルエンディング</h3>
                            <p>
                                6人のキャラクターそれぞれに個別のエンディングが用意されており、
                                さらに隠されたトゥルーエンディングも存在します。
                                あなたの選択次第で、様々な結末を迎えることができます。
                            </p>
                            <div class="feature-stats">
                                <div class="stat-item">
                                    <span class="stat-number">6+</span>
                                    <span class="stat-label">個別エンディング</span>
                                </div>
                                <div class="stat-item">
                                    <span class="stat-number">15+</span>
                                    <span class="stat-label">分岐エンディング</span>
                                </div>
                            </div>
                        </div>
                        <div class="feature-visual">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/multiple-endings.jpg" 
                                 alt="マルチプルエンディング" class="feature-image">
                        </div>
                    </div>
                </div>

                <!-- Feature 2: Character Development -->
                <div class="feature-item fade-in reverse">
                    <div class="feature-content">
                        <div class="feature-text">
                            <h3>キャラクター成長システム</h3>
                            <p>
                                主人公だけでなく、各キャラクターも物語を通じて成長していきます。
                                プレイヤーの影響によってキャラクターの性格や行動が変化し、
                                より深い関係性を築くことができます。
                            </p>
                            <div class="character-growth-examples">
                                <div class="growth-example">
                                    <span class="character-name">沙那子</span>
                                    <span class="growth-arrow">→</span>
                                    <span class="growth-result">心を開く</span>
                                </div>
                                <div class="growth-example">
                                    <span class="character-name">紅</span>
                                    <span class="growth-arrow">→</span>
                                    <span class="growth-result">柔軟性を学ぶ</span>
                                </div>
                                <div class="growth-example">
                                    <span class="character-name">美鈴</span>
                                    <span class="growth-arrow">→</span>
                                    <span class="growth-result">過去を乗り越える</span>
                                </div>
                            </div>
                        </div>
                        <div class="feature-visual">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/character-development.jpg" 
                                 alt="キャラクター成長" class="feature-image">
                        </div>
                    </div>
                </div>

                <!-- Feature 3: Love Model System -->
                <div class="feature-item fade-in">
                    <div class="feature-content">
                        <div class="feature-text">
                            <h3>愛のロールモデル</h3>
                            <p>
                                ゲームの核となるコンセプト「愛のロールモデル」。
                                6人の少女との関係を通じて、プレイヤーは様々な愛の形を学び、
                                自分なりの理想的な愛の形を見つけていきます。
                            </p>
                            <div class="love-models">
                                <div class="love-model">
                                    <span class="model-type">理解と共感</span>
                                    <span class="model-character">沙那子との関係から</span>
                                </div>
                                <div class="love-model">
                                    <span class="model-type">尊敬と成長</span>
                                    <span class="model-character">紅との関係から</span>
                                </div>
                                <div class="love-model">
                                    <span class="model-type">支えと癒し</span>
                                    <span class="model-character">美鈴との関係から</span>
                                </div>
                            </div>
                        </div>
                        <div class="feature-visual">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/love-model.jpg" 
                                 alt="愛のロールモデル" class="feature-image">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Interface & Controls -->
    <section class="interface-controls section-padding bg-alternate">
        <div class="container">
            <h2 class="section-title fade-in">インターフェース & 操作方法</h2>
            
            <div class="interface-showcase">
                <div class="interface-image fade-in">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/game-interface.jpg" 
                         alt="ゲームインターフェース" class="interface-screenshot">
                </div>
                
                <div class="interface-features">
                    <div class="interface-feature fade-in">
                        <h3>直感的な操作</h3>
                        <p>シンプルなクリック/タップ操作で誰でも簡単にプレイできます。</p>
                    </div>
                    <div class="interface-feature fade-in">
                        <h3>美しいUI</h3>
                        <p>1999年のレトロな雰囲気を活かしたノスタルジックなデザイン。</p>
                    </div>
                    <div class="interface-feature fade-in">
                        <h3>便利機能</h3>
                        <p>セーブ/ロード、テキスト履歴、設定カスタマイズなど充実した機能。</p>
                    </div>
                </div>
            </div>

            <div class="control-schemes">
                <div class="control-scheme card fade-in">
                    <h3>PC版操作</h3>
                    <div class="controls">
                        <div class="control-item">
                            <span class="key">マウスクリック</span>
                            <span class="action">テキスト送り / 選択</span>
                        </div>
                        <div class="control-item">
                            <span class="key">右クリック</span>
                            <span class="action">メニュー表示</span>
                        </div>
                        <div class="control-item">
                            <span class="key">Ctrl + S</span>
                            <span class="action">クイックセーブ</span>
                        </div>
                        <div class="control-item">
                            <span class="key">Ctrl + L</span>
                            <span class="action">クイックロード</span>
                        </div>
                    </div>
                </div>
                
                <div class="control-scheme card fade-in">
                    <h3>モバイル版操作</h3>
                    <div class="controls">
                        <div class="control-item">
                            <span class="key">タップ</span>
                            <span class="action">テキスト送り / 選択</span>
                        </div>
                        <div class="control-item">
                            <span class="key">長押し</span>
                            <span class="action">メニュー表示</span>
                        </div>
                        <div class="control-item">
                            <span class="key">スワイプ</span>
                            <span class="action">テキスト履歴</span>
                        </div>
                        <div class="control-item">
                            <span class="key">ピンチ</span>
                            <span class="action">文字サイズ調整</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Screenshots Gallery -->
    <section class="screenshots-gallery section-padding">
        <div class="container">
            <h2 class="section-title fade-in">スクリーンショット</h2>
            
            <div class="screenshots-grid">
                <?php for ($i = 1; $i <= 8; $i++) : ?>
                    <div class="screenshot-item fade-in">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/screenshot-<?php echo $i; ?>.jpg" 
                             alt="スクリーンショット<?php echo $i; ?>" class="screenshot-image">
                        <div class="screenshot-overlay">
                            <h4>ゲーム画面 <?php echo $i; ?></h4>
                            <p>実際のプレイシーン</p>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
    </section>

    <!-- System Requirements -->
    <section class="system-requirements section-padding bg-alternate">
        <div class="container">
            <h2 class="section-title fade-in">動作環境</h2>
            
            <div class="requirements-grid">
                <!-- PC Requirements -->
                <div class="requirement-card card fade-in">
                    <h3>PC (Windows/Mac)</h3>
                    <div class="requirement-section">
                        <h4>最小動作環境</h4>
                        <ul>
                            <li><strong>OS:</strong> Windows 10 / macOS 10.14</li>
                            <li><strong>CPU:</strong> Intel Core i3 / AMD A8</li>
                            <li><strong>メモリ:</strong> 4GB RAM</li>
                            <li><strong>ストレージ:</strong> 2GB以上</li>
                            <li><strong>DirectX:</strong> Version 11</li>
                        </ul>
                    </div>
                    <div class="requirement-section">
                        <h4>推奨動作環境</h4>
                        <ul>
                            <li><strong>OS:</strong> Windows 11 / macOS 12</li>
                            <li><strong>CPU:</strong> Intel Core i5 / AMD Ryzen 5</li>
                            <li><strong>メモリ:</strong> 8GB RAM</li>
                            <li><strong>ストレージ:</strong> 4GB以上 (SSD推奨)</li>
                            <li><strong>DirectX:</strong> Version 12</li>
                        </ul>
                    </div>
                </div>

                <!-- Console Requirements -->
                <div class="requirement-card card fade-in">
                    <h3>Nintendo Switch</h3>
                    <div class="requirement-section">
                        <h4>動作環境</h4>
                        <ul>
                            <li><strong>本体:</strong> Nintendo Switch</li>
                            <li><strong>容量:</strong> 1.5GB</li>
                            <li><strong>対応モード:</strong> TVモード、テーブルモード、携帯モード</li>
                            <li><strong>対応人数:</strong> 1人</li>
                            <li><strong>セーブデータ:</strong> クラウド対応</li>
                        </ul>
                    </div>
                    <div class="requirement-features">
                        <h4>Switch版特別機能</h4>
                        <ul>
                            <li>タッチスクリーン操作対応</li>
                            <li>HD振動によるフィードバック</li>
                            <li>携帯モード最適化UI</li>
                        </ul>
                    </div>
                </div>

                <!-- Mobile Requirements -->
                <div class="requirement-card card fade-in">
                    <h3>モバイル (iOS/Android)</h3>
                    <div class="requirement-section">
                        <h4>iOS</h4>
                        <ul>
                            <li><strong>OS:</strong> iOS 13.0以降</li>
                            <li><strong>デバイス:</strong> iPhone 8 / iPad (6th gen) 以降</li>
                            <li><strong>容量:</strong> 800MB</li>
                            <li><strong>RAM:</strong> 3GB以上推奨</li>
                        </ul>
                    </div>
                    <div class="requirement-section">
                        <h4>Android</h4>
                        <ul>
                            <li><strong>OS:</strong> Android 8.0 (API level 26)</li>
                            <li><strong>RAM:</strong> 3GB以上</li>
                            <li><strong>容量:</strong> 800MB</li>
                            <li><strong>CPU:</strong> Snapdragon 660 / Exynos 8895以上</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="system-cta section-padding">
        <div class="container">
            <div class="cta-content fade-in">
                <h2>あなたの愛のロールモデルを見つけよう</h2>
                <p>
                    6人の少女たちとの出会いが待っています。<br>
                    1999年の世界で、あなただけの物語を紡いでください。
                </p>
                <div class="cta-buttons">
                    <a href="<?php echo esc_url(get_permalink(get_page_by_path('purchase'))); ?>" 
                       class="btn btn-primary btn-large">今すぐ購入</a>
                    <a href="<?php echo esc_url(get_permalink(get_page_by_path('characters'))); ?>" 
                       class="btn btn-secondary btn-large">キャラクターを見る</a>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
/* System Page Specific Styles */
.system-header {
    background: linear-gradient(135deg, var(--retro-blue) 0%, var(--sunset-purple) 100%);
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

.overview-content {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 3rem;
    align-items: center;
}

.overview-image {
    width: 100%;
    height: auto;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(135, 206, 235, 0.3);
}

.systems-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 2rem;
    margin-top: 2rem;
}

.system-card {
    text-align: center;
    padding: 2rem;
    transition: transform 0.3s ease;
}

.system-card:hover {
    transform: translateY(-10px);
}

.system-icon {
    width: 80px;
    height: 80px;
    margin: 0 auto 1.5rem;
    background: linear-gradient(135deg, var(--retro-blue), var(--sunset-purple));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.system-icon img {
    width: 40px;
    height: 40px;
    filter: brightness(0) invert(1);
}

.system-card h3 {
    color: var(--warm-brown);
    font-size: 1.5rem;
    margin-bottom: 1rem;
}

.system-features {
    list-style: none;
    text-align: left;
    margin-top: 1rem;
}

.system-features li {
    padding: 0.5rem 0;
    padding-left: 1.5rem;
    position: relative;
}

.system-features li::before {
    content: "✓";
    position: absolute;
    left: 0;
    color: var(--sunset-orange);
    font-weight: bold;
}

.features-showcase {
    margin-top: 2rem;
}

.feature-item {
    margin-bottom: 4rem;
}

.feature-content {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 3rem;
    align-items: center;
}

.feature-item.reverse .feature-content {
    grid-template-columns: 400px 1fr;
}

.feature-item.reverse .feature-visual {
    order: 1;
}

.feature-item.reverse .feature-text {
    order: 2;
}

.feature-text h3 {
    color: var(--warm-brown);
    font-size: 1.8rem;
    margin-bottom: 1rem;
}

.feature-text p {
    font-size: 1.1rem;
    line-height: 1.7;
    margin-bottom: 1.5rem;
}

.feature-image {
    width: 100%;
    height: auto;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(139, 69, 19, 0.2);
}

.feature-stats {
    display: flex;
    gap: 2rem;
    margin-top: 1rem;
}

.stat-item {
    text-align: center;
}

.stat-number {
    display: block;
    font-size: 2rem;
    font-weight: bold;
    color: var(--sunset-orange);
}

.stat-label {
    display: block;
    font-size: 0.9rem;
    color: var(--nostalgic-gray);
}

.character-growth-examples {
    margin-top: 1rem;
}

.growth-example {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 0.5rem;
    padding: 0.5rem 1rem;
    background: var(--sepia-light);
    border-radius: 25px;
}

.character-name {
    font-weight: 600;
    color: var(--warm-brown);
}

.growth-arrow {
    color: var(--sunset-orange);
    font-weight: bold;
}

.growth-result {
    color: var(--nostalgic-gray);
}

.love-models {
    margin-top: 1rem;
}

.love-model {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
    margin-bottom: 1rem;
    padding: 1rem;
    background: linear-gradient(135deg, var(--sunset-pink), var(--sunset-purple));
    color: white;
    border-radius: 10px;
}

.model-type {
    font-weight: 600;
    font-size: 1.1rem;
}

.model-character {
    font-size: 0.9rem;
    opacity: 0.9;
}

.interface-showcase {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 3rem;
    align-items: start;
    margin-bottom: 3rem;
}

.interface-screenshot {
    width: 100%;
    height: auto;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(139, 69, 19, 0.2);
}

.interface-features {
    display: flex;
    flex-direction: column;
    gap: 2rem;
}

.interface-feature h3 {
    color: var(--warm-brown);
    font-size: 1.3rem;
    margin-bottom: 0.5rem;
}

.control-schemes {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
}

.control-scheme h3 {
    color: var(--warm-brown);
    font-size: 1.3rem;
    margin-bottom: 1rem;
    text-align: center;
}

.controls {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.control-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5rem 1rem;
    background: var(--sepia-light);
    border-radius: 5px;
}

.key {
    font-weight: 600;
    color: var(--warm-brown);
    background: white;
    padding: 0.25rem 0.5rem;
    border-radius: 3px;
    font-size: 0.9rem;
}

.action {
    color: var(--nostalgic-gray);
    font-size: 0.9rem;
}

.screenshots-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-top: 2rem;
}

.screenshot-item {
    position: relative;
    overflow: hidden;
    border-radius: 10px;
    aspect-ratio: 16/10;
}

.screenshot-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.screenshot-overlay {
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

.screenshot-item:hover .screenshot-image {
    transform: scale(1.1);
}

.screenshot-item:hover .screenshot-overlay {
    opacity: 1;
}

.screenshot-overlay h4 {
    margin-bottom: 0.5rem;
    font-size: 1.1rem;
}

.screenshot-overlay p {
    margin: 0;
    font-size: 0.9rem;
    opacity: 0.9;
}

.requirements-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 2rem;
    margin-top: 2rem;
}

.requirement-card h3 {
    color: var(--warm-brown);
    font-size: 1.5rem;
    margin-bottom: 1.5rem;
    text-align: center;
    padding: 1rem;
    background: linear-gradient(135deg, var(--sunset-orange), var(--sunset-pink));
    color: white;
    border-radius: 10px 10px 0 0;
    margin: -2rem -2rem 1.5rem -2rem;
}

.requirement-section,
.requirement-features {
    margin-bottom: 1.5rem;
}

.requirement-section h4,
.requirement-features h4 {
    color: var(--warm-brown);
    font-size: 1.1rem;
    margin-bottom: 0.5rem;
}

.requirement-section ul,
.requirement-features ul {
    list-style: none;
}

.requirement-section li,
.requirement-features li {
    padding: 0.25rem 0;
    padding-left: 1rem;
    position: relative;
}

.requirement-section li::before,
.requirement-features li::before {
    content: "•";
    position: absolute;
    left: 0;
    color: var(--sunset-orange);
}

.system-cta {
    background: linear-gradient(135deg, var(--sunset-orange), var(--sunset-pink));
    color: white;
    text-align: center;
}

.cta-content h2 {
    font-size: 2.5rem;
    margin-bottom: 1rem;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}

.cta-content p {
    font-size: 1.2rem;
    margin-bottom: 2rem;
    opacity: 0.9;
}

.cta-buttons {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-large {
    padding: 1rem 2rem;
    font-size: 1.1rem;
}

/* Mobile Responsiveness */
@media (max-width: 768px) {
    .page-title {
        font-size: 2.5rem;
    }
    
    .overview-content,
    .feature-content,
    .interface-showcase {
        grid-template-columns: 1fr;
    }
    
    .feature-item.reverse .feature-content {
        grid-template-columns: 1fr;
    }
    
    .feature-item.reverse .feature-visual {
        order: 1;
    }
    
    .feature-item.reverse .feature-text {
        order: 2;
    }
    
    .feature-stats {
        justify-content: center;
    }
    
    .control-schemes {
        grid-template-columns: 1fr;
    }
    
    .cta-content h2 {
        font-size: 2rem;
    }
    
    .cta-buttons {
        flex-direction: column;
        align-items: center;
    }
}
</style>

<?php get_footer(); ?>