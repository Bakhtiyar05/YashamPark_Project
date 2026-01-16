<?php

if(!defined('check')){exit;}

$post=$this->post;
$this->render(['template/page_header']);

echo "
<div id='qodef-page-inner' class='qodef-content-grid'>
    <main id='qodef-page-content' class='qodef-grid qodef-layout--template '>
        <div class='qodef-grid-inner clear'>
            <div class='qodef-grid-item qodef-page-content-section qodef-col--12'>
                <div class='qodef-blog qodef-m qodef--single'>
                    <article class='qodef-blog-item qodef-e post-301 post type-post status-publish format-standard has-post-thumbnail hentry category-property category-residence tag-architecture tag-house'>
                      <div class='qodef-e-inner'>
                        
                        <div class='qodef-e-content'>
                         
                          <div class='qodef-e-text'>
                            <div data-elementor-type='wp-post' data-elementor-id='301' class='elementor e'>
                              <div class='elementor-inner'>
                                <div class='elementor-section-wrap'>
                                  <section class='elementor-section elementor-top-section elementor-element elementor-element-e5f952d elementor-section-full_width elementor-section-height-default elementor-section-height-default qodef-elementor-content-no' data-id='e5f952d' data-element_type='section'>
                                    <div class='elementor-container elementor-column-gap-no'>
                                      <div class='elementor-row'>
                                        <div class='elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-e7b7ef1' data-id='e7b7ef1' data-element_type='column'>
                                          <div class='elementor-column-wrap elementor-element-populated'>
                                            <div class='elementor-widget-wrap'>
                                              
                                              
                                             
                                              <div class='elementor-element elementor-element-059aaad elementor-widget elementor-widget-text-editor' data-id='059aaad' data-element_type='widget' data-widget_type='text-editor.default'>
                                                <div class='elementor-widget-container'>
                                                  <div class='elementor-text-editor elementor-clearfix'>
                                                    ".$post->content."
                                                    
                                                    <br/>
                                                    <p><strong>".$this->translate->obyektlerin_sahesi.": </strong> ".$post->metas->min_area." kv/m-".$this->translate->den." ".$post->metas->max_area." kv/m ".$this->translate->qeder."</p>
                                                    <p><strong>".$this->translate->sened.": </strong> ".$post->metas->document."</p>
                                                    <p><strong>".$this->translate->icare_qiymeti." (1 kv/m): </strong> ".$post->metas->rent_price." AZN-".$this->translate->den."</p>
                                                    <p><strong>".$this->translate->satis_qiymeti." (1 kv/m): </strong> ".$post->metas->sell_price." AZN-".$this->translate->den."</p>
                                                    <p><strong>".$this->translate->istifade_teyinatlari.": </strong> ".$post->metas->usage."</p>
                                                    
                                                    <ul class='gallery_images'>
                                                    ";

                                                        if(!empty($post->metas->images)){
                                                            foreach ($post->metas->images as $k => $v){
                                                                echo "<li><a href='".$v."' data-caption='".$post->title."' data-fancybox='gallery' ><img src='".$v."'  alt='".$post->title."' title='".$post->title."' /> </a> </li>";
                                                            }
                                                        }

                                                    echo "
                                                    </ul>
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
                          
                          <div class='elementor-element elementor-element-7c4e72b elementor-widget__width-auto elementor-widget elementor-widget-hendon_core_button' data-id='7c4e72b' data-element_type='widget' data-widget_type='hendon_core_button.default'>
                              <div class='elementor-widget-container flex justify-center'>
                                <a class='qodef-shortcode qodef-m  qodef-button qodef-layout--outlined  qodef-html--link open_modal_btn' href='#request_form' >
                                  <span class='qodef-m-text'>".$this->translate->sorgu_gonder."</span>
                                </a>
                              </div>
                          </div>
                          
                        </div>
                      </div>
                    </article>
                </div>
            </div>
        </div>
    </main>
</div>
";