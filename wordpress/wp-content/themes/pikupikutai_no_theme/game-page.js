/**
 * ゲームページUI制御スクリプト
 */

// グローバル変数
let gameFrame = null;
let gameWindow = null;
let menuDialog = null;
let bgmData = null;
let pollingInterval = null;

// 初期化
document.addEventListener('DOMContentLoaded', async () => {
    initializeElements();
    await loadBgmData();
    setupEventListeners();
    startPolling();
    loadMenuContent();
});

/**
 * DOM要素の初期化
 */
function initializeElements() {
    gameFrame = document.getElementById('game-frame');
    gameWindow = gameFrame.contentWindow;
    menuDialog = document.getElementById('menu-dialog');
}

/**
 * BGMデータの読み込み
 */
async function loadBgmData() {
    try {
        const response = await fetch(`${gameData.templateUrl}/games/${gameData.gameSlug}/bgm_list.json`);
        bgmData = await response.json();
    } catch (error) {
        console.error('BGMデータの読み込みに失敗しました:', error);
        bgmData = {};
    }
}

/**
 * イベントリスナーの設定
 */
function setupEventListeners() {
    // メニューボタン
    document.getElementById('menu-btn').addEventListener('click', openMenu);
    
    // リセットボタン
    document.getElementById('reset-btn').addEventListener('click', resetGame);
    
    // 十字キー
    document.querySelectorAll('.dpad-btn').forEach(btn => {
        btn.addEventListener('click', handleDpadClick);
        btn.addEventListener('touchstart', handleDpadTouch);
        btn.addEventListener('touchend', handleDpadTouchEnd);
    });
    
    // キーボード操作（PC版のみ）
    if (window.innerWidth >= 768) {
        document.addEventListener('keydown', handleKeydown);
        document.addEventListener('keyup', handleKeyup);
    }
    
    // ダイアログの背景クリックで閉じる
    menuDialog.addEventListener('click', (e) => {
        if (e.target === menuDialog) {
            closeMenu();
        }
    });
}

/**
 * ゲーム情報のポーリング開始
 */
function startPolling() {
    pollingInterval = setInterval(updateGameInfo, 500);
    updateGameInfo(); // 初回実行
}

/**
 * ゲーム情報の更新
 */
function updateGameInfo() {
    if (!gameWindow || !gameWindow.getCurrentStage) return;
    
    try {
        // ステージ情報の取得
        const stage = gameWindow.getCurrentStage();
        document.getElementById('current-stage').textContent = stage || '-';
        
        // BGM情報の取得
        const bgmKey = gameWindow.getCurrentBgmName();
        const bgmName = bgmData[bgmKey] || 'UNKNOWN';
        document.getElementById('current-bgm').textContent = bgmName;
    } catch (error) {
        console.error('ゲーム情報の取得エラー:', error);
    }
}

/**
 * リセットボタンの処理
 */
function resetGame() {
    if (!gameWindow || !gameWindow.resetGame) return;
    
    try {
        gameWindow.resetGame();
        showToast('Game reset!');
    } catch (error) {
        console.error('リセットエラー:', error);
        showToast('Reset failed!');
    }
}

/**
 * 十字キーのクリック処理
 */
function handleDpadClick(e) {
    const direction = e.currentTarget.dataset.direction;
    sendInput(direction);
}

/**
 * 十字キーのタッチ開始処理
 */
function handleDpadTouch(e) {
    e.preventDefault();
    e.currentTarget.classList.add('active');
    const direction = e.currentTarget.dataset.direction;
    sendInput(direction);
}

/**
 * 十字キーのタッチ終了処理
 */
function handleDpadTouchEnd(e) {
    e.preventDefault();
    e.currentTarget.classList.remove('active');
}

/**
 * キーボード入力処理
 */
function handleKeydown(e) {
    const keyMap = {
        'ArrowUp': 'up',
        'ArrowDown': 'down',
        'ArrowLeft': 'left',
        'ArrowRight': 'right'
    };
    
    const direction = keyMap[e.key];
    if (direction) {
        e.preventDefault();
        document.querySelector(`.dpad-${direction}`).classList.add('active');
        sendInput(direction);
    }
}

/**
 * キーボード離した時の処理
 */
function handleKeyup(e) {
    const keyMap = {
        'ArrowUp': 'up',
        'ArrowDown': 'down',
        'ArrowLeft': 'left',
        'ArrowRight': 'right'
    };
    
    const direction = keyMap[e.key];
    if (direction) {
        document.querySelector(`.dpad-${direction}`).classList.remove('active');
    }
}

/**
 * ゲームへの入力送信
 */
function sendInput(direction) {
    if (!gameWindow || !gameWindow.handleInput) return;
    
    try {
        gameWindow.handleInput(direction);
    } catch (error) {
        console.error('入力エラー:', error);
    }
}

/**
 * メニューコンテンツの読み込み
 */
async function loadMenuContent() {
    try {
        const response = await fetch(`${gameData.templateUrl}/games/${gameData.gameSlug}/Menu_1.html`);
        const html = await response.text();
        
        // DOMパーサーで解析
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');
        const menuContent = doc.getElementById('n__3');
        
        if (menuContent) {
            document.querySelector('.dialog-content').appendChild(menuContent);
            addSaveLoadControls();
        }
    } catch (error) {
        console.error('メニューコンテンツの読み込みエラー:', error);
    }
}

/**
 * セーブ/ロードコントロールの追加
 */
function addSaveLoadControls() {
    const controlsHtml = `
        <div class="save-load-controls">
            <button class="save-btn" onclick="saveGame()">Save</button>
            <button class="load-btn" onclick="loadGame()">Load</button>
            <button class="close-btn" onclick="closeMenu()">Close</button>
        </div>
    `;
    
    document.querySelector('.dialog-content').insertAdjacentHTML('beforeend', controlsHtml);
}

/**
 * メニューを開く
 */
function openMenu() {
    menuDialog.showModal();
    // フォーカス管理
    const firstButton = menuDialog.querySelector('button');
    if (firstButton) firstButton.focus();
}

/**
 * メニューを閉じる
 */
function closeMenu() {
    menuDialog.close();
    // フォーカスをメニューボタンに戻す
    document.getElementById('menu-btn').focus();
}

/**
 * セーブ機能
 */
function saveGame() {
    if (!gameWindow || !gameWindow.saveGame) return;
    
    try {
        gameWindow.saveGame();
        showToast('Saved!');
    } catch (error) {
        console.error('セーブエラー:', error);
        showToast('Save failed!');
    }
}

/**
 * ロード機能
 */
function loadGame() {
    if (!gameWindow || !gameWindow.loadGame) return;
    
    try {
        gameWindow.loadGame();
        closeMenu();
        showToast('Loaded!');
    } catch (error) {
        console.error('ロードエラー:', error);
        showToast('Load failed!');
    }
}

/**
 * トースト通知表示
 */
function showToast(message) {
    const toast = document.getElementById('toast');
    toast.textContent = message;
    toast.classList.add('show');
    
    setTimeout(() => {
        toast.classList.remove('show');
    }, 3000);
}

// グローバル関数として公開（メニュー内から呼び出すため）
window.saveGame = saveGame;
window.loadGame = loadGame;
window.closeMenu = closeMenu;