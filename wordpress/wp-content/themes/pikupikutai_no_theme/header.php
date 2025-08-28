<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8"/>
<meta http-equiv="X-UA-Compatible" content="IE=edge"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Header</title>
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/header_style.css" type="text/css">
<script id="applicationScript" src="<?php echo get_template_directory_uri(); ?>/header_script.js"></script>
<?php wp_head(); ?>
</head>
<body>
<div id="header_container" class="________7___1">
		<svg class="header_rectangle">
			<rect id="header_rectangle" rx="0" ry="0" x="0" y="0" width="100%" height="109">
			</rect>
		</svg>
		<img id="iconPikupikutai" src="<?php echo get_template_directory_uri(); ?>/assets/images/icon_pikupikutai.png" srcset="<?php echo get_template_directory_uri(); ?>/assets/images/icon_pikupikutai.png 1x, <?php echo get_template_directory_uri(); ?>/assets/images/icon_pikupikutai@2x.png 2x">
			
		<div onclick="application.goToTargetView(event)" id="header_link_music">
			<span>MUSIC</span>
		</div>
		<div id="aex">
			<span>HOME</span>
		</div>
		<div onclick="application.goToTargetView(event)" id="aey">
			<span>LIVE</span>
		</div>
		<div id="aez">
			<span>PHOTO</span>
		</div>
		<div id="afa">
			<span>GAME</span>
		</div>
		<div id="afb">
			<span>CONTACT</span>
		</div>
		<div id="afc">
			<div id="afd">
				<img id="icon_instagram" src="<?php echo get_template_directory_uri(); ?>/assets/images/icon_instagram.png" srcset="<?php echo get_template_directory_uri(); ?>/assets/images/icon_instagram.png 1x, <?php echo get_template_directory_uri(); ?>/assets/images/icon_instagram@2x.png 2x">
					
				</svg>
			</div>
			<div id="aff">
				<img id="afg" src="<?php echo get_template_directory_uri(); ?>/assets/images/afg.png" srcset="<?php echo get_template_directory_uri(); ?>/assets/images/afg.png 1x, <?php echo get_template_directory_uri(); ?>/assets/images/afg@2x.png 2x">
					
				</svg>
			</div>
			<svg class="afh" viewBox="0 0 34.118 31.091">
				<path id="afh" d="M 24.88076972961426 27.80882453918457 L 6.053112506866455 3.029582738876343 L 9.237325668334961 3.281887769699097 L 27.78791618347168 28.06305694580078 L 24.88076972961426 27.80882453918457 Z M 26.68872451782227 0 L 18.29718399047852 9.900140762329102 L 10.59294700622559 0 L 0 0 L 12.61771392822266 16.96962547302246 L 0.5502830147743225 31.09098815917969 L 6.05283784866333 31.09098815917969 L 15.27007865905762 20.36542129516602 L 23.52459716796875 31.09098815917969 L 34.11754608154297 31.09098815917969 L 20.70660018920898 13.34793853759766 L 32.19155502319336 0 L 26.68872451782227 0 Z">
				</path>
			</svg>
			<div id="afi">
				<img id="afj" src="<?php echo get_template_directory_uri(); ?>/assets\images\afj.png" srcset="<?php echo get_template_directory_uri(); ?>/assets\images\afj.png 1x, <?php echo get_template_directory_uri(); ?>/assets\images\afj@2x.png 2x">
					
				</svg>
			</div>
		</div>
		<svg class="afk">
			<rect id="afk" rx="0" ry="0" x="0" y="0" width="83.3" height="4">
			</rect>
		</svg>
		<svg class="header_sectionline">
			<rect id="header_sectionline" rx="0" ry="0" x="0" y="0" width="100%" height="6">
			</rect>
		</svg>
	</div>
	<div onclick="application.showOverlay(event,'MENU',1550,115)" id="afm" class="________3___1">
		<svg class="afn">
			<rect id="afn" rx="4.5" ry="4.5" x="0" y="0" width="46" height="6">
			</rect>
		</svg>
		<svg class="afo">
			<rect id="afo" rx="4.5" ry="4.5" x="0" y="0" width="46" height="6">
			</rect>
		</svg>
		<svg class="afp">
			<rect id="afp" rx="4.5" ry="4.5" x="0" y="0" width="46" height="6">
			</rect>
		</svg>
	</div>
</body>
</html>