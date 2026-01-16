<?php

if(!defined('check')){exit;}

echo "
<!DOCTYPE html>
<!--[if IE 9]> <html class='ie9 no-js supports-no-cookies' lang='".$this->model_lang."'> <![endif]-->
<!--[if (gt IE 9)|!(IE)]><!--> <html class='no-js html_".$this->model_lang."' lang='".$this->model_lang."'> <!--<![endif]-->
<head>

    <meta charset='UTF-8' />
        
   
    <link rel='shortcut icon' href='".ASSETS."images/favicon.png?v=3' />

    <!-- Title -->
    <title>".$this->siteTitle()."</title>
    <!-- Meta -->
    ";
echo $this->siteMetaTags();

echo "
    
    <base href='".BASE_URL."/' />
    
    <link rel='preconnect' href='https://fonts.googleapis.com'>
    <link rel='preconnect' href='https://fonts.gstatic.com' crossorigin>
    <link href='https://fonts.googleapis.com/css2?family=Rubik:wght@300;400;700&display=swap' rel='stylesheet'>
        <link href='https://fonts.googleapis.com/css?family=Roboto:400%7CCormorant+Garamond:400%7CRaleway:500&display=swap'
		rel='stylesheet' property='stylesheet' media='all' type='text/css'>
    <link rel='stylesheet' id='sbi_styles-css' href='".ASSETS."wp-content/plugins/instagram-feed/css/sbi-styles.min-ver=6.1.1.css'
		type='text/css' media='all' />


	<link rel='stylesheet' id='font-awesome-css'
		href='".ASSETS."wp-content/plugins/hendon-core/inc/icons/font-awesome/assets/css/all.min-ver=6.1.1.css' type='text/css'
		media='all' />

	<link rel='stylesheet' id='swiper-css'
		href='".ASSETS."wp-content/plugins/elementor/assets/lib/swiper/css/swiper.min-ver=5.3.6.css' type='text/css'
		media='all' />

	<link rel='stylesheet' id='hendon-main-css' href='".ASSETS."wp-content/themes/hendon/assets/css/main.min-ver=6.1.1.css'
		type='text/css' media='all' />
	<link rel='stylesheet' id='hendon-core-style-css'
		href='".ASSETS."wp-content/plugins/hendon-core/assets/css/hendon-core.min-ver=6.1.1.css' type='text/css' media='all' />


	<link rel='stylesheet' id='hendon-style-inline-css' href='".CSS_URL."index.css?".uniqid()."' />
	<link rel='stylesheet' id='hendon-core-elementor-css'
		href='".ASSETS."wp-content/plugins/hendon-core/inc/plugins/elementor/assets/css/elementor.min-ver=6.1.1.css'
		type='text/css' media='all' />


	<link rel='stylesheet' id='elementor-frontend-css'
		href='".ASSETS."wp-content/plugins/elementor/assets/css/frontend.min-ver=3.11.2.css' type='text/css' media='all' />

	<link rel='stylesheet' id='elementor-post-395-css'
		href='".ASSETS."wp-content/uploads/elementor/css/post-395-ver=1678700254.css' type='text/css' media='all' />
	<link rel='stylesheet' id='magnific-popup-css'
		href='".ASSETS."wp-content/themes/hendon/assets/plugins/magnific-popup/magnific-popup-ver=6.1.1.css' type='text/css'
		media='all' />
		
		

	<link rel='stylesheet' id='rs-plugin-settings-css'
		href='".ASSETS."wp-content/plugins/revslider/public/assets/css/rs6-ver=6.6.11.css' type='text/css' media='all' />
		
    <link rel='stylesheet' href='".CSS_URL."jquery.fancybox.min.css' />
    <link rel='stylesheet' href='".CSS_URL."style.css?".uniqid()."' />
    <link rel='stylesheet' href='".CSS_URL."responsive.css?".uniqid()."' />
		
    <script type='text/javascript' src='".ASSETS."wp-includes/js/jquery/jquery.min-ver=3.6.1.js' id='jquery-core-js'></script>
    
    <script src='".JS_URL."jquery.fancybox.min.js'></script>
    <script type='text/javascript' id='sbi_scripts-js-extra'>
    ";

        echo '
		/* <![CDATA[ */
		var sb_instagram_js_options = { "font_method": "svg", "resized_url": "https:\/\/hendon.qodeinteractive.com\/wp-content\/uploads\/sb-instagram-feed-images\/", "placeholder": "https:\/\/hendon.qodeinteractive.com\/wp-content\/plugins\/instagram-feed\/img\/placeholder.png", "ajax_url": "https:\/\/hendon.qodeinteractive.com\/wp-admin\/admin-ajax.php" };
/* ]]> */
';

    echo "
	</script>

	<script type='text/javascript' src='".ASSETS."wp-content/plugins/revslider/public/assets/js/rbtools.min-ver=6.6.11.js' async
		id='tp-tools-js'></script>
	<script type='text/javascript' src='".ASSETS."wp-content/plugins/revslider/public/assets/js/rs6.min-ver=6.6.11.js' async
		id='revmin-js'></script>
	<link rel='stylesheet' id='elegant-icons-css'
		href='".ASSETS."wp-content/plugins/hendon-core/inc/icons/elegant-icons/assets/css/elegant-icons.min-ver=6.1.1.css'
		type='text/css' media='all' />

	<script type='text/javascript'>
		(function (url) {
			if (/(?:Chrome\/26\.0\.1410\.63 Safari\/537\.31|WordfenceTestMonBot)/.test(navigator.userAgent)) { return; }
			var addEvent = function (evt, handler) {
				if (window.addEventListener) {
					document.addEventListener(evt, handler, false);
				} else if (window.attachEvent) {
					document.attachEvent('on' + evt, handler);
				}
			};
			var removeEvent = function (evt, handler) {
				if (window.removeEventListener) {
					document.removeEventListener(evt, handler, false);
				} else if (window.detachEvent) {
					document.detachEvent('on' + evt, handler);
				}
			};
			var evts = 'contextmenu dblclick drag dragend dragenter dragleave dragover dragstart drop keydown keypress keyup mousedown mousemove mouseout mouseover mouseup mousewheel scroll'.split(' ');
			var logHuman = function () {
				if (window.wfLogHumanRan) { return; }
				window.wfLogHumanRan = true;
				var wfscr = document.createElement('script');
				wfscr.type = 'text/javascript';
				wfscr.async = true;
				wfscr.src = url + '&r=' + Math.random();
				(document.getElementsByTagName('head')[0] || document.getElementsByTagName('body')[0]).appendChild(wfscr);
				for (var i = 0; i < evts.length; i++) {
					removeEvent(evts[i], logHuman);
				}
			};
			for (var i = 0; i < evts.length; i++) {
				addEvent(evts[i], logHuman);
			}
		})('https://hendon.qodeinteractive.com/?wordfence_lh=1&hid=75755C463045E35B3F72EEB42FDE49BB');
	</script>


	

	<link rel='stylesheet' id='perfect-scrollbar-css'
		href='".ASSETS."wp-content/plugins/hendon-core/assets/plugins/perfect-scrollbar/perfect-scrollbar-ver=6.1.1.css'
		type='text/css' media='all' />
";

    echo '
	<script>function setREVStartSize(e) {
			//window.requestAnimationFrame(function() {
			window.RSIW = window.RSIW === undefined ? window.innerWidth : window.RSIW;
			window.RSIH = window.RSIH === undefined ? window.innerHeight : window.RSIH;
			try {
				var pw = document.getElementById(e.c).parentNode.offsetWidth,
					newh;
				pw = pw === 0 || isNaN(pw) || (e.l == "fullwidth" || e.layout == "fullwidth") ? window.RSIW : pw;
				e.tabw = e.tabw === undefined ? 0 : parseInt(e.tabw);
				e.thumbw = e.thumbw === undefined ? 0 : parseInt(e.thumbw);
				e.tabh = e.tabh === undefined ? 0 : parseInt(e.tabh);
				e.thumbh = e.thumbh === undefined ? 0 : parseInt(e.thumbh);
				e.tabhide = e.tabhide === undefined ? 0 : parseInt(e.tabhide);
				e.thumbhide = e.thumbhide === undefined ? 0 : parseInt(e.thumbhide);
				e.mh = e.mh === undefined || e.mh == "" || e.mh === "auto" ? 0 : parseInt(e.mh, 0);
				if (e.layout === "fullscreen" || e.l === "fullscreen")
					newh = Math.max(e.mh, window.RSIH);
				else {
					e.gw = Array.isArray(e.gw) ? e.gw : [e.gw];
					for (var i in e.rl) if (e.gw[i] === undefined || e.gw[i] === 0) e.gw[i] = e.gw[i - 1];
					e.gh = e.el === undefined || e.el === "" || (Array.isArray(e.el) && e.el.length == 0) ? e.gh : e.el;
					e.gh = Array.isArray(e.gh) ? e.gh : [e.gh];
					for (var i in e.rl) if (e.gh[i] === undefined || e.gh[i] === 0) e.gh[i] = e.gh[i - 1];

					var nl = new Array(e.rl.length),
						ix = 0,
						sl;
					e.tabw = e.tabhide >= pw ? 0 : e.tabw;
					e.thumbw = e.thumbhide >= pw ? 0 : e.thumbw;
					e.tabh = e.tabhide >= pw ? 0 : e.tabh;
					e.thumbh = e.thumbhide >= pw ? 0 : e.thumbh;
					for (var i in e.rl) nl[i] = e.rl[i] < window.RSIW ? 0 : e.rl[i];
					sl = nl[0];
					for (var i in nl) if (sl > nl[i] && nl[i] > 0) { sl = nl[i]; ix = i; }
					var m = pw > (e.gw[ix] + e.tabw + e.thumbw) ? 1 : (pw - (e.tabw + e.thumbw)) / (e.gw[ix]);
					newh = (e.gh[ix] * m) + (e.tabh + e.thumbh);
				}
				var el = document.getElementById(e.c);
				if (el !== null && el) el.style.height = newh + "px";
				el = document.getElementById(e.c + "_wrapper");
				if (el !== null && el) {
					el.style.height = newh + "px";
					el.style.display = "block";
				}
			} catch (e) {
				console.log("Failure at Presize of Slider:" + e)
			}
			//});
		};
	</script>
	';

echo "
</head>
";

$body_class=(IS_MOBILE) ? ' is_mobile ' : ' is_web ';
$body_class .=isset($this->data->home_page) ? ' home_page ' : ' inner_page ';


if (isset($this->post)){
    $body_class .=" page_id_".$this->post->id.' post_type_'.$this->post->type;
}

$body_class .=" home page-template page-template-page-full-width page-template-page-full-width-php page page-id-395 theme-hendon qode-framework-1.2.1 woocommerce-no-js qodef-qi--no-touch qi-addons-for-elementor-1.5.7 qodef-age-verification--opened qodef-back-to-top--enabled  qodef-content-grid-1300 qodef-content-behind-header qodef-header--light qodef-header--divided qodef-header-appearance--none qodef-mobile-header--standard qodef-drop-down-second--full-width qodef-drop-down-second--animate-height hendon-core-1.1.4 hendon-1.5 qodef-search--covers-header elementor-default elementor-kit-10 elementor-page elementor-page-395 ";

$header_menus=$this->global->menus(1);

$def_lang   ='';
$lang_li    ='';
$slugs_for_lang_menu=$this->getSlugForLangMenu();
foreach ($GLOBALS['LANG_LIST'] as $k => $v){
    $lang_slug=($k!=DEF_LANG) ? $k : null;

    $slug=(!is_null($slugs_for_lang_menu) && !empty($slugs_for_lang_menu) && is_array($slugs_for_lang_menu) && array_key_exists($v, $slugs_for_lang_menu)) ? $slugs_for_lang_menu[$v] : null;

    $slug=(!is_null($slug) && $k!=DEF_LANG) ? '/'.$slug : $slug;

    $link=BASE_URL.'/'.$lang_slug.$slug;

    if($this->lang_id == $v){
        $def_lang=mb_strtoupper($k, 'UTF-8');
    }else{
        $lang_li .="<li><a href='".$link."'>".mb_strtoupper($k, 'UTF-8')."</a></li>";
    }


}

$menus_left='';
$menus_right='';
$mobile_menus='';

foreach ($header_menus as $k => $v){
    $link=$v->rel_type==3 ? BASE_URL."/".$this->lang_slug.$v->content : $v->link;
    $li_class=!empty($v->subs) ? ' menu-item-object-custom menu-item-has-children qodef-menu-item--narrow ' : ' menu-item-type-post_type ';

    if ($v->active){
        $li_class .=" current-menu-ancestor ";
    }

    $menus ="<li class='menu-item menu-item-object-page ".$li_class." '><a href='".$link."'><span class='qodef-menu-item-text'>".$v->title."</span></a>";

    if (!empty($v->subs)){
        $menus.= "<div class='qodef-drop-down-second'><div class='qodef-drop-down-second-inner'><ul class='sub-menu'>";

        foreach ($v->subs as $sub){
            $menus.= "<li class='menu-item menu-item-type-post_type menu-item-object-page'><a href='".$sub->link."'><span class='qodef-menu-item-text'>".$sub->title."</span></a></li>";
        }

        $menus.= "</ul></div></div>";
    }

    $menus.= "</li>";

    if ($k < 3){
        $menus_left .=$menus;
    }else{
        $menus_right .= $menus;
    }

    $mobile_menus .=$menus;
}

echo "
<body  class=' ".$body_class." ' >

<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 0 0' width='0' height='0' focusable='false' role='none'
		style='visibility: hidden; position: absolute; left: -9999px; overflow: hidden;'>
		<defs>
			<filter id='wp-duotone-dark-grayscale'>
				<feColorMatrix color-interpolation-filters='sRGB' type='matrix'
					values=' .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 ' />
				<feComponentTransfer color-interpolation-filters='sRGB'>
					<feFuncR type='table' tableValues='0 0.49803921568627' />
					<feFuncG type='table' tableValues='0 0.49803921568627' />
					<feFuncB type='table' tableValues='0 0.49803921568627' />
					<feFuncA type='table' tableValues='1 1' />
				</feComponentTransfer>
				<feComposite in2='SourceGraphic' operator='in' />
			</filter>
		</defs>
	</svg><svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 0 0' width='0' height='0' focusable='false' role='none'
		style='visibility: hidden; position: absolute; left: -9999px; overflow: hidden;'>
		<defs>
			<filter id='wp-duotone-grayscale'>
				<feColorMatrix color-interpolation-filters='sRGB' type='matrix'
					values=' .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 ' />
				<feComponentTransfer color-interpolation-filters='sRGB'>
					<feFuncR type='table' tableValues='0 1' />
					<feFuncG type='table' tableValues='0 1' />
					<feFuncB type='table' tableValues='0 1' />
					<feFuncA type='table' tableValues='1 1' />
				</feComponentTransfer>
				<feComposite in2='SourceGraphic' operator='in' />
			</filter>
		</defs>
	</svg><svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 0 0' width='0' height='0' focusable='false' role='none'
		style='visibility: hidden; position: absolute; left: -9999px; overflow: hidden;'>
		<defs>
			<filter id='wp-duotone-purple-yellow'>
				<feColorMatrix color-interpolation-filters='sRGB' type='matrix'
					values=' .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 ' />
				<feComponentTransfer color-interpolation-filters='sRGB'>
					<feFuncR type='table' tableValues='0.54901960784314 0.98823529411765' />
					<feFuncG type='table' tableValues='0 1' />
					<feFuncB type='table' tableValues='0.71764705882353 0.25490196078431' />
					<feFuncA type='table' tableValues='1 1' />
				</feComponentTransfer>
				<feComposite in2='SourceGraphic' operator='in' />
			</filter>
		</defs>
	</svg><svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 0 0' width='0' height='0' focusable='false' role='none'
		style='visibility: hidden; position: absolute; left: -9999px; overflow: hidden;'>
		<defs>
			<filter id='wp-duotone-blue-red'>
				<feColorMatrix color-interpolation-filters='sRGB' type='matrix'
					values=' .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 ' />
				<feComponentTransfer color-interpolation-filters='sRGB'>
					<feFuncR type='table' tableValues='0 1' />
					<feFuncG type='table' tableValues='0 0.27843137254902' />
					<feFuncB type='table' tableValues='0.5921568627451 0.27843137254902' />
					<feFuncA type='table' tableValues='1 1' />
				</feComponentTransfer>
				<feComposite in2='SourceGraphic' operator='in' />
			</filter>
		</defs>
	</svg><svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 0 0' width='0' height='0' focusable='false' role='none'
		style='visibility: hidden; position: absolute; left: -9999px; overflow: hidden;'>
		<defs>
			<filter id='wp-duotone-midnight'>
				<feColorMatrix color-interpolation-filters='sRGB' type='matrix'
					values=' .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 ' />
				<feComponentTransfer color-interpolation-filters='sRGB'>
					<feFuncR type='table' tableValues='0 0' />
					<feFuncG type='table' tableValues='0 0.64705882352941' />
					<feFuncB type='table' tableValues='0 1' />
					<feFuncA type='table' tableValues='1 1' />
				</feComponentTransfer>
				<feComposite in2='SourceGraphic' operator='in' />
			</filter>
		</defs>
	</svg><svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 0 0' width='0' height='0' focusable='false' role='none'
		style='visibility: hidden; position: absolute; left: -9999px; overflow: hidden;'>
		<defs>
			<filter id='wp-duotone-magenta-yellow'>
				<feColorMatrix color-interpolation-filters='sRGB' type='matrix'
					values=' .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 ' />
				<feComponentTransfer color-interpolation-filters='sRGB'>
					<feFuncR type='table' tableValues='0.78039215686275 1' />
					<feFuncG type='table' tableValues='0 0.94901960784314' />
					<feFuncB type='table' tableValues='0.35294117647059 0.47058823529412' />
					<feFuncA type='table' tableValues='1 1' />
				</feComponentTransfer>
				<feComposite in2='SourceGraphic' operator='in' />
			</filter>
		</defs>
	</svg><svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 0 0' width='0' height='0' focusable='false' role='none'
		style='visibility: hidden; position: absolute; left: -9999px; overflow: hidden;'>
		<defs>
			<filter id='wp-duotone-purple-green'>
				<feColorMatrix color-interpolation-filters='sRGB' type='matrix'
					values=' .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 ' />
				<feComponentTransfer color-interpolation-filters='sRGB'>
					<feFuncR type='table' tableValues='0.65098039215686 0.40392156862745' />
					<feFuncG type='table' tableValues='0 1' />
					<feFuncB type='table' tableValues='0.44705882352941 0.4' />
					<feFuncA type='table' tableValues='1 1' />
				</feComponentTransfer>
				<feComposite in2='SourceGraphic' operator='in' />
			</filter>
		</defs>
	</svg><svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 0 0' width='0' height='0' focusable='false' role='none'
		style='visibility: hidden; position: absolute; left: -9999px; overflow: hidden;'>
		<defs>
			<filter id='wp-duotone-blue-orange'>
				<feColorMatrix color-interpolation-filters='sRGB' type='matrix'
					values=' .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 ' />
				<feComponentTransfer color-interpolation-filters='sRGB'>
					<feFuncR type='table' tableValues='0.098039215686275 1' />
					<feFuncG type='table' tableValues='0 0.66274509803922' />
					<feFuncB type='table' tableValues='0.84705882352941 0.41960784313725' />
					<feFuncA type='table' tableValues='1 1' />
				</feComponentTransfer>
				<feComposite in2='SourceGraphic' operator='in' />
			</filter>
		</defs>
	</svg>
";

/*echo '
<div id="qodef-page-spinner" class="qodef-m qodef-layout--hendon" >
  <div class="qodef-m-inner">
    <div class="qodef-m-spinner">
      <div class="qodef-m-hendon">
        <span class="qodef-m-hendon-text">
          <span style="opacity: 0;">Y</span>
          <span style="opacity: 0;">A</span>
          <span style="opacity: 0;">S</span>
          <span style="opacity: 0;">H</span>
          <span style="opacity: 0;">A</span>
          <span style="opacity: 0;">M</span>
          <span style="opacity: 0;">P</span>
          <span style="opacity: 0;">A</span>
          <span style="opacity: 0;">R</span>
          <span style="opacity: 0;">K</span>
        </span>
      </div>
    </div>
  </div>
</div>
';*/

echo "	
	

        <header id='qodef-page-header'>
			<div id='qodef-page-header-inner'>
				<div class='qodef-divided-header-left-wrapper'>
					<div class='qodef-widget-holder'>
						<div id='custom_html-2'
							class='widget_text widget widget_custom_html qodef-header-widget-area-two'
							data-area='header-widget-two'>
							<div class='textwidget custom-html-widget'><a
									class='qodef-shortcode qodef-m  qodef-button qodef-layout--outlined qodef-size--small qodef-html--link open_modal_btn header_call_request_btn'
									href='#request_form' target='_self' rel='noopener'>
									<span class='qodef-m-text'>".$this->translate->zeng_sifarisi."</span>
								</a></div>
						</div>
					</div>
					<nav class='qodef-header-navigation' role='navigation' aria-label='Divided Left Menu'>
						<ul id='menu-divided-menu-left' class='menu'>
							".$menus_left."
						</ul>
					</nav>
				</div>
				<a itemprop='url' class='qodef-header-logo-link qodef-height--set' href='".BASE_URL."' style='height:68px'
					rel='home'>
					<img width='140' height='137' src='".ASSETS."images/favicon.png?v=3'
						class='qodef-header-logo-image qodef--main' alt='logo main' itemprop='image' /> 
						<img width='140'
						height='136' src='".ASSETS."images/favicon.png?v=3'
						class='qodef-header-logo-image qodef--dark' alt='logo dark' itemprop='image' /> 
						<img width='210'
						height='204' src='".ASSETS."images/favicon.png?v=3'
						class='qodef-header-logo-image qodef--light' alt='logo light' itemprop='image' /></a>
				<div class='qodef-divided-header-right-wrapper'>
					<nav class='qodef-header-navigation' role='navigation' aria-label='Divided Right Menu'>
						<ul id='menu-divided-menu-right' class='menu'>
							".$menus_right."
						</ul>
					</nav>
					
				</div>
			</div>
		</header>
		<header id='qodef-page-mobile-header'>
			<div id='qodef-page-mobile-header-inner'>
				<a itemprop='url' class='qodef-mobile-header-logo-link' href='".BASE_URL."' style='height:55px'
					rel='home'>
					<img width='140' height='136' src='".ASSETS."images/favicon.png?v=3'
						class='qodef-header-logo-image qodef--main' alt='logo main' itemprop='image' /> 
						<img width='210'
						height='204' src='".ASSETS."images/favicon.png?v=3'
						class='qodef-header-logo-image qodef--dark' alt='logo dark' itemprop='image' />
						<img width='210'
						height='204' src='".ASSETS."images/favicon.png?v=3'
						class='qodef-header-logo-image qodef--light' alt='logo light' itemprop='image' />
						</a>
                <a
					class='qodef-mobile-header-opener' href='#'>
					<svg version='1.1' xmlns='http://www.w3.org/2000/svg' xmlns:xlink='http://www.w3.org/1999/xlink'
						x='0px' y='0px' width='64.584px' height='21.75px' viewBox='0 0 64.584 21.75'
						enable-background='new 0 0 64.584 21.75' xml:space='preserve'>
						<rect x='7.292' y='6.875' fill='#000' width='50' height='1' />
						<rect x='7.292' y='13.875' fill='#000' width='50' height='1' />
					</svg>
				</a>
				<nav class='qodef-mobile-header-navigation' role='navigation' aria-label='Mobile Menu'>
					<ul id='menu-main-menu-2' class='qodef-content-grid'>
						".$mobile_menus."
					</ul>
				</nav>
			</div>
		</header>
		
		
		<div id='qodef-page-outer'>
		    
";

