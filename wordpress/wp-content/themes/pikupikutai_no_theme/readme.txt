=== ぴくぴく隊 ===
Contributors: pikupikutai
Requires at least: 5.9
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.0
License: Proprietary
License URI: -

== Description ==

「ぴくぴく隊」の公式サイト用に開発されたカスタムWordPressテーマです。明るい黄色をベースにしたポップなデザインで、バンドの個性を表現しています。トップページにはバンドのYouTubeチャンネル登録者数や最新のライブ情報・ニュースを表示するセクションがあり、バンド活動の最新情報を訪問者に届けることができます。

主な特徴としては、Erica Oneフォントを使用したメニュー項目、Zen Maru Gothicフォントを使用した読みやすい本文、SNSアイコンとリンク統合（Instagram、YouTube、X、TikTok）などがあります。また、画面右下には便利なスクロールトップボタンも実装されています。

レスポンシブデザインに対応しており、様々なデバイスでの閲覧に最適化されています。

== Installation ==

1. WordPressの管理画面から「外観」→「テーマ」へ移動します
2. 「テーマのアップロード」をクリックします
3. ぴくぴく隊テーマのZIPファイルを選択してアップロードします
4. 「有効化」をクリックしてテーマを適用します

== Frequently Asked Questions ==

= メニューのリンク先はどのように変更しますか？ =

`header.php`ファイルでメニューリンクを編集できます。リンク先を変更する場合は、各div要素のonclick属性を修正してください。

= SNSリンクを変更するには？ =

SNSアカウントのURLを変更する場合は、以下のファイルを編集します：
- `header.php`の`social-icons-container`セクション
- `footer.php`の`footer-social-icons-container`セクション

= LIVE/NEWSセクションの情報はどうやって更新しますか？ =

`index.php`ファイル内のLIVEとNEWSセクションを編集して、最新情報を更新してください。

== Changelog ==

= 1.0 =
* Released: April 08, 2025
* 初回リリース

== Upgrade Notice ==

= 1.0 =
初回リリースバージョンです。

== Resources ==

* Erica One Font © 2023, https://fonts.google.com/specimen/Erica+One
* Zen Maru Gothic Font © 2023, https://fonts.google.com/specimen/Zen+Maru+Gothic
* Instagram Logo © 2023 Meta Platforms, Inc.
* YouTube Logo © 2023 Google LLC
* X (Twitter) Logo © 2023 X Corp.
* TikTok Logo © 2023 TikTok Pte. Ltd.

== Copyright ==

ぴくぴく隊 WordPress Theme, 2025 ぴくぴく隊
このテーマは個人利用向けに開発されています。「ぴくぴく隊」の許可なく再配布や商用利用を行うことはできません。