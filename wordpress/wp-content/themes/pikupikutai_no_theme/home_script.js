// チャンネル情報とAPIキーの設定
const channelId = "UCQxNIEqHDPd1l6gRxDfVa9w";
const apiKey = "AIzaSyDUKq26BlGcVawrCE78iVWp5xe4XpMDEzI";
const maxResults = 3;

// キャッシュの有効期間（ミリ秒単位）
// 動画：5分、登録者数：10分
const VIDEO_CACHE_DURATION = 5 * 60 * 1000;
const SUBSCRIBER_CACHE_DURATION = 10 * 60 * 1000;

// APIエンドポイント（fieldsパラメータを指定して不要なデータを除外）
const videoEndpoint = `https://www.googleapis.com/youtube/v3/search?part=snippet&fields=items(id(videoId),snippet(title))&channelId=${channelId}&maxResults=${maxResults}&order=date&type=video&key=${apiKey}`;
const subscriberEndpoint = `https://www.googleapis.com/youtube/v3/channels?part=statistics&fields=items/statistics/subscriberCount&id=${channelId}&key=${apiKey}`;

// DOM読み込み後に実行
document.addEventListener('DOMContentLoaded', () => {
  fetchLatestVideos();
  fetchSubscriberCount();
  
  // レスポンシブ対応追加：ウィンドウリサイズ時にビデオサイズを調整
  window.addEventListener('resize', adjustVideoDisplay);
  
  // ページロード時にビデオサイズを調整
  adjustVideoDisplay();
});

/**
 * 最新の動画を取得して表示する
 * キャッシュがあればそれを利用し、なければAPIに問い合わせます
 */
function fetchLatestVideos() {
  const cacheKey = "latestVideos";
  const cachedData = localStorage.getItem(cacheKey);
  if (cachedData) {
    const parsedData = JSON.parse(cachedData);
    if (Date.now() - parsedData.timestamp < VIDEO_CACHE_DURATION) {
      displayVideos(parsedData.data);
      return;
    }
  }
  
  fetch(videoEndpoint)
    .then(response => {
      if (!response.ok) {
        throw new Error(`HTTP error! Status: ${response.status}`);
      }
      return response.json();
    })
    .then(data => {
      displayVideos(data.items);
      // キャッシュに保存（タイムスタンプ付き）
      localStorage.setItem(cacheKey, JSON.stringify({
        data: data.items,
        timestamp: Date.now()
      }));
    })
    .catch(error => {
      console.error("動画取得エラー:", error);
      displayFallbackVideos();
    });
}

/**
 * 画面サイズに応じてビデオの表示を調整する
 */
function adjustVideoDisplay() {
  const container = document.getElementById('home-video');
  if (!container) return;
  
  const screenWidth = window.innerWidth;
  const iframes = container.querySelectorAll('iframe');
  
  // スクロールヒントの追加（モバイル表示時のみ）
  if (screenWidth < 768 && !document.querySelector('.scroll-hint')) {
    const videoSection = document.querySelector('.video-section-container');
    if (videoSection) {
      const scrollHint = document.createElement('div');
      scrollHint.className = 'scroll-hint';
      scrollHint.textContent = '← 左右にスワイプして動画を見る →';
      videoSection.insertBefore(scrollHint, container);
    }
  } else if (screenWidth >= 768 && document.querySelector('.scroll-hint')) {
    const scrollHint = document.querySelector('.scroll-hint');
    if (scrollHint) scrollHint.remove();
  }
  
  // すべての表示サイズで横三列を維持する
  if (screenWidth < 576) {
    // スマホ表示
    iframes.forEach(iframe => {
      iframe.width = '200px'; 
      iframe.height = '113px'; // 16:9のアスペクト比を維持
      iframe.style.minWidth = '200px';
    });
  } else if (screenWidth < 768) {
    // タブレット小サイズ表示
    iframes.forEach(iframe => {
      iframe.width = '250px';
      iframe.height = '141px'; // 16:9のアスペクト比を維持
      iframe.style.minWidth = '250px';
    });
  } else {
    // デスクトップ表示
    iframes.forEach(iframe => {
      iframe.width = '320px';
      iframe.height = '180px';
      iframe.style.minWidth = '320px';
    });
  }
}

/**
 * 取得した動画データをDOMに表示する
 * @param {Array} videos - 動画データの配列
 */
function displayVideos(videos) {
  const container = document.getElementById("home-video");
  container.innerHTML = "";
  
  videos.forEach(item => {
    const videoId = item.id.videoId;
    const title = item.snippet.title;
    
    // iframe要素を作成して動画を埋め込む
    const iframe = document.createElement("iframe");
    iframe.width = "320";
    iframe.height = "180";
    iframe.src = `https://www.youtube.com/embed/${videoId}`;
    iframe.frameBorder = "0";
    iframe.allow = "accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture";
    iframe.allowFullscreen = true;
    iframe.style.boxShadow = "0 12px 12px rgba(0, 0, 0, 0.5)";
    iframe.title = title;
    
    container.appendChild(iframe);
  });
  
  // レスポンシブ対応のために現在の画面サイズでビデオを調整
  adjustVideoDisplay();
}

/**
 * APIの呼び出しに失敗した場合のフォールバック表示
 */
function displayFallbackVideos() {
  document.getElementById("home-video").innerHTML = 
  `
  <!-- 1 本目 -->
  <iframe class="home-videos"
    width="320" 
    height="180" 
    src="https://www.youtube.com/embed/3jpCmWS4Af0" 
    frameborder="0"
    style="box-shadow: 0 12px 12px rgba(0, 0, 0, 0.5);"
    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
    allowfullscreen>
  </iframe>

  <!-- 2 本目 -->
  <iframe class="home-videos"
    width="320" 
    height="180" 
    src="https://www.youtube.com/embed/4t1VtE9Zg2Q" 
    frameborder="0" 
    style="box-shadow: 0 12px 12px rgba(0, 0, 0, 0.5);"
    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
    allowfullscreen>
  </iframe>

  <!-- 3 本目 -->
  <iframe class="home-videos"
    width="320" 
    height="180" 
    src="https://www.youtube.com/embed/5Dzxb2faXhE" 
    frameborder="0" 
    style="box-shadow: 0 12px 12px rgba(0, 0, 0, 0.5);"
    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
    allowfullscreen>
  </iframe>
`;

  // フォールバック表示後もレスポンシブ対応を適用
  adjustVideoDisplay();
}

/**
 * チャンネル登録者数を取得して表示する
 * キャッシュがあればそれを利用し、なければAPIに問い合わせます
 */
function fetchSubscriberCount() {
  const cacheKey = "subscriberCount";
  const cachedData = localStorage.getItem(cacheKey);
  if (cachedData) {
    const parsedData = JSON.parse(cachedData);
    if (Date.now() - parsedData.timestamp < SUBSCRIBER_CACHE_DURATION) {
      updateSubscriberDisplay(parseInt(parsedData.data, 10));
      return;
    }
  }
  
  fetch(subscriberEndpoint)
    .then(response => {
      if (!response.ok) {
        throw new Error(`HTTP error! Status: ${response.status}`);
      }
      return response.json();
    })
    .then(data => {
      if (data.items && data.items.length > 0) {
        const subscriberCount = parseInt(data.items[0].statistics.subscriberCount, 10);
        updateSubscriberDisplay(subscriberCount);
        // キャッシュに保存
        localStorage.setItem(cacheKey, JSON.stringify({
          data: subscriberCount,
          timestamp: Date.now()
        }));
      } else {
        throw new Error('チャンネルデータが見つかりません');
      }
    })
    .catch(error => {
      console.error("登録者数取得エラー:", error);
      // エラー時はフォールバック値を表示
      updateSubscriberDisplay(78);
    });
}

/**
 * 登録者数表示を更新する
 * @param {number} count - 現在の登録者数
 */
function updateSubscriberDisplay(count) {
  const currentCountElement = document.getElementById('yt-subscriber-current-count');
  if (currentCountElement) {
    currentCountElement.textContent = count;
  }
  
  // 目標登録者数（現在+1）を表示
  const targetCountElement = document.getElementById('yt-subscriber-target-count');
  if (targetCountElement) {
    targetCountElement.textContent = count + 1;
  }
  
  // メッセージを目標値に応じて変更（レスポンシブ対応）
  updateSubscriberMessage(count);
}

/**
 * 登録者数に応じてメッセージを更新する
 * @param {number} count - 現在の登録者数
 */
function updateSubscriberMessage(count) {
  const messageElement = document.querySelector('.yt-subscriber-message');
  if (!messageElement) return;
  
  // 画面サイズに応じてメッセージを調整
  const screenWidth = window.innerWidth;
  let message = 'あと一人だぜ！';
  
  messageElement.textContent = message;
}