<?php
// youtube_data.php
$cacheFile = 'youtube_cache.json';
$cacheTime = 600; // キャッシュの有効期限（秒）

if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < $cacheTime) {
    // キャッシュが存在して有効な場合は、キャッシュファイルからデータを読み込む
    $data = json_decode(file_get_contents($cacheFile), true);
} else {
    // キャッシュが無い、または期限切れの場合は、APIから最新データを取得
    $channelId = "UCQxNIEqHDPd1l6gRxDfVa9w";
    $apiKey = "AIzaSyDUKq26BlGcVawrCE78iVWp5xe4XpMDEzI";
    $maxResults = 3;

    $videoEndpoint = "https://www.googleapis.com/youtube/v3/search?part=snippet&channelId={$channelId}&maxResults={$maxResults}&order=date&type=video&key={$apiKey}";
    $subscriberEndpoint = "https://www.googleapis.com/youtube/v3/channels?part=statistics&id={$channelId}&key={$apiKey}";

    $videoData = json_decode(file_get_contents($videoEndpoint), true);
    $subscriberData = json_decode(file_get_contents($subscriberEndpoint), true);

    $data = [
       "videos" => isset($videoData['items']) ? $videoData['items'] : [],
       "subscribers" => (isset($subscriberData['items'][0]['statistics']['subscriberCount']) ? $subscriberData['items'][0]['statistics']['subscriberCount'] : 0)
    ];

    // キャッシュファイルへ保存
    file_put_contents($cacheFile, json_encode($data));
}

// JSONとして出力
header('Content-Type: application/json');
echo json_encode($data);
?>
