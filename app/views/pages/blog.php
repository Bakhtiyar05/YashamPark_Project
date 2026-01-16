<?php

if(!defined('check')){exit;}

$post=$this->post;
$posts=$this->data->posts;
$this->render(['template/page_header']);

echo "
<div id='qodef-page-inner' class='qodef-content-grid'>
  <main id='qodef-page-content' class='qodef-grid qodef-layout--template qodef-gutter--large'>
    <div class='qodef-grid-inner clear'>
      <div class='qodef-grid-item qodef-page-content-section qodef-col--12 '>
        <div data-elementor-type='wp-page' data-elementor-id='387' class='elementor elementor-387'>
          <div class='elementor-inner'>
            <div class='elementor-section-wrap'>
              <section class='elementor-section elementor-top-section elementor-element elementor-element-bfa73b2 elementor-section-full_width elementor-section-height-default elementor-section-height-default qodef-elementor-content-no' data-id='bfa73b2' data-element_type='section'>
                <div class='elementor-container elementor-column-gap-no'>
                  <div class='elementor-row'>
                    <div class='elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-9111182' data-id='9111182' data-element_type='column'>
                      <div class='elementor-column-wrap elementor-element-populated'>
                        <div class='elementor-widget-wrap'>
                          <div class='elementor-element elementor-element-54379cf elementor-widget elementor-widget-hendon_core_blog_list' data-id='54379cf' data-element_type='widget' data-widget_type='hendon_core_blog_list.default'>
                            <div class='elementor-widget-container'>
                              <div class='qodef-shortcode qodef-m  qodef-blog qodef--list qodef-item-layout--standard qodef-grid qodef-layout--columns  qodef-gutter--large qodef-col-num--1 qodef-item-layout--standard qodef-pagination--on qodef-pagination-type--standard qodef-responsive--predefined' data-options='{&quot;plugin&quot;:&quot;hendon_core&quot;,&quot;module&quot;:&quot;blog\/shortcodes&quot;,&quot;shortcode&quot;:&quot;blog-list&quot;,&quot;post_type&quot;:&quot;post&quot;,&quot;next_page&quot;:&quot;2&quot;,&quot;max_pages_num&quot;:2,&quot;behavior&quot;:&quot;columns&quot;,&quot;images_proportion&quot;:&quot;full&quot;,&quot;columns&quot;:&quot;1&quot;,&quot;columns_responsive&quot;:&quot;predefined&quot;,&quot;space&quot;:&quot;large&quot;,&quot;posts_per_page&quot;:&quot;5&quot;,&quot;orderby&quot;:&quot;date&quot;,&quot;order&quot;:&quot;DESC&quot;,&quot;additional_params&quot;:&quot;tax&quot;,&quot;tax&quot;:&quot;category&quot;,&quot;tax_slug&quot;:&quot;property&quot;,&quot;layout&quot;:&quot;standard&quot;,&quot;title_tag&quot;:&quot;h3&quot;,&quot;excerpt_length&quot;:&quot;600&quot;,&quot;pagination_type&quot;:&quot;standard&quot;,&quot;object_class_name&quot;:&quot;HendonCoreBlogListShortcode&quot;,&quot;taxonomy_filter&quot;:&quot;category&quot;,&quot;additional_query_args&quot;:{&quot;tax_query&quot;:[{&quot;taxonomy&quot;:&quot;category&quot;,&quot;field&quot;:&quot;slug&quot;,&quot;terms&quot;:&quot;property&quot;}]},&quot;space_value&quot;:25}'>
                                <div class='qodef-grid-inner clear'>
                                  ";

                                    foreach ($posts as $k => $v){
                                        $date = new DateTime($v->date);
                                        $show_date = $date->format('d M Y');

                                        echo "
                                            <article class='qodef-e qodef-blog-item qodef-grid-item qodef-item--full post-44 post type-post status-publish format-standard has-post-thumbnail hentry category-property category-residence tag-architecture tag-house'>
                                                <div class='qodef-e-inner'>
                                                  <div class='qodef-e-media'>
                                                    ";

                                                    if (!empty($v->featured)){
                                                        echo "
                                                            <div class='qodef-e-media-image'>
                                                              <a itemprop='url' href='".$v->link."' title='".$v->title."'>
                                                                <img loading='lazy' width='1300' height='750' src='".$v->featured."' alt='".$v->title."' title='".$v->title."' class='attachment-full size-full wp-post-image' alt='w' decoding='async'  />
                                                              </a>
                                                            </div>
                                                        ";
                                                    }

                                                    echo "
                                                    <div itemprop='dateCreated' class='qodef-e-info-item qodef-e-info-date entry-date published updated'>
                                                      <a itemprop='url' href='".$v->link."' title='".$v->title."' >".$show_date."</a>
                                                    </div>
                                                  </div>
                                                  <div class='qodef-e-content'>
                                                    <h3 itemprop='name' class='qodef-e-title entry-title'>
                                                      <a itemprop='url' class='qodef-e-title-link' href='".$v->link."' title='".$v->title."'>".$v->title."</a>
                                                    </h3>
                                                    
                                                    <div class='qodef-e-text'>
                                                      <p itemprop='description' class='qodef-e-excerpt'>".$v->excerpt."</p>
                                                    </div>
                                                    <div class='qodef-e-info qodef-info--bottom'>
                                                      <div class='qodef-e-info-left'>
                                                        <div class='qodef-e-read-more'>
                                                          <a class='qodef-shortcode qodef-m  qodef-button qodef-layout--minimal  qodef-html--link' href='".$v->link."' title='".$v->title."' target='_self'>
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
                                                      
                                                      <!--
                                                      <div class='qodef-e-info-right'>
                                                        <div class='qodef-shortcode qodef-m  qodef-social-share clear qodef-layout--dropdown qodef-dropdown--left'>
                                                          <a class='qodef-social-share-dropdown-opener' href='javascript:void(0)'>
                                                            <span class='qodef-social-title'></span>
                                                            <i class='qodef-social-share-icon ion-md-share'></i>
                                                          </a>
                                                          <div class='qodef-social-share-dropdown'>
                                                            <ul class='qodef-shortcode-list'>
                                                              <li class='qodef-facebook-share'>
                                                                <a itemprop='url' class='qodef-share-link' href='index.html#' onclick='window.open(&#039;https://www.facebook.com/sharer.php?u=https%3A%2F%2Fhendon.qodeinteractive.com%2Fbathroom-oasis%2F&#039;, &#039;sharer&#039;, &#039;toolbar=0,status=0,width=620,height=280&#039;);'>
                                                                  <span class='qodef-icon-font-awesome fab fa-facebook-square qodef-social-network-icon'></span>
                                                                </a>
                                                              </li>
                                                              <li class='qodef-twitter-share'>
                                                                <a itemprop='url' class='qodef-share-link' href='index.html#' onclick='window.open(&#039;https://twitter.com/intent/tweet?text=Lorem+ipsum+dolor+sit+amet%2C+consectetur+adipiscing+elit%2C+sed+do+eiusmod+tempor+incididunt+ut++via+%40QodeInteractivehttps://hendon.qodeinteractive.com/bathroom-oasis/&#039;, &#039;popupwindow&#039;, &#039;scrollbars=yes,width=800,height=400&#039;);'>
                                                                  <span class='qodef-icon-font-awesome fab fa-twitter-square qodef-social-network-icon'></span>
                                                                </a>
                                                              </li>
                                                              <li class='qodef-linkedin-share'>
                                                                <a itemprop='url' class='qodef-share-link' href='index.html#' onclick='popUp=window.open(&#039;https://linkedin.com/shareArticle?mini=true&amp;url=https%3A%2F%2Fhendon.qodeinteractive.com%2Fbathroom-oasis%2F&amp;title=Bathroom+Oasis&#039;, &#039;popupwindow&#039;, &#039;scrollbars=yes,width=800,height=400&#039;);popUp.focus();return false;'>
                                                                  <span class='qodef-icon-font-awesome fab fa-linkedin qodef-social-network-icon'></span>
                                                                </a>
                                                              </li>
                                                              <li class='qodef-pinterest-share'>
                                                                <a itemprop='url' class='qodef-share-link' href='index.html#' onclick='popUp=window.open(&#039;https://pinterest.com/pin/create/button/?url=https%3A%2F%2Fhendon.qodeinteractive.com%2Fbathroom-oasis%2F&amp;description=Bathroom+Oasis&amp;media=https%3A%2F%2Fhendon.qodeinteractive.com%2Fwp-content%2Fuploads%2F2020%2F04%2Fblog-featured-img-1.jpg&#039;, &#039;popupwindow&#039;, &#039;scrollbars=yes,width=800,height=400&#039;);popUp.focus();return false;'>
                                                                  <span class='qodef-icon-font-awesome fab fa-pinterest-square qodef-social-network-icon'></span>
                                                                </a>
                                                              </li>
                                                            </ul>
                                                          </div>
                                                        </div>
                                                      </div>
                                                      -->
                                                    </div>
                                                  </div>
                                                </div>
                                              </article>
                                        ";
                                    }

                                  echo "
                                </div>
                                
                                <!--
                                <div class='qodef-m-pagination qodef--standard'>
                                  <div class='qodef-m-pagination-inner'>
                                    <nav class='qodef-m-pagination-items' role='navigation'>
                                      <div class='qodef-m-pagination-item qodef--prev'>
                                        <a href='index.html#' data-paged='1'>
                                          <svg xmlns='http://www.w3.org/2000/svg' xmlns:xlink='http://www.w3.org/1999/xlink' version='1.1' x='0px' y='0px' width='74px' height='40px' viewBox='0 0 74 40' enable-background='new 0 0 74 40' xml:space='preserve'>
                                            <g>
                                              <circle opacity='0.5' fill='none' stroke='#C28562' cx='71%' cy='50%' r='24%' style=''></circle>
                                              <circle fill='none' stroke='#C28562' cx='71%' cy='50%' r='24%'></circle>
                                            </g>
                                            <polygon fill='#C28562' points='49.525,14.265 48.898,15.044 54.481,19.541 6.444,19.541 6.444,20.541 54.464,20.541 48.901,24.954 49.522,25.737 56.7,20.044 '></polygon>
                                          </svg>
                                        </a>
                                      </div>
                                      <div class='qodef-m-pagination-item qodef--number qodef--number-1 qodef--active'>
                                        <a href='index.html#' data-paged='1'>1</a>
                                      </div>
                                      <div class='qodef-m-pagination-item qodef--number qodef--number-2 '>
                                        <a href='index.html#' data-paged='2'>2</a>
                                      </div>
                                      <div class='qodef-m-pagination-item qodef--next'>
                                        <a href='index.html#' data-paged='2'>
                                          <svg xmlns='http://www.w3.org/2000/svg' xmlns:xlink='http://www.w3.org/1999/xlink' version='1.1' x='0px' y='0px' width='74px' height='40px' viewBox='0 0 74 40' enable-background='new 0 0 74 40' xml:space='preserve'>
                                            <g>
                                              <circle opacity='0.5' fill='none' stroke='#C28562' cx='71%' cy='50%' r='24%' style=''></circle>
                                              <circle fill='none' stroke='#C28562' cx='71%' cy='50%' r='24%'></circle>
                                            </g>
                                            <polygon fill='#C28562' points='49.525,14.265 48.898,15.044 54.481,19.541 6.444,19.541 6.444,20.541 54.464,20.541 48.901,24.954 49.522,25.737 56.7,20.044 '></polygon>
                                          </svg>
                                        </a>
                                      </div>
                                    </nav>
                                  </div>
                                </div>
                                -->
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

