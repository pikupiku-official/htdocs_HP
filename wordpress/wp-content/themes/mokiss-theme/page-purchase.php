<?php
/**
 * Template for Purchase Page
 * 購入ページ
 */

get_header(); ?>

<main class="site-content">
    <!-- Page Header -->
    <section class="purchase-header">
        <div class="container">
            <div class="header-content fade-in">
                <h1 class="page-title">Purchase</h1>
                <p class="page-subtitle">あなたの愛のロールモデルを見つける旅を、今すぐ始めよう</p>
            </div>
        </div>
    </section>

    <!-- Platform Selection -->
    <section class="platform-selection section-padding">
        <div class="container">
            <h2 class="section-title fade-in">プラットフォームを選択</h2>
            <p class="section-description fade-in">
                お好みのプラットフォームでモーキスをお楽しみください。<br>
                全てのプラットフォームで同じストーリー体験をご提供します。
            </p>
            
            <div class="platforms-grid">
                
                <!-- Steam -->
                <div class="platform-card card fade-in">
                    <div class="platform-header">
                        <div class="platform-icon">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/steam-logo.svg" 
                                 alt="Steam" class="platform-logo">
                        </div>
                        <div class="platform-info">
                            <h3>Steam (PC)</h3>
                            <p class="platform-description">高解像度で最高の体験</p>
                        </div>
                    </div>
                    
                    <div class="platform-features">
                        <ul>
                            <li>フル1080p解像度対応</li>
                            <li>Steam実績システム</li>
                            <li>クラウドセーブ対応</li>
                            <li>Steam Workshop対応予定</li>
                            <li>日本語・英語対応</li>
                        </ul>
                    </div>
                    
                    <div class="platform-pricing">
                        <div class="price-info">
                            <span class="price-label">通常価格</span>
                            <span class="price-value">¥1,200</span>
                        </div>
                        <div class="release-info">
                            <span class="release-label">配信開始</span>
                            <span class="release-date">2024年春予定</span>
                        </div>
                    </div>
                    
                    <div class="platform-actions">
                        <a href="#" class="btn btn-primary btn-large platform-btn" target="_blank">
                            Steam で購入予約
                        </a>
                        <a href="#" class="wishlist-btn" target="_blank">
                            ウィッシュリストに追加
                        </a>
                    </div>
                </div>

                <!-- Nintendo Switch -->
                <div class="platform-card card fade-in featured">
                    <div class="featured-badge">おすすめ</div>
                    <div class="platform-header">
                        <div class="platform-icon">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/switch-logo.svg" 
                                 alt="Nintendo Switch" class="platform-logo">
                        </div>
                        <div class="platform-info">
                            <h3>Nintendo Switch</h3>
                            <p class="platform-description">どこでも持ち運べる恋愛体験</p>
                        </div>
                    </div>
                    
                    <div class="platform-features">
                        <ul>
                            <li>携帯・TVモード対応</li>
                            <li>タッチ操作対応</li>
                            <li>HD振動フィードバック</li>
                            <li>Nintendo Switch Online連携</li>
                            <li>限定壁紙・テーマ付属</li>
                        </ul>
                    </div>
                    
                    <div class="platform-pricing">
                        <div class="price-info">
                            <span class="price-label">通常価格</span>
                            <span class="price-value">¥1,500</span>
                        </div>
                        <div class="release-info">
                            <span class="release-label">配信開始</span>
                            <span class="release-date">2024年夏予定</span>
                        </div>
                    </div>
                    
                    <div class="platform-actions">
                        <a href="#" class="btn btn-primary btn-large platform-btn" target="_blank">
                            eShop で購入予約
                        </a>
                        <a href="#" class="wishlist-btn" target="_blank">
                            お気に入りに追加
                        </a>
                    </div>
                </div>

                <!-- Mobile -->
                <div class="platform-card card fade-in">
                    <div class="platform-header">
                        <div class="platform-icon">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/mobile-logo.svg" 
                                 alt="Mobile" class="platform-logo">
                        </div>
                        <div class="platform-info">
                            <h3>iOS / Android</h3>
                            <p class="platform-description">スマホで気軽に恋愛体験</p>
                        </div>
                    </div>
                    
                    <div class="platform-features">
                        <ul>
                            <li>タッチ操作最適化UI</li>
                            <li>縦画面・横画面対応</li>
                            <li>通知システム</li>
                            <li>クラウドセーブ同期</li>
                            <li>アプリ内課金なし</li>
                        </ul>
                    </div>
                    
                    <div class="platform-pricing">
                        <div class="price-info">
                            <span class="price-label">通常価格</span>
                            <span class="price-value">¥800</span>
                        </div>
                        <div class="release-info">
                            <span class="release-label">配信開始</span>
                            <span class="release-date">2024年秋予定</span>
                        </div>
                    </div>
                    
                    <div class="platform-actions">
                        <div class="mobile-stores">
                            <a href="#" class="btn btn-secondary platform-btn" target="_blank">
                                App Store
                            </a>
                            <a href="#" class="btn btn-secondary platform-btn" target="_blank">
                                Google Play
                            </a>
                        </div>
                        <a href="#" class="wishlist-btn">
                            事前登録する
                        </a>
                    </div>
                </div>

                <!-- Mac -->
                <div class="platform-card card fade-in">
                    <div class="platform-header">
                        <div class="platform-icon">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/mac-logo.svg" 
                                 alt="Mac" class="platform-logo">
                        </div>
                        <div class="platform-info">
                            <h3>Mac (macOS)</h3>
                            <p class="platform-description">Macでも美しい恋愛体験</p>
                        </div>
                    </div>
                    
                    <div class="platform-features">
                        <ul>
                            <li>Retina ディスプレイ対応</li>
                            <li>macOS Big Sur以降対応</li>
                            <li>iCloud同期対応</li>
                            <li>Touch Bar対応</li>
                            <li>Apple Silicon最適化</li>
                        </ul>
                    </div>
                    
                    <div class="platform-pricing">
                        <div class="price-info">
                            <span class="price-label">通常価格</span>
                            <span class="price-value">¥1,200</span>
                        </div>
                        <div class="release-info">
                            <span class="release-label">配信開始</span>
                            <span class="release-date">2024年春予定</span>
                        </div>
                    </div>
                    
                    <div class="platform-actions">
                        <a href="#" class="btn btn-primary btn-large platform-btn" target="_blank">
                            Mac App Store
                        </a>
                        <a href="#" class="wishlist-btn" target="_blank">
                            ウィッシュリストに追加
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Special Editions -->
    <section class="special-editions section-padding bg-alternate">
        <div class="container">
            <h2 class="section-title fade-in">特別版・限定版</h2>
            
            <div class="editions-grid">
                
                <!-- Collector's Edition -->
                <div class="edition-card card fade-in">
                    <div class="edition-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/collectors-edition.jpg" 
                             alt="コレクターズエディション" class="edition-img">
                    </div>
                    
                    <div class="edition-content">
                        <h3>コレクターズエディション</h3>
                        <p class="edition-description">
                            ファンのための究極のパッケージ。ゲーム本体に加えて、
                            特別な限定グッズをセットにしました。
                        </p>
                        
                        <div class="edition-includes">
                            <h4>内容物</h4>
                            <ul>
                                <li>ゲーム本体 (Steam / Switch選択可)</li>
                                <li>オリジナルサウンドトラック CD</li>
                                <li>アートブック (80ページ)</li>
                                <li>キャラクターアクリルスタンド (6体セット)</li>
                                <li>オリジナルポストカードセット</li>
                                <li>限定デジタル壁紙パック</li>
                                <li>開発者メッセージブック</li>
                            </ul>
                        </div>
                        
                        <div class="edition-pricing">
                            <div class="price-comparison">
                                <span class="regular-price">通常価格: ¥8,500</span>
                                <span class="special-price">特価: ¥6,800</span>
                            </div>
                            <div class="limited-info">
                                <span class="limited-count">限定500個</span>
                                <span class="remaining">残り: 342個</span>
                            </div>
                        </div>
                        
                        <div class="edition-actions">
                            <a href="#" class="btn btn-primary btn-large">
                                コレクターズエディションを購入
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Digital Deluxe -->
                <div class="edition-card card fade-in">
                    <div class="edition-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/digital-deluxe.jpg" 
                             alt="デジタルデラックス" class="edition-img">
                    </div>
                    
                    <div class="edition-content">
                        <h3>デジタルデラックス</h3>
                        <p class="edition-description">
                            デジタルでお得に楽しめる特別版。
                            追加コンテンツと限定特典が含まれています。
                        </p>
                        
                        <div class="edition-includes">
                            <h4>内容物</h4>
                            <ul>
                                <li>ゲーム本体</li>
                                <li>デジタルサウンドトラック</li>
                                <li>デジタルアートブック</li>
                                <li>限定デジタル壁紙パック</li>
                                <li>キャラクターボイス集</li>
                                <li>開発映像特典</li>
                                <li>早期アクセス (3日前から)</li>
                            </ul>
                        </div>
                        
                        <div class="edition-pricing">
                            <div class="price-comparison">
                                <span class="regular-price">通常価格: ¥2,800</span>
                                <span class="special-price">特価: ¥2,200</span>
                            </div>
                            <div class="bonus-info">
                                <span class="bonus-text">20%オフ</span>
                            </div>
                        </div>
                        
                        <div class="edition-actions">
                            <a href="#" class="btn btn-primary btn-large">
                                デジタルデラックスを購入
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- System Requirements -->
    <section class="system-requirements section-padding">
        <div class="container">
            <h2 class="section-title fade-in">動作環境</h2>
            <p class="section-description fade-in">
                購入前に、お使いのデバイスが動作環境を満たしているかご確認ください。
            </p>
            
            <div class="requirements-tabs">
                <div class="tab-buttons fade-in">
                    <button class="tab-btn active" data-tab="pc">PC</button>
                    <button class="tab-btn" data-tab="switch">Nintendo Switch</button>
                    <button class="tab-btn" data-tab="mobile">モバイル</button>
                    <button class="tab-btn" data-tab="mac">Mac</button>
                </div>
                
                <div class="tab-content">
                    <!-- PC Requirements -->
                    <div class="tab-panel active" id="pc">
                        <div class="requirements-grid">
                            <div class="requirement-section card">
                                <h3>最小動作環境</h3>
                                <ul>
                                    <li><strong>OS:</strong> Windows 10 64bit</li>
                                    <li><strong>CPU:</strong> Intel Core i3-2100 / AMD A8-5500</li>
                                    <li><strong>メモリ:</strong> 4GB RAM</li>
                                    <li><strong>グラフィック:</strong> DirectX 11対応</li>
                                    <li><strong>DirectX:</strong> Version 11</li>
                                    <li><strong>ストレージ:</strong> 2GB 以上の空き容量</li>
                                    <li><strong>サウンド:</strong> DirectX対応</li>
                                </ul>
                            </div>
                            
                            <div class="requirement-section card">
                                <h3>推奨動作環境</h3>
                                <ul>
                                    <li><strong>OS:</strong> Windows 11 64bit</li>
                                    <li><strong>CPU:</strong> Intel Core i5-4590 / AMD Ryzen 5 2600</li>
                                    <li><strong>メモリ:</strong> 8GB RAM</li>
                                    <li><strong>グラフィック:</strong> DirectX 12対応</li>
                                    <li><strong>DirectX:</strong> Version 12</li>
                                    <li><strong>ストレージ:</strong> 4GB 以上の空き容量 (SSD推奨)</li>
                                    <li><strong>サウンド:</strong> DirectX対応 (5.1ch推奨)</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Switch Requirements -->
                    <div class="tab-panel" id="switch">
                        <div class="requirements-single card">
                            <h3>Nintendo Switch 動作環境</h3>
                            <ul>
                                <li><strong>本体:</strong> Nintendo Switch</li>
                                <li><strong>システムバージョン:</strong> 12.0.0以降</li>
                                <li><strong>必要容量:</strong> 1.5GB</li>
                                <li><strong>対応モード:</strong> TVモード、テーブルモード、携帯モード</li>
                                <li><strong>対応人数:</strong> 1人</li>
                                <li><strong>セーブデータクラウド:</strong> 対応</li>
                                <li><strong>対応言語:</strong> 日本語、英語</li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- Mobile Requirements -->
                    <div class="tab-panel" id="mobile">
                        <div class="requirements-grid">
                            <div class="requirement-section card">
                                <h3>iOS</h3>
                                <ul>
                                    <li><strong>OS:</strong> iOS 14.0以降</li>
                                    <li><strong>デバイス:</strong> iPhone 8 / iPad (6th gen) 以降</li>
                                    <li><strong>ストレージ:</strong> 1GB以上の空き容量</li>
                                    <li><strong>RAM:</strong> 3GB以上推奨</li>
                                    <li><strong>ネットワーク:</strong> インターネット接続必須 (初回のみ)</li>
                                </ul>
                            </div>
                            
                            <div class="requirement-section card">
                                <h3>Android</h3>
                                <ul>
                                    <li><strong>OS:</strong> Android 8.0 (API level 26)以降</li>
                                    <li><strong>RAM:</strong> 3GB以上</li>
                                    <li><strong>ストレージ:</strong> 1GB以上の空き容量</li>
                                    <li><strong>CPU:</strong> Snapdragon 660 / Exynos 8895以上</li>
                                    <li><strong>ネットワーク:</strong> インターネット接続必須 (初回のみ)</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Mac Requirements -->
                    <div class="tab-panel" id="mac">
                        <div class="requirements-grid">
                            <div class="requirement-section card">
                                <h3>最小動作環境</h3>
                                <ul>
                                    <li><strong>OS:</strong> macOS 10.14 Mojave</li>
                                    <li><strong>CPU:</strong> Intel Core i5 2.7GHz / Apple M1</li>
                                    <li><strong>メモリ:</strong> 4GB RAM</li>
                                    <li><strong>グラフィック:</strong> Intel Iris Pro 5200</li>
                                    <li><strong>ストレージ:</strong> 2GB以上の空き容量</li>
                                </ul>
                            </div>
                            
                            <div class="requirement-section card">
                                <h3>推奨動作環境</h3>
                                <ul>
                                    <li><strong>OS:</strong> macOS 12 Monterey以降</li>
                                    <li><strong>CPU:</strong> Intel Core i7 3.1GHz / Apple M1 Pro</li>
                                    <li><strong>メモリ:</strong> 8GB RAM</li>
                                    <li><strong>グラフィック:</strong> Radeon Pro 560 / Apple M1 Pro</li>
                                    <li><strong>ストレージ:</strong> 4GB以上の空き容量 (SSD推奨)</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="purchase-faq section-padding bg-alternate">
        <div class="container">
            <h2 class="section-title fade-in">購入に関するよくある質問</h2>
            
            <div class="faq-list">
                <div class="faq-item card fade-in">
                    <div class="faq-question">
                        <h3>返金・キャンセルは可能ですか？</h3>
                        <span class="faq-toggle">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>各プラットフォームの返金ポリシーに準拠します。Steamでは購入から2週間以内、プレイ時間が2時間未満の場合返金可能です。Nintendo eShopでは原則返金不可ですが、技術的な問題がある場合はサポートまでご連絡ください。</p>
                    </div>
                </div>
                
                <div class="faq-item card fade-in">
                    <div class="faq-question">
                        <h3>プラットフォーム間でセーブデータの移行はできますか？</h3>
                        <span class="faq-toggle">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>現時点では、プラットフォーム間でのセーブデータ移行には対応しておりません。各プラットフォーム内でのクラウドセーブには対応しています。今後のアップデートで対応予定です。</p>
                    </div>
                </div>
                
                <div class="faq-item card fade-in">
                    <div class="faq-question">
                        <h3>DLC（追加コンテンツ）の予定はありますか？</h3>
                        <span class="faq-toggle">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>現在、追加シナリオや新キャラクターを含むDLCを開発中です。詳細は公式サイトやSNSで随時お知らせします。既存ユーザーには割引価格での提供を予定しています。</p>
                    </div>
                </div>
                
                <div class="faq-item card fade-in">
                    <div class="faq-question">
                        <h3>多言語対応について教えてください</h3>
                        <span class="faq-toggle">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>現在、日本語と英語に対応しています。今後、中国語（簡体字・繁体字）、韓国語への対応も予定しています。言語設定はゲーム内でいつでも変更可能です。</p>
                    </div>
                </div>
                
                <div class="faq-item card fade-in">
                    <div class="faq-question">
                        <h3>年齢制限はありますか？</h3>
                        <span class="faq-toggle">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>CERO:Bレーティング（12歳以上対象）を予定しています。恋愛をテーマとした内容ですが、健全な範囲での表現に留めており、幅広い年齢層にお楽しみいただけます。</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="purchase-cta section-padding">
        <div class="container">
            <div class="cta-content fade-in">
                <h2>あなたの愛のロールモデルを見つけよう</h2>
                <p>
                    1999年、6人の少女たちとの出会いが待っています。<br>
                    今すぐ購入して、特別な物語を体験してください。
                </p>
                
                <div class="cta-platforms">
                    <a href="#" class="platform-cta steam">Steam で購入</a>
                    <a href="#" class="platform-cta switch">eShop で購入</a>
                    <a href="#" class="platform-cta mobile">App Store / Google Play</a>
                </div>
                
                <div class="cta-guarantee">
                    <p>✓ 30日間返金保証 ✓ 24時間サポート ✓ アップデート無料</p>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
/* Purchase Page Styles */
.purchase-header {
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

.section-description {
    text-align: center;
    font-size: 1.1rem;
    color: var(--nostalgic-gray);
    max-width: 800px;
    margin: 0 auto 2rem;
}

.platforms-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 2rem;
    margin-top: 2rem;
}

.platform-card {
    position: relative;
    padding: 2rem;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.platform-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 40px rgba(139, 69, 19, 0.3);
}

.platform-card.featured {
    border: 3px solid var(--sunset-orange);
}

.featured-badge {
    position: absolute;
    top: -10px;
    left: 50%;
    transform: translateX(-50%);
    background: var(--sunset-orange);
    color: white;
    padding: 0.5rem 1.5rem;
    border-radius: 20px;
    font-size: 0.9rem;
    font-weight: 600;
}

.platform-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.platform-icon {
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.platform-logo {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}

.platform-info h3 {
    color: var(--warm-brown);
    font-size: 1.5rem;
    margin-bottom: 0.5rem;
}

.platform-description {
    color: var(--nostalgic-gray);
    font-size: 0.9rem;
}

.platform-features ul {
    list-style: none;
    margin: 0;
    padding: 0;
}

.platform-features li {
    padding: 0.5rem 0;
    padding-left: 1.5rem;
    position: relative;
    color: var(--nostalgic-gray);
}

.platform-features li::before {
    content: "✓";
    position: absolute;
    left: 0;
    color: var(--sunset-orange);
    font-weight: bold;
}

.platform-pricing {
    margin: 1.5rem 0;
    padding: 1rem;
    background: var(--sepia-light);
    border-radius: 10px;
}

.price-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.5rem;
}

.price-label {
    color: var(--nostalgic-gray);
    font-size: 0.9rem;
}

.price-value {
    font-size: 1.5rem;
    font-weight: bold;
    color: var(--sunset-orange);
}

.release-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.release-label {
    color: var(--nostalgic-gray);
    font-size: 0.9rem;
}

.release-date {
    font-weight: 600;
    color: var(--warm-brown);
}

.platform-actions {
    text-align: center;
}

.platform-btn {
    width: 100%;
    margin-bottom: 1rem;
}

.mobile-stores {
    display: flex;
    gap: 1rem;
    margin-bottom: 1rem;
}

.mobile-stores .platform-btn {
    flex: 1;
    margin-bottom: 0;
}

.wishlist-btn {
    color: var(--sunset-orange);
    font-size: 0.9rem;
    text-decoration: none;
    transition: color 0.3s ease;
}

.wishlist-btn:hover {
    color: var(--sunset-pink);
}

.editions-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
    gap: 3rem;
    margin-top: 2rem;
}

.edition-card {
    overflow: hidden;
}

.edition-image {
    height: 200px;
    overflow: hidden;
    margin: -2rem -2rem 2rem -2rem;
}

.edition-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.edition-card:hover .edition-img {
    transform: scale(1.1);
}

.edition-content h3 {
    color: var(--warm-brown);
    font-size: 1.8rem;
    margin-bottom: 1rem;
}

.edition-description {
    color: var(--nostalgic-gray);
    line-height: 1.6;
    margin-bottom: 1.5rem;
}

.edition-includes h4 {
    color: var(--warm-brown);
    font-size: 1.2rem;
    margin-bottom: 1rem;
}

.edition-includes ul {
    list-style: none;
    margin-bottom: 1.5rem;
}

.edition-includes li {
    padding: 0.5rem 0;
    padding-left: 1.5rem;
    position: relative;
    color: var(--nostalgic-gray);
}

.edition-includes li::before {
    content: "•";
    position: absolute;
    left: 0;
    color: var(--sunset-orange);
    font-weight: bold;
}

.edition-pricing {
    background: var(--sepia-light);
    padding: 1rem;
    border-radius: 10px;
    margin-bottom: 1.5rem;
}

.price-comparison {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.5rem;
}

.regular-price {
    text-decoration: line-through;
    color: var(--nostalgic-gray);
    font-size: 0.9rem;
}

.special-price {
    font-size: 1.3rem;
    font-weight: bold;
    color: var(--sunset-orange);
}

.limited-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.9rem;
}

.limited-count {
    color: var(--warm-brown);
    font-weight: 600;
}

.remaining {
    color: var(--sunset-orange);
    font-weight: 600;
}

.bonus-info {
    text-align: center;
}

.bonus-text {
    background: var(--sunset-orange);
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 15px;
    font-size: 0.9rem;
    font-weight: 600;
}

.requirements-tabs {
    margin-top: 2rem;
}

.tab-buttons {
    display: flex;
    justify-content: center;
    gap: 1rem;
    margin-bottom: 2rem;
    flex-wrap: wrap;
}

.tab-btn {
    padding: 1rem 2rem;
    border: none;
    background: white;
    color: var(--nostalgic-gray);
    border-radius: 25px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    border: 2px solid var(--sepia-medium);
}

.tab-btn:hover,
.tab-btn.active {
    background: var(--sunset-orange);
    color: white;
    border-color: var(--sunset-orange);
}

.tab-panel {
    display: none;
}

.tab-panel.active {
    display: block;
}

.requirements-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 2rem;
}

.requirements-single {
    max-width: 600px;
    margin: 0 auto;
}

.requirement-section h3 {
    color: var(--warm-brown);
    font-size: 1.3rem;
    margin-bottom: 1rem;
    text-align: center;
}

.requirement-section ul {
    list-style: none;
}

.requirement-section li {
    padding: 0.5rem 0;
    color: var(--nostalgic-gray);
}

.requirement-section li strong {
    color: var(--warm-brown);
}

.faq-list {
    margin-top: 2rem;
}

.faq-item {
    margin-bottom: 1rem;
    overflow: hidden;
}

.faq-question {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.5rem;
    cursor: pointer;
    transition: background 0.3s ease;
}

.faq-question:hover {
    background: var(--sepia-light);
}

.faq-question h3 {
    color: var(--warm-brown);
    margin: 0;
    font-size: 1.1rem;
}

.faq-toggle {
    font-size: 1.5rem;
    color: var(--sunset-orange);
    font-weight: bold;
    transition: transform 0.3s ease;
}

.faq-item.active .faq-toggle {
    transform: rotate(45deg);
}

.faq-answer {
    padding: 0 1.5rem;
    max-height: 0;
    overflow: hidden;
    transition: all 0.3s ease;
}

.faq-item.active .faq-answer {
    padding: 0 1.5rem 1.5rem;
    max-height: 200px;
}

.faq-answer p {
    color: var(--nostalgic-gray);
    line-height: 1.6;
    margin: 0;
}

.purchase-cta {
    background: linear-gradient(135deg, var(--warm-brown) 0%, var(--nostalgic-gray) 100%);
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

.cta-platforms {
    display: flex;
    justify-content: center;
    gap: 1rem;
    flex-wrap: wrap;
    margin-bottom: 2rem;
}

.platform-cta {
    padding: 1rem 2rem;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.platform-cta.steam {
    background: #1b2838;
    color: white;
}

.platform-cta.switch {
    background: #e60012;
    color: white;
}

.platform-cta.mobile {
    background: #007aff;
    color: white;
}

.platform-cta:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
}

.cta-guarantee {
    font-size: 0.9rem;
    opacity: 0.8;
}

/* Mobile Responsiveness */
@media (max-width: 768px) {
    .page-title {
        font-size: 2.5rem;
    }
    
    .platforms-grid,
    .editions-grid {
        grid-template-columns: 1fr;
    }
    
    .mobile-stores {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .tab-buttons {
        gap: 0.5rem;
    }
    
    .tab-btn {
        padding: 0.75rem 1rem;
        font-size: 0.9rem;
    }
    
    .requirements-grid {
        grid-template-columns: 1fr;
    }
    
    .cta-platforms {
        flex-direction: column;
        align-items: center;
    }
    
    .platform-cta {
        width: 100%;
        max-width: 300px;
    }
    
    .cta-content h2 {
        font-size: 2rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tab functionality
    const tabButtons = document.querySelectorAll('.tab-btn');
    const tabPanels = document.querySelectorAll('.tab-panel');
    
    tabButtons.forEach(button => {
        button.addEventListener('click', () => {
            const targetTab = button.getAttribute('data-tab');
            
            // Remove active class from all buttons and panels
            tabButtons.forEach(btn => btn.classList.remove('active'));
            tabPanels.forEach(panel => panel.classList.remove('active'));
            
            // Add active class to clicked button and corresponding panel
            button.classList.add('active');
            document.getElementById(targetTab).classList.add('active');
        });
    });
    
    // FAQ functionality
    const faqItems = document.querySelectorAll('.faq-item');
    
    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');
        
        question.addEventListener('click', () => {
            const isActive = item.classList.contains('active');
            
            // Close all other FAQ items
            faqItems.forEach(otherItem => {
                otherItem.classList.remove('active');
            });
            
            // Toggle current item
            if (!isActive) {
                item.classList.add('active');
            }
        });
    });
    
    // Smooth scrolling for platform selection
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Platform card hover effects
    const platformCards = document.querySelectorAll('.platform-card');
    
    platformCards.forEach(card => {
        card.addEventListener('mouseenter', () => {
            card.style.transform = 'translateY(-10px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', () => {
            card.style.transform = 'translateY(0) scale(1)';
        });
    });
});
</script>

<?php get_footer(); ?>