# Mokisu WordPress Theme

恋愛シミュレーションゲーム「モーキス」公式サイト用WordPressテーマ

## 概要

このテーマは1999年の記憶に浸る、郷愁と青春のデジタル体験を提供することをコンセプトに制作されました。ノスタルジックなデザインと現代的な機能を組み合わせ、訪問者に特別な体験を提供します。

## 特徴

### デザイン・ビジュアル
- **1999年レトロデザイン**: ノスタルジックな配色とタイポグラフィ
- **時間連動背景**: 朝・昼・夕・夜の時間に応じて背景が変化
- **セピア調カラーパレット**: 温かみのある色合いで統一
- **パララックス効果**: スクロールに連動した視覚効果
- **CRT・スキャンライン効果**: レトロPCを彷彿とさせる視覚効果

### 機能・インタラクション
- **キャラクター投票システム**: Ajax対応のリアルタイム投票
- **BGM自動再生**: 雰囲気を演出する音楽システム
- **スムーズアニメーション**: GSAP使用の高品質アニメーション
- **レスポンシブデザイン**: 全デバイス対応
- **SEO最適化**: 構造化データ・OGタグ対応

### コンテンツ管理
- **カスタム投稿タイプ**: キャラクター・ギャラリー
- **カスタムフィールド**: ページ固有の設定
- **多言語対応**: 日本語・英語サポート
- **アクセシビリティ**: WCAG準拠

## ファイル構成

```
mokisu-theme/
├── style.css              # メインスタイルシート
├── index.php              # メインテンプレート
├── header.php             # ヘッダーテンプレート
├── footer.php             # フッターテンプレート
├── functions.php          # テーマ機能
├── sidebar.php            # サイドバーテンプレート
├── single.php             # 個別投稿ページ
├── archive.php            # アーカイブページ
├── page-characters.php    # キャラクター一覧
├── page-story.php         # ストーリーページ
├── page-system.php        # ゲームシステムページ
├── page-purchase.php      # 購入ページ
├── assets/
│   ├── css/
│   │   └── animations.css # アニメーション定義
│   └── js/
│       └── main.js        # メインJavaScript
└── README.md              # このファイル
```

## セットアップ

### 必要環境
- WordPress 5.0以降
- PHP 7.4以降
- MySQL 5.6以降

### インストール手順

1. **テーマファイルのアップロード**
   ```bash
   # WordPressのthemesディレクトリに配置
   wp-content/themes/mokisu-theme/
   ```

2. **テーマの有効化**
   - WordPress管理画面 > 外観 > テーマ
   - 「Mokisu Official Theme」を選択して有効化

3. **初期設定**
   - メニューの設定（プライマリメニュー）
   - カスタマイザーでの基本設定
   - 必要なページの作成

### 推奨プラグイン
- **Advanced Custom Fields Pro**: カスタムフィールド拡張
- **Yoast SEO**: SEO最適化
- **WP Super Cache**: パフォーマンス向上
- **Contact Form 7**: お問い合わせフォーム

## 使用方法

### ページテンプレート

#### ホームページ
- 自動的に適用される特別なレイアウト
- ヒーローセクション・キャラクター紹介・最新情報を表示

#### キャラクターページ
- スラッグ: `characters`
- 6人のキャラクター詳細・相関図・投票機能

#### ストーリーページ
- スラッグ: `story`
- タイムライン形式のストーリー展開

#### ゲームシステムページ
- スラッグ: `system`
- システム解説・スクリーンショット・動作環境

#### 購入ページ
- スラッグ: `purchase`
- プラットフォーム別購入リンク・FAQ

### カスタム投稿タイプ

#### キャラクター (characters)
```php
// キャラクター情報の投稿
$character = array(
    'post_title' => 'キャラクター名',
    'post_content' => '詳細説明',
    'post_type' => 'characters',
    'meta_input' => array(
        'character_age' => '年齢',
        'character_class' => '所属',
        'character_hobby' => '趣味'
    )
);
```

#### ギャラリー (gallery)
```php
// ギャラリー画像の投稿
$gallery_item = array(
    'post_title' => '画像タイトル',
    'post_content' => '説明',
    'post_type' => 'gallery'
);
```

### カスタムフィールド

#### ページ設定
- `_mokisu_hero_image`: ヒーロー画像URL
- `_mokisu_hide_header`: ヘッダー非表示設定
- `_mokisu_custom_css`: ページ固有CSS

### ショートコード

#### キャラクター投票
```php
[character_poll]
```

### 設定オプション

#### 時間連動テーマ
```javascript
// 時間帯による背景変更
// 6-12時: morning
// 12-17時: day  
// 17-21時: evening
// 21-6時: night
```

#### BGMシステム
```html
<!-- BGMファイルの配置 -->
assets/audio/bgm.mp3
assets/audio/bgm.ogg
```

## カスタマイズ

### 色の変更
```css
:root {
    --sepia-light: #faf0e6;
    --sepia-medium: #f5deb3;
    --sunset-orange: #ff8c69;
    --sunset-pink: #ffc0cb;
    --warm-brown: #8b4513;
}
```

### アニメーションの調整
```css
/* フェードイン速度の変更 */
.fade-in.visible {
    transition-duration: 1.5s; /* デフォルト: 0.8s */
}
```

### フォントの変更
```css
body {
    font-family: 'Custom Font', 'ヒラギノ角ゴ Pro W3', sans-serif;
}
```

## 開発・メンテナンス

### 開発環境
- **CSS**: Sass使用推奨
- **JavaScript**: ES6+対応
- **画像**: WebP形式推奨
- **アニメーション**: GSAP使用

### パフォーマンス最適化
- 画像の最適化（WebP変換）
- CSS/JSの圧縮
- キャッシュプラグインの使用
- CDNの活用

### セキュリティ
- 入力値のサニタイゼーション実装済み
- CSRFトークン使用
- XSS対策実装済み

## トラブルシューティング

### よくある問題

#### BGMが再生されない
- ブラウザのAutoplay Policyに準拠
- ユーザーの操作後に再生開始

#### アニメーションが動作しない
```javascript
// Intersection Observer対応確認
if ('IntersectionObserver' in window) {
    // アニメーション実行
} else {
    // フォールバック処理
}
```

#### レスポンシブ対応の確認
```css
/* モバイル対応の確認 */
@media (max-width: 768px) {
    /* スタイル調整 */
}
```

## ライセンス

このテーマは以下のライブラリを使用しています：

- **GSAP**: アニメーションライブラリ
- **jQuery**: JavaScript操作
- **Font Awesome**: アイコンフォント（必要に応じて）

## サポート・更新

### 更新履歴
- **v1.0.0**: 初期リリース

### お問い合わせ
テーマに関するお問い合わせは、公式サイトのサポートページからお願いします。

## 貢献

バグレポートや機能改善の提案は、GitHubのIssuesまでお願いします。

---

**Mokisu Official Theme v1.0.0**  
© 2024 Mokisu Development Team