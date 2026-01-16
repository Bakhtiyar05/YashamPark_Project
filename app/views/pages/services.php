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
        <div data-elementor-type='wp-page' data-elementor-id='2133' class='elementor elementor-2133'>
          <div class='elementor-inner'>
            <div class='elementor-section-wrap'>
              <section class='elementor-section elementor-top-section elementor-element elementor-element-1161ce7 elementor-section-full_width qodef-elementor-content-grid elementor-section-height-default elementor-section-height-default' data-id='1161ce7' data-element_type='section' data-settings='{&quot;background_background&quot;:&quot;classic&quot;}'>
                <div class='elementor-container elementor-column-gap-no'>
                  <div class='elementor-row'>
                    <div class='elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-f631c16' data-id='f631c16' data-element_type='column'>
                      <div class='elementor-column-wrap elementor-element-populated'>
                        <div class='elementor-widget-wrap'>
                          <div class='elementor-element elementor-element-d2c78e6 elementor-widget elementor-widget-hendon_core_apartment_list' data-id='d2c78e6' data-element_type='widget' data-widget_type='hendon_core_apartment_list.default'>
                            <div class='elementor-widget-container'>
                              <div class='qodef-shortcode qodef-m  qodef-apartment-list qodef-item-layout--info-below qodef-grid qodef-layout--columns  qodef-gutter--normal qodef-col-num--3 qodef-item-layout--info-below qodef--no-bottom-space qodef-pagination--off qodef-responsive--predefined' data-options='{&quot;plugin&quot;:&quot;hendon_core&quot;,&quot;module&quot;:&quot;plugins\/property\/post-types\/apartment\/shortcodes&quot;,&quot;shortcode&quot;:&quot;apartment-list&quot;,&quot;post_type&quot;:&quot;apartment-item&quot;,&quot;next_page&quot;:&quot;2&quot;,&quot;max_pages_num&quot;:0,&quot;layout&quot;:&quot;info-below&quot;,&quot;title_tag&quot;:&quot;h5&quot;,&quot;title_color&quot;:&quot;#000000&quot;,&quot;excerpt_color&quot;:&quot;#615E5E&quot;,&quot;behavior&quot;:&quot;columns&quot;,&quot;images_proportion&quot;:&quot;full&quot;,&quot;columns&quot;:&quot;3&quot;,&quot;columns_responsive&quot;:&quot;predefined&quot;,&quot;space&quot;:&quot;normal&quot;,&quot;posts_per_page&quot;:&quot;-1&quot;,&quot;orderby&quot;:&quot;date&quot;,&quot;order&quot;:&quot;ASC&quot;,&quot;additional_params&quot;:&quot;tax&quot;,&quot;tax&quot;:&quot;apartment-category&quot;,&quot;tax_slug&quot;:&quot;rent&quot;,&quot;pagination_type&quot;:&quot;no-pagination&quot;,&quot;object_class_name&quot;:&quot;HendonCoreApartmentListShortcode&quot;,&quot;additional_query_args&quot;:{&quot;tax_query&quot;:[{&quot;taxonomy&quot;:&quot;apartment-category&quot;,&quot;field&quot;:&quot;slug&quot;,&quot;terms&quot;:&quot;rent&quot;}]},&quot;query_array&quot;:{&quot;post_status&quot;:&quot;publish&quot;,&quot;post_type&quot;:&quot;apartment-item&quot;,&quot;posts_per_page&quot;:&quot;-1&quot;,&quot;orderby&quot;:&quot;date&quot;,&quot;order&quot;:&quot;ASC&quot;,&quot;ignore_sticky_posts&quot;:1,&quot;paged&quot;:1,&quot;tax_query&quot;:[{&quot;taxonomy&quot;:&quot;apartment-category&quot;,&quot;field&quot;:&quot;slug&quot;,&quot;terms&quot;:&quot;rent&quot;}]},&quot;item_classes&quot;:&quot;qodef-e qodef-grid-item&quot;,&quot;posts_count&quot;:3,&quot;space_value&quot;:15}'>
                                <div class='qodef-grid-inner clear'>
                                  ";

                                    foreach ($posts as $k => $v){
                                        echo "
                                            <article class='qodef-e qodef-grid-item qodef-item--full post-1019 apartment-item type-apartment-item status-publish has-post-thumbnail hentry apartment-category-rent'>
                                            <div class='qodef-e-inner'>
                                              <div class='qodef-e-image'>
                                                <div class='qodef-e-media-image'>
                                                  <img width='800' height='1017' src='".$v->featured."' alt='".$v->title."' title='".$v->title."' class='attachment-full size-full'  decoding='async' loading='lazy' >
                                                </div>
                                              </div>
                                              <div class='qodef-e-content'>
                                                <h5 itemprop='name' class='qodef-e-title entry-title' style='color: #000000'>".$v->title."</h5>
                                                <div class='qodef-e-excerpt' style='color: #615E5E'>".$v->content."</div>
                                                <div class='qodef-e-read-more'>
                                                  <a class='qodef-shortcode qodef-m  qodef-button qodef-layout--textual  qodef-html--link open_modal_btn' href='#request_form' target='_self'>
                                                    <span class='qodef-m-text'>".$this->translate->sorgu_gonder."</span>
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


