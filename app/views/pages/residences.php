<?php

if(!defined('check')){exit;}

$post=$this->post;
$posts=$this->data->posts;
$this->render(['template/page_header']);

echo "
<div id='qodef-page-inner' class='qodef-content-grid'>
    <main id='qodef-page-content' class='qodef-grid qodef-layout--template '>
        <div class='qodef-grid-inner clear'>
            <div class='qodef-grid-item qodef-page-content-section qodef-col--12'>
                
                <div data-elementor-type='wp-page' data-elementor-id='2089' class='elementor elementor-2089'>
                  <div class='elementor-inner'>
                    <div class='elementor-section-wrap'>
                      <section class='elementor-section elementor-top-section elementor-element elementor-element-7c0a5ad elementor-section-full_width qodef-elementor-content-grid elementor-section-height-default elementor-section-height-default' data-id='7c0a5ad' data-element_type='section'>
                        <div class='elementor-container elementor-column-gap-no'>
                          <div class='elementor-row'>
                            <div class='elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-5a537bf' data-id='5a537bf' data-element_type='column'>
                              <div class='elementor-column-wrap elementor-element-populated'>
                                <div class='elementor-widget-wrap'>
                                  <div class='elementor-element elementor-element-83489d4 elementor-widget elementor-widget-hendon_core_property_list' data-id='83489d4' data-element_type='widget' data-widget_type='hendon_core_property_list.default'>
                                    <div class='elementor-widget-container'>
                                      <div class='qodef-shortcode qodef-m  qodef-property-list qodef-item-layout--info-aside qodef-grid qodef-layout--columns  qodef-gutter--normal qodef-col-num--1 qodef-item-layout--info-aside qodef--no-bottom-space qodef-pagination--off qodef-responsive--custom qodef-col-num--1440--3 qodef-col-num--1366--3 qodef-col-num--1024--2 qodef-col-num--768--1 qodef-col-num--680--1 qodef-col-num--480--1' >
                                        <div class='qodef-grid-inner clear'>
                                        
                                          ";

                                            foreach ($posts as $k => $v){
                                                echo "
                                                    <article class='qodef-e qodef-grid-item qodef-item--full post-907 property-item type-property-item status-publish has-post-thumbnail hentry property-category-apartments active'>
                                                        <div class='qodef-e-inner'>
                                                          <div class='qodef-e-image'>
                                                            <div class='qodef-e-media-image'>
                                                              <a itemprop='url' href='".$v->link."' title='".$v->title."' >
                                                                <img width='800' height='2345' src='".$v->featured."' alt='".$v->title."' title='".$v->title."' class='attachment-full size-full' decoding='async' loading='lazy' >
                                                              </a>
                                                            </div>
                                                            <div class='qodef-e-pattern-holder'></div>
                                                          </div>
                                                          <div class='qodef-e-content'>
                                                            <h4 itemprop='name' class='qodef-e-title entry-title'>
                                                              <a itemprop='url' class='qodef-e-title-link' href='".$v->link."'>".$v->title."</a>
                                                            </h4>
                                                            <p itemprop='description' class='qodef-e-excerpt'>".$v->excerpt."</p>
                                                            <div class='qodef-e-read-more'>
                                                              <a class='qodef-shortcode qodef-m  qodef-button qodef-layout--minimal  qodef-html--link' href='".$v->link."' target='_self'>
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