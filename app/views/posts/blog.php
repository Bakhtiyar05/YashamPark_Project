<?php

if(!defined('check')){exit;}

$post=$this->post;
$date = new DateTime($post->date);
$show_date = $date->format('d M Y');


$this->render(['template/page_header']);

echo "
<div id='qodef-page-inner' class='qodef-content-grid'>
  <main id='qodef-page-content' class='qodef-grid qodef-layout--template qodef-gutter--large'>
    <div class='qodef-grid-inner clear'>
      <div class='qodef-grid-item qodef-page-content-section qodef-col--12'>
        <div class='qodef-blog qodef-m qodef--single'>
          <article class='qodef-blog-item qodef-e post-301 post type-post status-publish format-standard has-post-thumbnail hentry category-property category-residence tag-architecture tag-house'>
            <div class='qodef-e-inner'>
              <div class='qodef-e-media'>
                ";

                if (!empty($post->featured)){
                    echo "
                        <div class='qodef-e-media-image'>
                          <a itemprop='url' href='#' title='".$post->title."'>
                            <img loading='lazy' width='1300' height='750' src='".$post->featured."' alt='".$post->title."' title='".$post->title."' class='attachment-full size-full wp-post-image' alt='w' decoding='async'  />
                          </a>
                        </div>
                    ";
                }

                echo "
                <div itemprop='dateCreated' class='qodef-e-info-item qodef-e-info-date entry-date published updated'>
                  <a itemprop='url' href='#'>".$show_date."</a>
                </div>
              </div>
              <div class='qodef-e-content'>
                <h2 itemprop='name' class='qodef-e-title entry-title'>".$post->title."</h2>
                
                <div class='qodef-e-text'>
                  <div data-elementor-type='wp-post' data-elementor-id='301' class='elementor elementor-301'>
                    <div class='elementor-inner'>
                      <div class='elementor-section-wrap'>
                        <section class='elementor-section elementor-top-section elementor-element elementor-element-e5f952d elementor-section-full_width elementor-section-height-default elementor-section-height-default qodef-elementor-content-no' data-id='e5f952d' data-element_type='section'>
                          <div class='elementor-container elementor-column-gap-no'>
                            <div class='elementor-row'>
                              <div class='elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-e7b7ef1' data-id='e7b7ef1' data-element_type='column'>
                                <div class='elementor-column-wrap elementor-element-populated'>
                                  <div class='elementor-widget-wrap'>
                                    <div class='elementor-element elementor-element-75e522e elementor-widget elementor-widget-text-editor' data-id='75e522e' data-element_type='widget' data-widget_type='text-editor.default'>
                                      <div class='elementor-widget-container'>
                                        <div class='elementor-text-editor elementor-clearfix'>".$post->content."</div>
                                      </div>
                                    </div>
                                 
                                 
                                 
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
                        </section>
                      </div>
                    </div>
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