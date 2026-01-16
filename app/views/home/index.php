<?php

if(!defined('check')){exit;}

$sliders=$this->data->sliders;
$welcome_info=$this->data->welcome_info;
$general_info=$this->data->general_info;
$explore_info=$this->data->explore_info;
$buy_or_sell=$this->data->buy_or_sell;
$apartments=$this->data->apartments;
$superiority=$this->data->superiority;

echo "
<div id='qodef-home-page' class='qodef-content-full-width'>
    <main id='qodef-page-content' class='qodef-grid qodef-layout--template '>
        <div class='qodef-grid-inner clear'>
            <div class='qodef-grid-item qodef-page-content-section qodef-col--12'>
                <div data-elementor-type='wp-page' data-elementor-id='395' class='elementor elementor-395'>
                    <div class='elementor-inner'>
                        <div class='elementor-section-wrap'>

<section class='elementor-section elementor-top-section elementor-element elementor-element-96014c9 elementor-section-full_width elementor-section-height-default elementor-section-height-default qodef-elementor-content-no' data-id='96014c9' data-element_type='section'>
  <div class='elementor-container elementor-column-gap-no'>
    <div class='elementor-row'>
      <div class='elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-9fce07f' data-id='9fce07f' data-element_type='column'>
        <div class='elementor-column-wrap elementor-element-populated'>
          <div class='elementor-widget-wrap'>
            <div class='elementor-element elementor-element-0a23140 elementor-widget elementor-widget-slider_revolution' data-id='0a23140' data-element_type='widget' data-widget_type='slider_revolution.default'>
              <div class='elementor-widget-container'>
                <div class='wp-block-themepunch-revslider'>
                  <p class='rs-p-wp-fix'></p>
                  <rs-module-wrap id='rev_slider_12_1_wrapper' data-source='gallery' style='visibility:hidden;background:transparent;padding:0;'>
                    <rs-module id='rev_slider_12_1' style='' data-version='6.6.11'>
                      <rs-slides style='overflow: hidden; position: absolute;'>
                        ";

                        foreach ($sliders as $k => $v){
                            $right_img=$v->metas->image_right->{0};

                            echo "
                                <rs-slide style='position: absolute;' data-key='rs-" . $v->id . "' data-title='" . $v->title . "' data-thumb='" . $v->featured . "' data-anim='ms:1000;r:0;' data-in='o:0;' data-out='a:false;'>
                                  <img decoding='async' src='".ASSETS."wp-content/plugins/revslider/public/assets/assets/dummy.png' alt='e' title='' width='1920' height='1100' class='rev-slidebg tp-rs-img rs-lazyload' data-lazyload='" . $v->featured . "' data-bg='p:left bottom;' data-panzoom='d:10000;ss:100%;se:108%;' data-no-retina>
                                  <rs-layer id='slider-layer-" . $v->id . "' data-type='image' data-rsp_ch='on' data-xy='x:r;xo:0,-210px,-500px,-280px;y:m;yo:0,0,0,-4px;' data-text='w:normal;s:20,13,7,4;l:0,16,8,6;' data-dim='w:862px,784px,815px,533px;h:1100px,1000px,1040px,680px;' data-basealign='slide' data-frame_0='x:right;o:1;' data-frame_1='st:290;sp:1000;sR:290;' data-frame_999='x:right;o:1;st:w;sp:1000;' style='z-index:8;'>
                                    <img decoding='async' src='".ASSETS."wp-content/plugins/revslider/public/assets/assets/dummy.png' alt='e' class='tp-rs-img rs-lazyload' width='862' height='1100' data-lazyload='".$right_img."' data-no-retina>
                                  </rs-layer>
                                </rs-slide>
                            ";
                        }

                        echo "
                      </rs-slides>
                      <rs-static-layers>
                        ";

                        foreach ($sliders as $k => $v){
                            echo "
                                <rs-layer id='slider-12-slide-12-layer-3' class='rs-layer-static' data-type='text' data-xy='x:c;y:m;yo:-15px,-45px,-32px,28px;' data-text='w:normal;s:150,120,90,48;l:160,120,95,50;ls:25px,16px,15px,7px;' data-rsp_bd='off' data-onslides='s:1;' data-frame_0='x:-50,-33,-17,-7;' data-frame_1='st:500;sp:1000;sR:500;' data-frame_999='o:0;st:w;sR:4500;' style='z-index:5;font-family:' Cormorant Garamond';text-transform:uppercase;'>" . $v->title . " </rs-layer>
                                <rs-layer id='slider-12-slide-12-layer-5' class='rs-layer-static' data-type='text' data-color='#d7926b' data-xy='x:c;y:m;yo:103px,48px,56px,77px;' data-text='w:normal;s:15;l:31,31,31,28;ls:12px,12px,12px,8px;fw:500;a:center;' data-dim='w:640px,560px,550px,320px;' data-vbility='t,t,t,f' data-rsp_bd='off' data-onslides='s:1;' data-frame_0='y:50,33,17,7;' data-frame_1='st:800;sp:1000;sR:800;' data-frame_999='o:0;st:w;sR:4200;' style='z-index:10;font-family:' Raleway';text-transform:uppercase;'>" . $v->excerpt . "</rs-layer>
                            ";
                        }

                        echo "
                        <rs-layer id='slider-12-slide-12-layer-7' class='qodef-rev-scroll-down-button rs-layer-static' data-type='text' data-xy='x:c;y:b;yo:116px,125px,116px,116px;' data-text='w:normal;s:24,16,8,4;l:29,19,10,6;' data-dim='w:50px;h:50px;' data-vbility='t,t,t,f' data-actions='o:click;a:scrollbelow;sp:1000ms;e:power2.inOut;' data-basealign='slide' data-rsp_o='off' data-rsp_bd='off' data-btrans='rZ:90;' data-onslides='s:1;' data-frame_999='o:0;st:w;' style='z-index:13;font-family:' Roboto';'>
                          <a class='qodef-shortcode qodef-m  qodef-button qodef-layout--minimal  qodef-html--link' href='#none' target='_self'>
                            <svg xmlns='http://www.w3.org/2000/svg' xmlns:xlink='http://www.w3.org/1999/xlink' version='1.1' x='0px' y='0px' width='74px' height='40px' viewBox='0 0 74 40' enable-background='new 0 0 74 40' xml:space='preserve'>
                              <g>
                                <circle opacity='0.5' fill='none' stroke='#C28562' cx='71%' cy='50%' r='24%' style=''></circle>
                                <circle fill='none' stroke='#C28562' cx='71%' cy='50%' r='24%'></circle>
                              </g>
                              <polygon fill='#C28562' points='49.525,14.265 48.898,15.044 54.481,19.541 6.444,19.541 6.444,20.541 54.464,20.541 48.901,24.954 49.522,25.737 56.7,20.044 '></polygon>
                            </svg>
                          </a>
                        </rs-layer>
                      </rs-static-layers>
                    </rs-module>
                    <script>
                      setREVStartSize({
                        c: 'rev_slider_12_1',
                        rl: [1920, 1700, 1025, 700],
                        el: [1100, 600, 700, 500],
                        gw: [1920, 1300, 700, 320],
                        gh: [1100, 600, 700, 500],
                        type: 'standard',
                        justify: '',
                        layout: 'fullscreen',
                        offsetContainer: '',
                        offset: '',
                        mh: '0'
                      });
                      if (window.RS_MODULES !== undefined && window.RS_MODULES.modules !== undefined && window.RS_MODULES.modules['revslider121'] !== undefined) {
                        window.RS_MODULES.modules['revslider121'].once = false;
                        window.revapi12 = undefined;
                        if (window.RS_MODULES.checkMinimal !== undefined) window.RS_MODULES.checkMinimal()
                      }
                    </script>
                  </rs-module-wrap>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class='elementor-section elementor-top-section elementor-element elementor-element-6c53bab elementor-section-full_width qodef-elementor-content-grid elementor-section-height-default elementor-section-height-default' data-id='6c53bab' data-element_type='section' id='first-section'>
  <div class='elementor-container elementor-column-gap-no'>
    <div class='elementor-row'>
      <div class='elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-d822655' data-id='d822655' data-element_type='column'>
        <div class='elementor-column-wrap elementor-element-populated'>
          <div class='elementor-widget-wrap'>
            <div class='elementor-element elementor-element-af56943 elementor-widget elementor-widget-hendon_core_section_title' data-id='af56943' data-element_type='widget' data-widget_type='hendon_core_section_title.default'>
              <div class='elementor-widget-container'>
                <div class='qodef-shortcode qodef-m  qodef-section-title qodef-alignment--left qodef-title-break--disabled'>
                  <h3 class='qodef-m-title'>".$welcome_info->title."</h3>
                  <p class='qodef-m-text' style='margin-top: 28px'>".$welcome_info->excerpt."</p>
                </div>
              </div>
            </div>
            <div class='elementor-element elementor-element-7ae3059 elementor-widget elementor-widget-hendon_core_button' data-id='7ae3059' data-element_type='widget' data-widget_type='hendon_core_button.default'>
              <div class='elementor-widget-container'>
                <a class='qodef-shortcode qodef-m  qodef-button qodef-layout--minimal  qodef-html--link' href='#' target='_self' style=''>
                  <svg xmlns='http://www.w3.org/2000/svg' xmlns:xlink='http://www.w3.org/1999/xlink' version='1.1' x='0px' y='0px' width='74px' height='40px' viewBox='0 0 74 40' enable-background='new 0 0 74 40' xml:space='preserve'>
                    <g>
                      <circle opacity='0.5' fill='none' stroke='#C28562' cx='71%' cy='50%' r='24%' style=''></circle>
                      <circle fill='none' stroke='#C28562' cx='71%' cy='50%' r='24%'></circle>
                    </g>
                    <polygon fill='#C28562' points='49.525,14.265 48.898,15.044 54.481,19.541 6.444,19.541 6.444,20.541 54.464,20.541 48.901,24.954 49.522,25.737 56.7,20.044 '></polygon>
                  </svg>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class='elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-844f5fc' data-id='844f5fc' data-element_type='column'>
        <div class='elementor-column-wrap elementor-element-populated'>
          <div class='elementor-widget-wrap'>
            <div class='elementor-element elementor-element-2c41a7a elementor-widget elementor-widget-hendon_core_stacked_images' data-id='2c41a7a' data-element_type='widget' data-widget_type='hendon_core_stacked_images.default'>
              <div class='elementor-widget-container'>
                <div class='qodef-shortcode qodef-m  qodef-stacked-images qodef-layout--default qodef-image-outline qodef-image-outline-left   qodef-stacked-image-right'>
                  <div class='qodef-m-images'>
                    <img width='530' height='620' src='".$welcome_info->featured."' class='qodef-e-image qodef--main' alt='a' decoding='async' loading='lazy' />
                    <div class='qodef-stack-image-holder' style='top: 23%;left: 40%'>
                      <div class='qodef-stack-image-holder-inner'>
                        <div class='qodef-stack-image-img-holder'>
                          <img width='433' height='536' src='".$welcome_info->metas->gallery->{0}."' class='qodef-e-image qodef--stack' alt='a' decoding='async' loading='lazy' />
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class='elementor-section elementor-top-section elementor-element elementor-element-6386d90 elementor-section-full_width qodef-elementor-content-grid elementor-section-height-default elementor-section-height-default' data-id='6386d90' data-element_type='section' data-settings='{&quot;background_background&quot;:&quot;classic&quot;}'>
  <div class='elementor-container elementor-column-gap-no'>
    <div class='elementor-row'>
    ";

    foreach ($general_info as $k => $v){
        echo "
            <div class='elementor-column elementor-col-25 elementor-top-column elementor-element elementor-element-aca1313' data-id='aca1313' data-element_type='column'>
            <div class='elementor-column-wrap elementor-element-populated'>
              <div class='elementor-widget-wrap'>
                <div class='elementor-element elementor-element-e71ba05 elementor-widget elementor-widget-hendon_core_counter' data-id='e71ba05' data-element_type='widget' data-widget_type='hendon_core_counter.default'>
                  <div class='elementor-widget-container'>
                    <div class='qodef-shortcode qodef-m  qodef-counter qodef-layout--simple' data-start-digit='400' data-end-digit='".$v->metas->count."'>
                      <div class='qodef-m-digit-wrapper-holder'>
                        <div class='qodef-m-digit-wrapper'>
                          <span class='qodef-m-digit'></span>
                        </div>
                        <div class='qodef-m-title-holder'>
                          <h6 class='qodef-m-title'>".$v->title."</h6>
                        </div>
                      </div>
                      <div class='qodef-m-content'></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        ";
    }

  echo "    
    </div>
  </div>
</section>									
										
<section class='elementor-section elementor-top-section elementor-element elementor-element-b90ee22 elementor-section-full_width elementor-section-content-middle elementor-section-height-default elementor-section-height-default qodef-elementor-content-no' data-id='b90ee22' data-element_type='section'>
  <div class='elementor-container elementor-column-gap-no'>
    <div class='elementor-row'>
      <div class='elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-409cb69' data-id='409cb69' data-element_type='column' data-settings='{&quot;background_background&quot;:&quot;classic&quot;}'>
        <div class='elementor-column-wrap elementor-element-populated' style='background-image:url(".$explore_info->featured.")'>
          <div class='elementor-widget-wrap'>
            <div class='elementor-element elementor-element-dd8d24f elementor-widget__width-auto elementor-widget elementor-widget-hendon_core_video_button' data-id='dd8d24f' data-element_type='widget' data-widget_type='hendon_core_video_button.default'>
              <div class='elementor-widget-container'>
                <div class='qodef-shortcode qodef-m  qodef-video-button '>
                  <div class='qodef-m-image'></div>
                  <a itemprop='url' class='qodef-m-play qodef-magnific-popup qodef-popup-item' href='".$explore_info->metas->link."' data-type='iframe'>
                    <span class='qodef-m-play-inner'>
                      <svg version='1.1' xmlns='http://www.w3.org/2000/svg' xmlns:xlink='http://www.w3.org/1999/xlink' x='0px' y='0px' width='110px' height='110px' viewBox='0 0 110 110' enable-background='new 0 0 110 110' xml:space='preserve'>
                        <circle fill='#FFFFFF' cx='55.077' cy='55.533' r='50' />
                        <polygon fill='#C28562' points='51.073,65.258 63.081,55.641 51.073,45.809 ' />
                        <circle opacity='0.5' fill='none' stroke='#C28562' cx='50%' cy='50%' r='42%'></circle>
                        <circle fill='none' stroke='#C28562' cx='50%' cy='50%' r='42%'></circle>
                      </svg>
                    </span>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class='elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-e5d9b83' data-id='e5d9b83' data-element_type='column'>
        <div class='elementor-column-wrap elementor-element-populated'>
          <div class='elementor-widget-wrap'>
            <div class='elementor-element elementor-element-7c232c4 elementor-widget elementor-widget-hendon_core_section_title' data-id='7c232c4' data-element_type='widget' data-widget_type='hendon_core_section_title.default'>
              <div class='elementor-widget-container'>
                <div class='qodef-shortcode qodef-m  qodef-section-title qodef-alignment--left '>
                  <h3 class='qodef-m-title'>".$explore_info->title."</h3>
                  <p class='qodef-m-text' style='margin-top: 28px'>".$explore_info->excerpt."</p>
                </div>
              </div>
            </div>
            <section class='elementor-section elementor-inner-section elementor-element elementor-element-79d1a1e elementor-section-full_width elementor-section-height-default elementor-section-height-default qodef-elementor-content-no' data-id='79d1a1e' data-element_type='section'>
              <div class='elementor-container elementor-column-gap-no'>
                <div class='elementor-row'>
                  <div class='elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-b65a22a' data-id='b65a22a' data-element_type='column'>
                    <div class='elementor-column-wrap elementor-element-populated' >
                      <div class='elementor-widget-wrap'>
                        ";

                        foreach ($explore_info->metas->specs as $k => $v){
                            echo "
                                <div class='elementor-element elementor-element-beb1952 elementor-widget elementor-widget-hendon_core_icon_list_item' data-id='beb1952' data-element_type='widget' data-widget_type='hendon_core_icon_list_item.default'>
                                  <div class='elementor-widget-container'>
                                    <div class='qodef-icon-list-item qodef-icon--icon-pack' style='margin-bottom: 18px'>
                                      <p class='qodef-e-title'>
                                        <span class='qodef-e-title-inner'>
                                          <span class='qodef-shortcode qodef-m  qodef-icon-holder qodef-size--default qodef-layout--normal'>
                                            <span class='qodef-icon-elegant-icons arrow_carrot-right qodef-icon qodef-e' style=''></span>
                                          </span>
                                          <span class='qodef-e-title-text'>".$v->{1}->{0}."</span>
                                        </span>
                                      </p>
                                    </div>
                                  </div>
                                </div>
                            ";
                        }

                        echo "
                      </div>
                    </div>
                  </div>
                 
                </div>
              </div>
            </section>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>									

<section style='background-image:url(".$buy_or_sell->featured.")' class='buy_or_sell_section elementor-section elementor-top-section elementor-element elementor-element-e8cc071 elementor-section-full_width qodef-elementor-content-grid elementor-section-height-default elementor-section-height-default' data-id='e8cc071' data-element_type='section' data-settings='{&quot;background_background&quot;:&quot;classic&quot;}'>
  <div class='elementor-container elementor-column-gap-no'>
    <div class='elementor-row'>
      <div class='elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-2828b02' data-id='2828b02' data-element_type='column'>
        <div class='elementor-column-wrap elementor-element-populated'>
          <div class='elementor-widget-wrap'>
            <div class='elementor-element elementor-element-9ac032b elementor-widget elementor-widget-hendon_core_section_title' data-id='9ac032b' data-element_type='widget' data-widget_type='hendon_core_section_title.default'>
              <div class='elementor-widget-container'>
                <div class='qodef-shortcode qodef-m  qodef-section-title qodef-alignment--center '>
                  <h2 class='qodef-m-title' style='color: #FFFFFF'>".$buy_or_sell->title."</h2>
                  <p class='qodef-m-text' style='color: #FFFFFF'>".$buy_or_sell->excerpt."</p>
                </div>
              </div>
            </div>
            <div class='elementor-element elementor-element-8714846 elementor-widget__width-auto elementor-widget elementor-widget-hendon_core_button' data-id='8714846' data-element_type='widget' data-widget_type='hendon_core_button.default'>
              <div class='elementor-widget-container'>
                <a class='qodef-shortcode qodef-m  qodef-button qodef-layout--filled  qodef-html--link open_modal_btn' href='#request_form' target='_self' data-hover-color='#C28562' data-border-color='rgba(194, 133, 98, 0.5)' data-hover-background-color='#FFFFFF' data-hover-border-color='#C28562' style='color: #C28562;background-color: #FFFFFF;border-color: rgba(194, 133, 98, 0.5)'>
                  <span class='qodef-m-text'>".$this->translate->sorgu_gonder."</span>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>									
                                    
<section class='elementor-section elementor-top-section elementor-element elementor-element-6d19486 elementor-section-full_width qodef-elementor-content-grid elementor-section-height-default elementor-section-height-default' data-id='6d19486' data-element_type='section'>
  <div class='elementor-container elementor-column-gap-no'>
    <div class='elementor-row'>
      <div class='elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-f788504' data-id='f788504' data-element_type='column'>
        <div class='elementor-column-wrap elementor-element-populated'>
          <div class='elementor-widget-wrap'>
            <div class='elementor-element elementor-element-4a4387a elementor-widget elementor-widget-hendon_core_section_title' data-id='4a4387a' data-element_type='widget' data-widget_type='hendon_core_section_title.default'>
              <div class='elementor-widget-container'>
                <div class='qodef-shortcode qodef-m  qodef-section-title qodef-alignment--center '>
                  <h2 class='qodef-m-title'>".$this->translate->menziller_ile_tanis_olun."</h2>
                  <p class='qodef-m-text'></p>
                </div>
              </div>
            </div>
            <div class='elementor-element elementor-element-b6958b9 elementor-widget elementor-widget-hendon_core_apartment_list' data-id='b6958b9' data-element_type='widget' data-widget_type='hendon_core_apartment_list.default'>
              <div class='elementor-widget-container'>
                <div class='qodef-shortcode qodef-m  qodef-apartment-list qodef-item-layout--info-below-with-feature-titles qodef-grid qodef-layout--columns  qodef-gutter--normal qodef-col-num--3 qodef-item-layout--info-below-with-feature-titles qodef--no-bottom-space qodef-pagination--off qodef-responsive--custom qodef-col-num--1440--3 qodef-col-num--1366--3 qodef-col-num--1024--2 qodef-col-num--768--2 qodef-col-num--680--1 qodef-col-num--480--1' data-options='{&quot;plugin&quot;:&quot;hendon_core&quot;,&quot;module&quot;:&quot;plugins\/property\/post-types\/apartment\/shortcodes&quot;,&quot;shortcode&quot;:&quot;apartment-list&quot;,&quot;post_type&quot;:&quot;apartment-item&quot;,&quot;next_page&quot;:&quot;2&quot;,&quot;max_pages_num&quot;:0,&quot;layout&quot;:&quot;info-below-with-feature-titles&quot;,&quot;title_tag&quot;:&quot;h5&quot;,&quot;behavior&quot;:&quot;columns&quot;,&quot;images_proportion&quot;:&quot;full&quot;,&quot;columns&quot;:&quot;3&quot;,&quot;columns_responsive&quot;:&quot;custom&quot;,&quot;columns_1440&quot;:&quot;3&quot;,&quot;columns_1366&quot;:&quot;3&quot;,&quot;columns_1024&quot;:&quot;2&quot;,&quot;columns_768&quot;:&quot;2&quot;,&quot;columns_680&quot;:&quot;1&quot;,&quot;columns_480&quot;:&quot;1&quot;,&quot;space&quot;:&quot;normal&quot;,&quot;posts_per_page&quot;:&quot;-1&quot;,&quot;orderby&quot;:&quot;date&quot;,&quot;order&quot;:&quot;ASC&quot;,&quot;additional_params&quot;:&quot;tax&quot;,&quot;tax&quot;:&quot;apartment-category&quot;,&quot;tax_slug&quot;:&quot;condo&quot;,&quot;pagination_type&quot;:&quot;no-pagination&quot;,&quot;object_class_name&quot;:&quot;HendonCoreApartmentListShortcode&quot;,&quot;additional_query_args&quot;:{&quot;tax_query&quot;:[{&quot;taxonomy&quot;:&quot;apartment-category&quot;,&quot;field&quot;:&quot;slug&quot;,&quot;terms&quot;:&quot;condo&quot;}]},&quot;query_array&quot;:{&quot;post_status&quot;:&quot;publish&quot;,&quot;post_type&quot;:&quot;apartment-item&quot;,&quot;posts_per_page&quot;:&quot;-1&quot;,&quot;orderby&quot;:&quot;date&quot;,&quot;order&quot;:&quot;ASC&quot;,&quot;ignore_sticky_posts&quot;:1,&quot;paged&quot;:1,&quot;tax_query&quot;:[{&quot;taxonomy&quot;:&quot;apartment-category&quot;,&quot;field&quot;:&quot;slug&quot;,&quot;terms&quot;:&quot;condo&quot;}]},&quot;item_classes&quot;:&quot;qodef-e qodef-grid-item&quot;,&quot;posts_count&quot;:6,&quot;space_value&quot;:15}'>
                  <div class='qodef-grid-inner clear'>
                    ";

                        foreach ($apartments as $k => $v){
                            echo  "
                                <article class='qodef-e qodef-grid-item qodef-item--full post-2007 apartment-item type-apartment-item status-publish has-post-thumbnail hentry apartment-category-condo'>
                                  <div class='qodef-e-inner'>
                                    <div class='qodef-e-image'>
                                      <div class='qodef-e-media-image'>
                                        <a itemprop='url' href='".$this->getSlug(8, 11)."'>
                                          <img loading='lazy' width='800' height='610' src='".$v->featured."' alt='".$v->title."' title='".$v->title."' class='attachment-full size-full wp-post-image'  decoding='async'  />
                                        </a>
                                      </div>
                                    </div>
                                    <div class='qodef-e-content'>
                                      <div class='qodef-e-content-inner'>
                                        <h5 itemprop='name' class='qodef-e-title entry-title'>
                                          <a itemprop='url' class='qodef-e-title-link' href='".$v->link."'>".$v->title."</a>
                                        </h5>
                                      </div>
                                    </div>
                                  </div>
                                </article>
                            ";
                        }

                    echo "
                  </div>
                </div>
              </div>
            </div>
            <div class='elementor-element elementor-element-7c4e72b elementor-widget__width-auto elementor-widget elementor-widget-hendon_core_button' data-id='7c4e72b' data-element_type='widget' data-widget_type='hendon_core_button.default'>
              <div class='elementor-widget-container'>
                <a class='qodef-shortcode qodef-m  qodef-button qodef-layout--outlined  qodef-html--link ' href='".$this->getSlug(8, 11)."' >
                  <span class='qodef-m-text'>".$this->translate->butun_menziller."</span>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>								
										
								
<section class='elementor-section elementor-top-section elementor-element elementor-element-cad0a01 elementor-section-full_width qodef-elementor-content-grid elementor-section-height-default elementor-section-height-default' data-id='cad0a01' data-element_type='section' data-settings='{&quot;background_background&quot;:&quot;classic&quot;}'>
  <div class='elementor-container elementor-column-gap-no'>
    <div class='elementor-row'>
      ";

        foreach ($superiority as $k => $v){
            echo "
              <div class='elementor-column elementor-col-16 elementor-top-column elementor-element elementor-element-5c45cad' data-id='5c45cad' data-element_type='column'>
                <div class='elementor-column-wrap elementor-element-populated'>
                  <div class='elementor-widget-wrap'>
                    <div class='elementor-element elementor-element-7dc04fd elementor-widget elementor-widget-hendon_core_icon_with_text' data-id='7dc04fd' data-element_type='widget' data-widget_type='hendon_core_icon_with_text.default'>
                      <div class='elementor-widget-container'>
                        <div class='qodef-shortcode qodef-m  qodef-icon-with-text qodef-layout--content-in-box qodef--custom-icon '>
                          <a itemprop='url' class='qodef-m-icon-link' href='index.html#' target='_self'>
                            <div class='qodef-m-icon-wrapper'>
                              <img width='55' height='54' src='".$v->featured."' class='attachment-full size-full' alt='a' decoding='async' loading='lazy' />
                            </div>
                            <div class='qodef-m-content'>
                              <h5 class='qodef-m-title' style='color: #FFFFFF'>
                                <span class='qodef-m-title-text'>".$v->title."</span>
                              </h5>
                            </div>
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
          ";
        }


    echo "     
    </div>
  </div>
</section>		
";
