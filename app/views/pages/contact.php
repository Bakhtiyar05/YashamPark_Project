<?php

if(!defined('check')){exit;}

$post=$this->post;

$this->render(['template/page_header']);

echo "
<link rel='stylesheet' id='elementor-post-1239-css'
		href='".ASSETS."wp-content/uploads/elementor/css/post-1239-ver=1677495069.css' type='text/css' media='all' />

<div id='qodef-page-outer'>
  <div id='qodef-page-inner' class='qodef-content-full-width contact_page'>
    <main id='qodef-page-content' class='qodef-grid qodef-layout--template '>
      <div class='qodef-grid-inner clear'>
        <div class='qodef-grid-item qodef-page-content-section qodef-col--12'>
          <div data-elementor-type='wp-page' data-elementor-id='1239' class='elementor elementor-1239'>
            <div class='elementor-inner'>
              <div class='elementor-section-wrap'>
                
                <section class='elementor-section elementor-top-section elementor-element elementor-element-635e73a elementor-section-full_width qodef-elementor-content-grid elementor-section-height-default elementor-section-height-default' data-id='635e73a' data-element_type='section'>
                  <div class='elementor-container elementor-column-gap-no'>
                    <div class='elementor-row'>
                      <div class='elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-b13a51c' data-id='b13a51c' data-element_type='column' data-settings='{&quot;background_background&quot;:&quot;classic&quot;}'>
                        <div class='elementor-column-wrap elementor-element-populated'>
                          <div class='elementor-widget-wrap'>
                            <div class='elementor-element elementor-element-d80b821 elementor-widget elementor-widget-hendon_core_section_title' data-id='d80b821' data-element_type='widget' data-widget_type='hendon_core_section_title.default'>
                              <div class='elementor-widget-container'>
                                <div class='qodef-shortcode qodef-m  qodef-section-title qodef-alignment--center '>
                                  <h2 class='qodef-m-title'>".$this->translate->elaqe_formu."</h2>
                                </div>
                              </div>
                            </div>
                            <div class='elementor-element elementor-element-6806480 elementor-widget elementor-widget-wp-widget-hendon_core_contact_form_7' data-id='6806480' data-element_type='widget' data-widget_type='wp-widget-hendon_core_contact_form_7.default'>
                              <div class='elementor-widget-container'>
                                <div class='qodef-contact-form-7'>
                                  <div class='wpcf7 no-js' id='wpcf7-f260-p1239-o1' lang='en-US' dir='ltr'>
                                    <div class='screen-reader-response'>
                                      <p role='status' aria-live='polite' aria-atomic='true'></p>
                                      <ul></ul>
                                    </div>
                                   <form action='".$post->link."' method='post' class='wpcf7-form init demo check_form' autocomplete='off'>
                                     <input type='hidden' name='validate' value='".$this->validate->createToken(BASE_URL)."' />
                                    <input type='hidden' name='token' value='".$this->validate->createToken()."' />
                                      
                                      <div class='qodef-main-cf7 qodef-grid qodef-layout--template'>
                                        <div class='qodef-grid-inner'>
                                          <div class='qodef-grid-item qodef-col--12'>
                                            <span class='wpcf7-form-control-wrap' >
                                                <select class='wpcf7-form-control wpcf7-select required' name='cat_id'>
                                                    <option value='' >".$this->translate->movzu."</option>
                                                ";
                                                    foreach ($this->data->categories as $k => $v){
                                                        echo "<option value='".$v->id."'>".$v->title."</option>";
                                                    }
                                                echo "
                                                </select>
                                              </span>
                                          </div>
                                        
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
                                                <input class='wpcf7-form-control wpcf7-text  ' placeholder='".$this->translate->emailiniz."' type='email' name='meta[2]'>
                                              </span>
                                          </div>
                                          
                                        </div>
                                        <div class='qodef-grid-item qodef-col--12'>
                                          <span class='wpcf7-form-control-wrap' >
                                              <textarea cols='40' rows='10' class='wpcf7-form-control wpcf7-textarea required'  placeholder='".$this->translate->qeyd."' name='content'></textarea>
                                            </span>
                                        </div>
                                        
                                        <div class='qodef-grid-item qodef-col--12'>
                                         <div class='g-recaptcha' data-sitekey='".SITE_KEY."' ></div>
                                      </div>
                                        
                                        <div class='qodef-grid-item qodef-col--12'>
                                          <button class='wpcf7-form-control wpcf7-submit qodef-button qodef-size--normal qodef-type--filled qodef-m' type='submit' name='contact_form'>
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
                      </div>
                    </div>
                  </div>
                </section>
                
                <section class='elementor-section elementor-top-section elementor-element elementor-element-7524bf8 elementor-section-full_width qodef-elementor-content-grid elementor-section-height-default elementor-section-height-default' data-id='7524bf8' data-element_type='section'>
                  <div class='elementor-container elementor-column-gap-default'>
                    <div class='elementor-row'>
                      
                      <div class='elementor-column elementor-col-25 elementor-top-column elementor-element elementor-element-98712d0' data-id='98712d0' data-element_type='column'>
                        <div class='elementor-column-wrap elementor-element-populated'>
                          <div class='elementor-widget-wrap'>
                            <div class='elementor-element elementor-element-a4ad6cd elementor-widget elementor-widget-heading' data-id='a4ad6cd' data-element_type='widget' data-widget_type='heading.default'>
                              <div class='elementor-widget-container'>
                                <h5 class='elementor-heading-title elementor-size-default'>".$this->translate->elaqe."</h5>
                              </div>
                            </div>
                            <div class='elementor-element elementor-element-41cf86c elementor-widget elementor-widget-text-editor' data-id='41cf86c' data-element_type='widget' data-widget_type='text-editor.default'>
                              <div class='elementor-widget-container'>
                                <div class='elementor-text-editor elementor-clearfix'>
                                  <span style='color: #615e5e;'>
                                    <a style='color: #615e5e;' href='#' target='_blank'>".$this->translate->adr."</a>
                                  </span>
                                </div>
                              </div>
                            </div>
                            <div class='elementor-element elementor-element-700b8e5 elementor-widget elementor-widget-text-editor' data-id='700b8e5' data-element_type='widget' data-widget_type='text-editor.default'>
                              <div class='elementor-widget-container'>
                                <div class='elementor-text-editor elementor-clearfix'>
                                  <span style='color: #615e5e;'>
                                    <a style='color: #615e5e;' href='tel:".$this->translate->phone."'>
                                      <span class='__cf_email_'>".$this->translate->phone."</span>
                                    </a>
                                  </span>
                                </div>
                              </div>
                            </div>
                            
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
    </main>
  </div>
</div>
";
