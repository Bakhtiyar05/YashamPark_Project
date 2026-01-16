<?php

if(!defined('check')){exit;}

$post=$this->post;
$posts=$this->data->posts;
$this->render(['template/page_header']);

echo "
<div id='qodef-page-inner' class='qodef-content-full-width'>
    <main id='qodef-page-content' class='qodef-grid qodef-layout--template '>
        <div class='qodef-grid-inner clear'>
            <div class='qodef-grid-item qodef-page-content-section qodef-col--12'>
                <div class='elementor elementor-2112'>
                    
                            
                              <div class='elementor-inner'>
                                <div class='elementor-section-wrap'>
                                  <section class='elementor-section elementor-top-section elementor-element elementor-element-d6ccee1 elementor-section-full_width qodef-elementor-content-grid elementor-section-height-default elementor-section-height-default' data-id='e5f952d' data-element_type='section'>
                                    <div class='elementor-container elementor-column-gap-no'>
                                      <div class='elementor-row'>
                                        <div class='elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-e7b7ef1' data-id='e7b7ef1' data-element_type='column'>
                                          <div class='elementor-column-wrap elementor-element-populated'>
                                            <div class='elementor-widget-wrap'>
                                              
                                              
                                             
                                              <div class='elementor-element elementor-element-059aaad elementor-widget elementor-widget-text-editor' data-id='059aaad' data-element_type='widget' data-widget_type='text-editor.default'>
                                                <div class='elementor-widget-container'>
                                                  <div class='qodef-shortcode qodef-m  qodef-apartment-list qodef-item-layout--info-below-with-feature-titles qodef-grid qodef-layout--columns  qodef-gutter--normal qodef-col-num--3 qodef-item-layout--info-below-with-feature-titles qodef--no-bottom-space qodef-pagination--off qodef-responsive--custom qodef-col-num--1440--3 qodef-col-num--1366--3 qodef-col-num--1024--2 qodef-col-num--768--2 qodef-col-num--680--1 qodef-col-num--480--1'>
                                                    <div class='qodef-grid-inner clear'>
                                                        ";

                                                        foreach ($posts as $k => $v){
                                                            echo  "
                                                                <article class='qodef-e qodef-grid-item qodef-item--full post-2007 apartment-item type-apartment-item status-publish has-post-thumbnail hentry apartment-category-condo'>
                                                                  <div class='qodef-e-inner'>
                                                                    <div class='qodef-e-image'>
                                                                      <div class='qodef-e-media-image'>
                                                                        <a itemprop='url' href='".$v->link."' title='".$v->title."' >
                                                                          <img loading='lazy' width='800' height='610' src='".$v->featured."' alt='".$v->title."' title='".$v->title."' class='attachment-full size-full wp-post-image'  decoding='async' >
                                                                        </a>
                                                                      </div>
                                                                    </div>
                                                                    <div class='qodef-e-content'>
                                                                      <div class='qodef-e-content-inner'>
                                                                        <h5 itemprop='name' class='qodef-e-title entry-title'>
                                                                          <a itemprop='url' class='qodef-e-title-link' href='".$v->link."' title='".$v->title."'>".$v->title."</a>
                                                                        </h5>
                                                                        <div class='qodef-e-al-feature-titles-holder'>
                                                                          <h6 class='qodef-e-al-feature-title'>".$v->metas->min_area."m2 ".$this->translate->den."</h6>
                                                                        </div>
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
";


