// header_script.js に関するコード

document.addEventListener('DOMContentLoaded', function() {
	// 現在のページのURLを取得
	const currentUrl = window.location.pathname;
	
	// 各ページへのパスとヘッダーリンクのIDの対応を定義
	const pageMap = {
	  '/home': 'header-link-home',
	  '/header.html': 'header-link-home',
	  '/index.html': 'header-link-home',
	  '/live': 'header-link-live',
	  '/live.html': 'header-link-live',
	  '/music': 'header-link-music',
	  '/music.html': 'header-link-music',
	  '/photo': 'header-link-photo',
	  '/photo.html': 'header-link-photo',
	  '/game': 'header-link-game',
	  '/game.html': 'header-link-game',
	  '/contact': 'header-link-contact',
	  '/contact.html': 'header-link-contact'
	};
	
	// モバイルメニューの対応も定義
	const mobilePageMap = {
	  '/home': 'mobile-link-home',
	  '/header.html': 'mobile-link-home',
	  '/index.html': 'mobile-link-home',
	  '/live': 'mobile-link-live',
	  '/live.html': 'mobile-link-live',
	  '/music': 'mobile-link-music',
	  '/music.html': 'mobile-link-music',
	  '/photo': 'mobile-link-photo',
	  '/photo.html': 'mobile-link-photo',
	  '/game': 'mobile-link-game',
	  '/game.html': 'mobile-link-game',
	  '/contact': 'mobile-link-contact',
	  '/contact.html': 'mobile-link-contact'
	};
	
	// 現在のページに対応するヘッダーリンクを特定
	let activePageId = null;
	for (const [path, id] of Object.entries(pageMap)) {
	  if (currentUrl.endsWith(path)) {
		activePageId = id;
		break;
	  }
	}
	
	// モバイルメニューのアクティブリンクも特定
	let activeMobilePageId = null;
	for (const [path, id] of Object.entries(mobilePageMap)) {
	  if (currentUrl.endsWith(path)) {
		activeMobilePageId = id;
		break;
	  }
	}
	
	// 対応するリンクが見つかった場合、下に新しい下線要素を作成
	if (activePageId) {
	  const activeLink = document.getElementById(activePageId);
	  if (activeLink) {
		// activeクラスを追加
		activeLink.classList.add('active');
		
		// 新しい下線要素を作成
		const newUnderline = document.createElement('div');
		newUnderline.className = 'active-underline';
		
		// 下線の位置調整のために親要素に相対位置設定
		activeLink.style.position = 'relative';
		
		// 下線要素を追加
		activeLink.appendChild(newUnderline);
	  }
	}
	
	// モバイルメニューのアクティブリンクにもクラスを追加
	if (activeMobilePageId) {
	  const activeMobileLink = document.getElementById(activeMobilePageId);
	  if (activeMobileLink) {
		activeMobileLink.classList.add('active');
	  }
	}
	
	// ハンバーガーメニューのクリックイベント
	const hamburgerMenu = document.getElementById('hamburger-menu');
	const slideMenu = document.getElementById('slide-menu');
	const menuOverlay = document.getElementById('menu-overlay');
	const closeMenu = document.getElementById('close-menu');
	
	// メニューを開く
	if (hamburgerMenu) {
	  hamburgerMenu.addEventListener('click', function() {
		slideMenu.classList.add('active');
		menuOverlay.classList.add('active');
		document.body.style.overflow = 'hidden'; // スクロール防止
	  });
	}
	
	// メニューを閉じる関数
	function closeSlideMenu() {
	  slideMenu.classList.add('closing');
	  menuOverlay.classList.add('closing');
	  
	  // アニメーション終了後にクラスを削除
	  setTimeout(function() {
		slideMenu.classList.remove('active');
		slideMenu.classList.remove('closing');
		menuOverlay.classList.remove('active');
		menuOverlay.classList.remove('closing');
		document.body.style.overflow = ''; // スクロール許可
	  }, 300);
	}
	
	// 閉じるボタンイベント
	if (closeMenu) {
	  closeMenu.addEventListener('click', closeSlideMenu);
	}
	
	// オーバーレイクリックでも閉じる
	if (menuOverlay) {
	  menuOverlay.addEventListener('click', closeSlideMenu);
	}
	
	// モバイルメニューのリンククリックでページ遷移とメニュー閉じる
	const mobileLinks = document.querySelectorAll('.mobile-link');
	mobileLinks.forEach(link => {
	  link.addEventListener('click', function() {
		// リンクのIDからパスを取得
		const linkId = this.id;
		let targetPath = '';
		
		// IDからパスを探す
		for (const [path, id] of Object.entries(mobilePageMap)) {
		  if (id === linkId) {
			// スラッシュで始まるパスを見つける
			for (const p of [path, path + '.html']) {
			  if (p.startsWith('/')) {
				targetPath = p;
				break;
			  }
			}
			break;
		  }
		}
		
		// メニューを閉じる
		closeSlideMenu();
		
		// パスが見つかれば遷移
		if (targetPath) {
		  setTimeout(function() {
			window.location.href = targetPath;
		  }, 300);
		}
	  });
	});
});

// スクロール位置に応じてボタンの表示/非表示を切り替える
window.addEventListener('scroll', function() {
	var button = document.getElementById('scroll-to-top-button');
	if (window.scrollY > 300) {
		button.style.opacity = '1';
		button.style.visibility = 'visible';
	} else {
		button.style.opacity = '0';
		button.style.visibility = 'hidden';
	}
});

// ボタンクリック時にページ上部にスクロール
document.getElementById('scroll-to-top-button').addEventListener('click', function() {
	window.scrollTo({
		top: 0,
		behavior: 'smooth'
	});
});