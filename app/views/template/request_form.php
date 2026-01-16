<?php


if(!defined('check')){exit;}

$slug=$this->slug ?? '';

echo "
<div class='request_form' id='request_form'>
    <div class='elementor-widget-wrap'>
      <div class='elementor-element elementor-element-d80b821 elementor-widget elementor-widget-hendon_core_section_title' data-id='d80b821' data-element_type='widget' data-widget_type='hendon_core_section_title.default'>
        <div class='elementor-widget-container'>
          <div class='qodef-shortcode qodef-m  qodef-section-title qodef-alignment--center '>
            <h2 class='qodef-m-title'>".$this->translate->zeng_sifarisi."</h2>
          </div>
        </div>
      </div>
      <div class='elementor-element elementor-element-6806480 elementor-widget elementor-widget-wp-widget-hendon_core_contact_form_7' data-id='6806480' data-element_type='widget' data-widget_type='wp-widget-hendon_core_contact_form_7.default'>
        <div class='elementor-widget-container'>
          <div class='qodef-contact-form-7'>
            <div class='wpcf7 js' id='wpcf7-f260-p1239-o1' lang='en-US' dir='ltr'>
              
              <form action='".BASE_URL."/".$slug."' method='post' class='wpcf7-form init demo check_form' autocomplete='off'>
                 <input type='hidden' name='validate' value='".$this->validate->createToken(BASE_URL)."' />
                <input type='hidden' name='token' value='".$this->validate->createToken()."' /> 
                
                
                <div class='qodef-main-cf7 qodef-grid qodef-layout--template'>
                  <div class='qodef-grid-inner'>
                    <div class='qodef-grid-item qodef-col--12'>
                      <span class='wpcf7-form-control-wrap' >
                        <input  class='wpcf7-form-control wpcf7-text required' placeholder='".$this->translate->ad."'  type='text' name='title'>
                      </span>
                    </div>
                    <div class='qodef-grid-item qodef-col--12'>
                      <span class='wpcf7-form-control-wrap' >
                        <input class='wpcf7-form-control wpcf7-text  required' placeholder='".$this->translate->telefon_nomreniz."' type='tel' name='meta[1]'>
                      </span>
                    </div>
                    <div class='qodef-grid-item qodef-col--12'>
                      <span class='wpcf7-form-control-wrap' >
                        <input class='wpcf7-form-control wpcf7-text required' min='".date('Y-d-m')."T".date('H:i:s')."' type='datetime-local' placeholder='".$this->translate->zeng_saati."' name='meta[2]'>
                      </span>
                    </div>
                  </div>
                  <div class='qodef-grid-item qodef-col--12'>
                    <span class='wpcf7-form-control-wrap' >
                      <textarea cols='40' rows='10' class='wpcf7-form-control wpcf7-textarea'  placeholder='".$this->translate->qeyd."' name='content'></textarea>
                    </span>
                  </div>
                  
                  <div class='qodef-grid-item qodef-col--12'>
                     <div class='g-recaptcha' data-sitekey='".SITE_KEY."' ></div>
                  </div>
                  
                  <div class='qodef-grid-item qodef-col--12'>
                    <button class='wpcf7-form-control wpcf7-submit qodef-button qodef-size--normal qodef-type--filled qodef-m qodef-layout--borders-animated' type='submit' name='request_call_form'>
                      <span class='qodef-border-holder'>
                        <span class='qodef-top-border'></span>
                        <span class='qodef-right-border'></span>
                        <span class='qodef-bottom-border'></span>
                        <span class='qodef-left-border'></span>
                      </span>
                      <span class='qodef-m-text'>".$this->translate->gonder."</span>
                    </button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
</div>
";