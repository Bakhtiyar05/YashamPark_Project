<?php
if(!defined('check')){exit;}

$footer_menus=$this->global->menus(2);

$this->render(['template/partners']);

echo "

<footer id='qodef-page-footer'>
  
  <div id='qodef-page-footer-top-area'>
    <div id='qodef-page-footer-top-area-inner' class='qodef-content-grid'>
      <div class='qodef-grid qodef-layout--columns qodef-responsive--custom qodef-col-num--4 qodef-col-num--1024--2 qodef-col-num--768--2 qodef-col-num--680--1 qodef-col-num--480--1'>
        <div class='qodef-grid-inner clear'>
          
          <div class='qodef-grid-item'>
            <div id='text-2' class='widget widget_text' data-area='footer_top_area_column_1'>
              <h5 class='qodef-widget-title'>".$this->translate->elaqe."</h5>
              <div class='textwidget'>
                <p>
                  <span style='display: block; color: #fff; padding-bottom: 9px;'></span>
                </p>
                <p>
                  <span style='color: #d7926b;'>A</span>: <a style='display: inline-block; padding-bottom: 10px;' href='https://maps.app.goo.gl/7yvC29dxS1C84RYR9' target='_blank' rel='noopener'>".$this->translate->adr."</a>
                  <br />
                  <span style='color: #d7926b;'>T</span>: <a href='tel:".$this->translate->phone."'>".$this->translate->phone."</a>
                </p>
                
                <div id='hendon_core_social_icons_group-2' class='widget widget_hendon_core_social_icons_group' data-area='footer_bottom_area_column_1'>
                    <div class='qodef-social-icons-group'>
                      <span class='qodef-shortcode qodef-m  qodef-icon-holder  qodef-layout--normal'>
                        <a itemprop='url' href='https://www.instagram.com/yashampark' target='_blank'>
                          <svg class='qodef-svg-circle'>
                            <circle cx='50%' cy='50%' r='49%'></circle>
                          </svg>
                          <span class='qodef-icon-font-awesome fab fa-instagram-square qodef-icon qodef-e' style=''></span>
                        </a>
                      </span>
                      
                      <span class='qodef-shortcode qodef-m  qodef-icon-holder  qodef-layout--normal'>
                        <a itemprop='url' href='#' target='_blank'>
                          <svg class='qodef-svg-circle'>
                            <circle cx='50%' cy='50%' r='49%'></circle>
                          </svg>
                          <span class='qodef-icon-font-awesome fab fa-facebook-square qodef-icon qodef-e' style=''></span>
                        </a>
                      </span>
                      
                      <span class='qodef-shortcode qodef-m  qodef-icon-holder  qodef-layout--normal'>
                        <a itemprop='url' href='h#' target='_blank'>
                          <svg class='qodef-svg-circle'>
                            <circle cx='50%' cy='50%' r='49%'></circle>
                          </svg>
                          <span class='qodef-icon-font-awesome fab fa-youtube qodef-icon qodef-e' style=''></span>
                        </a>
                      </span>
                    </div>
                  </div>
              </div>
            </div>
            <div id='hendon_core_separator-8' class='widget widget_hendon_core_separator' data-area='footer_top_area_column_1'>
              <div class='qodef-shortcode qodef-m  qodef-separator clear '>
                <div class='qodef-m-line' style='width: 1px;border-bottom-width: 1px;margin-top: 10px'></div>
              </div>
            </div>
          </div>
          
          <div class='qodef-grid-item'>
            <iframe width='95%' height='250' frameborder='0' scrolling='no' marginheight='0' marginwidth='0' src='https://maps.google.com/maps?width=100%25&amp;height=100%&amp;hl=az&amp;q=Yasham+Park&amp;t=&amp;z=14&amp;ie=UTF8&amp;iwloc=B&amp;output=embed'></iframe>
          </div>
          
          <div class='qodef-grid-item'>
            <div id='text-4' class='widget widget_text' data-area='footer_top_area_column_3'>
              <h5 class='qodef-widget-title'>".$this->translate->diger_menyular."</h5>
              <div class='textwidget'>
                ";

                foreach ($footer_menus as $k => $v){
                    echo "
                        <p><a href='".$v->link."'>".$v->title."</a></p>";
                }

                echo "
              </div>
            </div>
            <div id='hendon_core_separator-10' class='widget widget_hendon_core_separator' data-area='footer_top_area_column_3'>
              <div class='qodef-shortcode qodef-m  qodef-separator clear '>
                <div class='qodef-m-line' style='width: 1px;border-bottom-width: 1px;margin-top: 10px'></div>
              </div>
            </div>
          </div>
          
          
          
          <div class='qodef-grid-item'>
            <div id='text-5' class='widget widget_text' data-area='footer_top_area_column_4'>
              <h5 class='qodef-widget-title'>".$this->translate->abune_ol."</h5>
              <div class='textwidget'>
                <div class='wpcf7 no-js' id='wpcf7-f258-o2' lang='en-US' dir='ltr'>
                  <div class='screen-reader-response'>
                    <p role='status' aria-live='polite' aria-atomic='true'></p>
                    <ul></ul>
                  </div>
                  <form action='".BASE_URL."/".$this->lang_slug."' method='post' class='wpcf7-form check_form' >
                        <input type='hidden' name='validate' value='".$this->validate->createToken(BASE_URL)."' />
                        <input type='hidden' name='token' value='".$this->validate->createToken()."' />
                        
                    <div class='qodef-newsletter-cf7'>
                      
                      <div>
                        <span class='wpcf7-form-control-wrap' data-name='your-email'>
                          <input class='wpcf7-form-control wpcf7-text wpcf7-email wpcf7-validates-as-required wpcf7-validates-as-email required'  placeholder='".$this->translate->emailiniz."'  type='email' name='title' />
                        </span>
                      </div>
                      <div>
                        <button id='submit' type='submit' name='subscribe_form' class='wpcf7-form-control wpcf7-submit'>
                          <svg xmlns='http://www.w3.org/2000/svg' xmlns:xlink='http://www.w3.org/1999/xlink' version='1.1' x='0px' y='0px' width='74px' height='40px' viewBox='0 0 74 40' enable-background='new 0 0 74 40' xml:space='preserve'>
                            <g>
                              <circle opacity='0.5' fill='none' stroke='#C28562' cx='71%' cy='50%' r='24%' style=''></circle>
                              <circle fill='none' stroke='#C28562' cx='71%' cy='50%' r='24%'></circle>
                            </g>
                            <polygon fill='#C28562' points='49.525,14.265 48.898,15.044 54.481,19.541 6.444,19.541 6.444,20.541 54.464,20.541 48.901,24.954 49.522,25.737 56.7,20.044 '></polygon>
                          </svg>
                        </button>
                      </div>
                    </div>
                    <div class='wpcf7-response-output' aria-hidden='true'></div>
                  </form>
                </div>
              </div>
            </div>
            <div id='hendon_core_separator-11' class='widget widget_hendon_core_separator' data-area='footer_top_area_column_4'>
              <div class='qodef-shortcode qodef-m  qodef-separator clear '>
                <div class='qodef-m-line' style='width: 1px;border-bottom-width: 1px;margin-top: 10px'></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
 
 
</footer>

<a id='qodef-back-to-top' href='index.html#'>
    <span class='qodef-back-to-top-icon'>
        <svg version='1.1' xmlns='http://www.w3.org/2000/svg' xmlns:xlink='http://www.w3.org/1999/xlink' x='0px'
            y='0px' width='44px' height='44px' viewBox='0 0 44 44' enable-background='new 0 0 44 44'
            xml:space='preserve'>
            <rect x='1.484' y='1.531' fill='none' stroke='#5B5B5B' stroke-miterlimit='10' width='41'
                height='41' />
            <rect x='1.484' y='1.531' fill='none' stroke='#838383' stroke-miterlimit='10' width='41'
                height='41' />
            <polyline fill='none' stroke='#5B5B5B' stroke-miterlimit='10'
                points='16.572,25.293 21.984,18.77 27.397,25.293 ' />
            <polyline fill='none' stroke='#838383' stroke-miterlimit='10'
                points='16.572,25.293 21.984,18.77 27.397,25.293 ' />
        </svg>
    </span>
</a>
		
";

$this->render(['template/request_form']);

echo "
<script src='".JS_URL."sweetalert.min.js'></script>
<script src='".JS_URL."jquery.numeric.min.js'></script>
<script src='".JS_URL."jquery.maskedinput.js'></script>








	<script type='text/javascript' src='".ASSETS."wp-includes/js/jquery/ui/core.min-ver=1.13.2.js'
		id='jquery-ui-core-js'></script>


	<script type='text/javascript'
		src='".ASSETS."wp-content/plugins/hendon-core/assets/plugins/perfect-scrollbar/perfect-scrollbar.jquery.min-ver=6.1.1.js'
		id='perfect-scrollbar-js'></script>


	<script type='text/javascript'
		src='".ASSETS."wp-content/plugins/hendon-core/assets/plugins/tweenmax/tweenmax.min-ver=6.1.1.js'
		id='tweenmax-js'></script>

	<script type='text/javascript' src='".ASSETS."wp-content/themes/hendon/assets/js/main.min-ver=6.1.1.js'
		id='hendon-main-js-js'></script>
	<script type='text/javascript' src='".ASSETS."wp-content/plugins/hendon-core/assets/js/hendon-core.min-ver=6.1.1.js'
		id='hendon-core-script-js'></script>
	<script type='text/javascript' src='".ASSETS."wp-includes/js/hoverIntent.min-ver=1.10.2.js' id='hoverIntent-js'></script>
	<script type='text/javascript'
		src='".ASSETS."wp-content/plugins/hendon-core/assets/plugins/jquery/jquery.easing.1.3-ver=6.1.1.js'
		id='jquery-easing-1.3-js'></script>
	<script type='text/javascript' src='".ASSETS."wp-content/themes/hendon/assets/plugins/appear/jquery.appear-ver=6.1.1.js'
		id='appear-js'></script>
	<script type='text/javascript' src='".ASSETS."wp-content/plugins/elementor/assets/lib/swiper/swiper.min-ver=5.3.6.js'
		id='swiper-js'></script>
	<script type='text/javascript'
		src='".ASSETS."wp-content/themes/hendon/assets/plugins/magnific-popup/jquery.magnific-popup.min-ver=6.1.1.js'
		id='magnific-popup-js'></script>


	<script type='text/javascript' src='".ASSETS."wp-includes/js/jquery/ui/tabs.min-ver=1.13.2.js'
		id='jquery-ui-tabs-js'></script>




	<script type='text/javascript' src='".ASSETS."wp-content/plugins/elementor/assets/js/webpack.runtime.min-ver=3.11.2.js'
		id='elementor-webpack-runtime-js'></script>
	<script type='text/javascript' src='".ASSETS."wp-content/plugins/elementor/assets/js/frontend-modules.min-ver=3.11.2.js'
		id='elementor-frontend-modules-js'></script>

	<script type='text/javascript' id='elementor-frontend-js-before'>
		var elementorFrontendConfig = { 'environmentMode': { 'edit': false, 'wpPreview': false, 'isScriptDebug': false }, 'i18n': { 'shareOnFacebook': 'Share on Facebook', 'shareOnTwitter': 'Share on Twitter', 'pinIt': 'Pin it', 'download': 'Download', 'downloadImage': 'Download image', 'fullscreen': 'Fullscreen', 'zoom': 'Zoom', 'share': 'Share', 'playVideo': 'Play Video', 'previous': 'Previous', 'next': 'Next', 'close': 'Close' }, 'is_rtl': false, 'breakpoints': { 'xs': 0, 'sm': 480, 'md': 768, 'lg': 1025, 'xl': 1440, 'xxl': 1600 }, 'responsive': { 'breakpoints': { 'mobile': { 'label': 'Mobile', 'value': 767, 'default_value': 767, 'direction': 'max', 'is_enabled': true }, 'mobile_extra': { 'label': 'Mobile Extra', 'value': 880, 'default_value': 880, 'direction': 'max', 'is_enabled': false }, 'tablet': { 'label': 'Tablet', 'value': 1024, 'default_value': 1024, 'direction': 'max', 'is_enabled': true }, 'tablet_extra': { 'label': 'Tablet Extra', 'value': 1200, 'default_value': 1200, 'direction': 'max', 'is_enabled': false }, 'laptop': { 'label': 'Laptop', 'value': 1366, 'default_value': 1366, 'direction': 'max', 'is_enabled': false }, 'widescreen': { 'label': 'Widescreen', 'value': 2400, 'default_value': 2400, 'direction': 'min', 'is_enabled': false } } }, 'version': '3.11.2', 'is_static': false, 'experimentalFeatures': { 'landing-pages': true, 'kit-elements-defaults': true }, 'urls': { 'assets': 'https:\/\/hendon.qodeinteractive.com\/wp-content\/plugins\/elementor\/assets\/' }, 'swiperClass': 'swiper-container', 'settings': { 'page': [], 'editorPreferences': [] }, 'kit': { 'global_image_lightbox': 'yes', 'active_breakpoints': ['viewport_mobile', 'viewport_tablet'], 'lightbox_enable_counter': 'yes', 'lightbox_enable_fullscreen': 'yes', 'lightbox_enable_zoom': 'yes', 'lightbox_enable_share': 'yes', 'lightbox_title_src': 'title', 'lightbox_description_src': 'description' }, 'post': { 'id': 395, 'title': 'Hendon%20%E2%80%93%20Single%20Property%20Theme', 'excerpt': '', 'featuredImage': false } };
	</script>
	<script type='text/javascript' src='".ASSETS."wp-content/plugins/elementor/assets/js/frontend.min-ver=3.11.2.js'
		id='elementor-frontend-js'></script>



	<script type='text/javascript' id='hendon-core-elementor-js-extra'>
		/* <![CDATA[ */
		var qodefElementorGlobal = { 'vars': { 'elementorSectionHandler': { '37d9af8': [{ 'url': 'https:\/\/hendon.qodeinteractive.com\/wp-content\/uploads\/2020\/05\/home-1-parallax-1.jpg', 'id': 630, 'size': '' }, ''] } } };
/* ]]> */
	</script>
	<script type='text/javascript'
		src='".ASSETS."wp-content/plugins/hendon-core/inc/plugins/elementor/assets/js/elementor-ver=6.1.1.js'
		id='hendon-core-elementor-js'></script>

	<script id='rs-initialisation-scripts'>
		var tpj = jQuery;

		var revapi12, revapi2;

		if (window.RS_MODULES === undefined) window.RS_MODULES = {};
		if (RS_MODULES.modules === undefined) RS_MODULES.modules = {};
		RS_MODULES.modules['revslider121'] = {
			once: RS_MODULES.modules['revslider121'] !== undefined ? RS_MODULES.modules['revslider121'].once : undefined, init: function () {
				window.revapi12 = window.revapi12 === undefined || window.revapi12 === null || window.revapi12.length === 0 ? document.getElementById('rev_slider_12_1') : window.revapi12;
				if (window.revapi12 === null || window.revapi12 === undefined || window.revapi12.length == 0) { window.revapi12initTry = window.revapi12initTry === undefined ? 0 : window.revapi12initTry + 1; if (window.revapi12initTry < 20) requestAnimationFrame(function () { RS_MODULES.modules['revslider121'].init() }); return; }
				window.revapi12 = jQuery(window.revapi12);
				if (window.revapi12.revolution == undefined) { revslider_showDoubleJqueryError('rev_slider_12_1'); return; }
				revapi12.revolutionInit({
					revapi: 'revapi12',
					sliderLayout: 'fullscreen',
					duration: '4000ms',
					visibilityLevels: '1920,1700,1025,700',
					gridwidth: '1920,1300,700,320',
					gridheight: '1100,600,700,500',
					lazyType: 'all',
					perspectiveType: 'local',
					editorheight: '1100,600,700,500',
					responsiveLevels: '1920,1700,1025,700',
					progressBar: { disableProgressBar: true },
					navigation: {
						onHoverStop: false,
						bullets: {
							enable: true,
							tmp: '<svg class=\'qodef-svg-circle\'><circle cx=\'50%\' cy=\'50%\' r=\'45%\'></circle></svg>',
							style: 'qodef-main-bullets-nav',
							hide_onmobile: true,
							hide_under: 778,
							h_align: 'left',
							v_align: 'center',
							h_offset: 50,
							v_offset: 0,
							direction: 'vertical',
							space: 25
						}
					},
					viewPort: {
						global: true,
						globalDist: '-200px',
						enable: false
					},
					fallbacks: {
						allowHTML5AutoPlayOnAndroid: true
					},
				});

			}
		} // End of RevInitScript

		if (window.RS_MODULES === undefined) window.RS_MODULES = {};
		if (RS_MODULES.modules === undefined) RS_MODULES.modules = {};
		RS_MODULES.modules['revslider22'] = {
			once: RS_MODULES.modules['revslider22'] !== undefined ? RS_MODULES.modules['revslider22'].once : undefined, init: function () {
				window.revapi2 = window.revapi2 === undefined || window.revapi2 === null || window.revapi2.length === 0 ? document.getElementById('rev_slider_2_2') : window.revapi2;
				if (window.revapi2 === null || window.revapi2 === undefined || window.revapi2.length == 0) { window.revapi2initTry = window.revapi2initTry === undefined ? 0 : window.revapi2initTry + 1; if (window.revapi2initTry < 20) requestAnimationFrame(function () { RS_MODULES.modules['revslider22'].init() }); return; }
				window.revapi2 = jQuery(window.revapi2);
				if (window.revapi2.revolution == undefined) { revslider_showDoubleJqueryError('rev_slider_2_2'); return; }
				revapi2.revolutionInit({
					revapi: 'revapi2',
					sliderType: 'hero',
					sliderLayout: 'fullwidth',
					visibilityLevels: '1920,1700,1025,700',
					gridwidth: '1300,1100,600,300',
					gridheight: '900,720,600,435',
					lazyType: 'all',
					perspectiveType: 'local',
					editorheight: '900,720,600,500',
					responsiveLevels: '1920,1700,1025,700',
					progressBar: { disableProgressBar: true },
					navigation: {
						onHoverStop: false
					},
					viewPort: {
						global: true,
						globalDist: '-200px',
						enable: true,
						visible_area: '50px'
					},
					fallbacks: {
						allowHTML5AutoPlayOnAndroid: true
					},
				});

			}
		} // End of RevInitScript

		if (window.RS_MODULES.checkMinimal !== undefined) { window.RS_MODULES.checkMinimal(); };
	</script>
	
	<script>
	    /**/
	    var $ = jQuery.noConflict();
        
        $(window).on('load resize scroll', function (){
           let scroll_top=$(window).scrollTop(),
                web_header=$('#qodef-page-header');
           
           if(scroll_top > 150){
               web_header.addClass('sticky_header');
           }else{
               web_header.removeClass('sticky_header');
           }
        });
        
        $(document).ready(function (){
           $('.open_modal_btn').click(function (e){
                e.preventDefault();
                let current_btn=$(this),
                    href=current_btn.attr('href');
                
                $.fancybox.open({
                    src  : href,
                    type : 'inline',
                    opts : {
                        beforeShow : function(instance, current ){
                            
                        },
                        beforeClose : function (instance, current ){
        
                        },
                        closeExisting : true,
                        touch : false,
                    },
        
                });
                
                return false;
            }); 
        });
        
        /**/
        function alert_fun(message, klass='error', redirect=false) {
            swal({
                title: message,
                text: '',
                icon: klass,
                button: '".$this->translate->close."',
    
            }).then(function(){
    
                if(redirect){
                    window.location.href=redirect;
                }
    
            });
        }
    
        function checkEmail(str) {
    
            var filter = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
    
            if (!filter.test(str.val())) {
    
                str.val('');
                str.focus();
                return false;
            }
        };
        
        $('input[type=email], .email').on('change', function(){
            var bu=$(this);
            checkEmail(bu);
        });
    
    
        $('.tel, input[type=tel]').not('.tel2').mask('(999) 999-99-99');
        
        $('.check_form').submit(function(){
    
            let curr_form=$(this),
                error=false;
    
            curr_form.find('.required').each(function(){
                var bu=$(this),
                    val=bu.val();
    
                if($.trim(val)=='' || val==0  ){
                    error=true;
                    bu.addClass('must_fill').removeClass('req_input_filled');
                }else{
                    bu.removeClass('must_fill').addClass('req_input_filled');
                }
    
                bu.change(function(){
                    let new_val=bu.val();
    
                    if($.trim(new_val) =='' || new_val==0){
                        bu.addClass('must_fill').removeClass('req_input_filled');
                        
                    }else{
                        bu.removeClass('must_fill').addClass('req_input_filled');
                        
                    }
                });
            });
    
            
            if(!error && curr_form.find('.g-recaptcha').length > 0){
                if ( Boolean(grecaptcha.getResponse().length)){
                    return true;
                } else {
                    alert_fun('".$this->translate->v_form."', 'error');
                    return false;
                }
            }
            
    
            if(!error){
                
                return true;
    
            }else {
                alert_fun('".$this->translate->fill_req_field."', 'error');
                return false;
            }
    
    
    
            return false;
        });
    
        $('.required').change(function(){
            let bu=$(this),
                new_val=bu.val();
    
            if($.trim(new_val) =='' || new_val==0){
                bu.addClass('must_fill').removeClass('req_input_filled');
            }else{
                bu.removeClass('must_fill').addClass('req_input_filled');
            }
        });
    </script>

<script src='https://www.google.com/recaptcha/api.js?hl=".$this->model_lang."' async='async'></script>
";

if(isset($this->user_info->show_alert)){ echo "<script> alert_fun('".$this->user_info->message."', '".$this->user_info->type."', '".$this->user_info->redirect."'); </script> "; }



$link=BASE_URL.'/'.$this->lang_slug;

if(isset($this->post->link)){
    $link=$this->post->link;
}

echo '
<form action="'.$link.'" method="post" target="_blank" >
    <input type="hidden" name="validate" value="'.$this->validate->createToken(BASE_URL).'" />
    <input type="hidden" name="token" value="'.$this->validate->createToken().'" />
    <input type="hidden" name="g-recaptcha-response" class="g-recaptcha-response" />
    <input type="hidden" name="page_link" value="'.$link.'" />

    <button class="wp_chat_btn" type="submit" name="wp_click_history">
        <div class="circles">
          <div class="circle1"></div>
          <div class="circle2"></div>
          <div class="circle3"></div>
        </div>
        <svg width="48" height="48" viewBox="0 0 48 48" fill="none" >
        <rect x="3" y="3" width="42" height="42" rx="21" fill="#26D367"></rect>
<circle cx="24.218" cy="23.013" r="13.013" fill="#fff"></circle>
        <path d="M14.535 37.607a.142.142 0 01-.205-.15l1.107-6.7a.142.142 0 01.225-.09l4.96 3.652a.142.142 0 01-.02.241l-6.067 3.047z" fill="#fff"></path>
        <circle cx="24.218" cy="23.186" r="10.672" fill="#26D367"></circle><path d="M16.751 34.704a.143.143 0 01-.206-.152l.893-5.4a.142.142 0 01.225-.091l4 2.945a.142.142 0 01-.02.242l-4.892 2.456z" fill="#26D367"></path>
        <path d="M23.449 24.247c-1.331-1.046-2.63-2.287-2.15-2.896.688-.872 1.308-1.433-.276-2.988s-2.348-.125-3.013.719c-.768.974.442 4.122 4.031 6.951 3.589 2.83 6.933 3.27 7.701 2.295.664-.846 1.873-1.92-.006-3.097s-2.28-.442-2.966.429c-.483.61-1.993-.364-3.321-1.413z" fill="#fff"></path>
        </svg>
    </button>

</form>
';


echo "
</body>
</html>
";

?>
