<?php
if(!defined('check')){exit;}

$partners=$this->data->partners;

echo "
<section class='elementor-section elementor-top-section elementor-element elementor-element-fa2557c elementor-section-full_width elementor-section-height-default elementor-section-height-default qodef-elementor-content-no' data-id='fa2557c' data-element_type='section' data-settings='{&quot;background_background&quot;:&quot;classic&quot;}'>
  <div class='elementor-container elementor-column-gap-no'>
    <div class='elementor-row'>
      <div class='elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-281366f' data-id='281366f' data-element_type='column'>
        <div class='elementor-column-wrap elementor-element-populated'>
          <div class='elementor-widget-wrap'>
            <div class='elementor-element elementor-element-a09892e elementor-widget elementor-widget-hendon_core_clients_list' data-id='a09892e' data-element_type='widget' data-widget_type='hendon_core_clients_list.default'>
              <div class='elementor-widget-container'>
                <div class='qodef-shortcode qodef-m  qodef-clients-list qodef-grid qodef-swiper-container  qodef-gutter--normal qodef-col-num--7 qodef-item-layout--image-only qodef-responsive--custom qodef-col-num--1440--6 qodef-col-num--1366--6 qodef-col-num--1024--4 qodef-col-num--768--3 qodef-col-num--680--2 qodef-col-num--480--1 qodef-hover-animation--fade-in' data-options='{&quot;slidesPerView&quot;:&quot;7&quot;,&quot;spaceBetween&quot;:15,&quot;loop&quot;:true,&quot;autoplay&quot;:true,&quot;speed&quot;:&quot;&quot;,&quot;speedAnimation&quot;:&quot;&quot;,&quot;slideAnimation&quot;:&quot;&quot;,&quot;customStages&quot;:true,&quot;slidesPerView1440&quot;:&quot;6&quot;,&quot;slidesPerView1366&quot;:&quot;6&quot;,&quot;slidesPerView1024&quot;:&quot;4&quot;,&quot;slidesPerView768&quot;:&quot;3&quot;,&quot;slidesPerView680&quot;:&quot;2&quot;,&quot;slidesPerView480&quot;:&quot;1&quot;}'>
                  <div class='swiper-wrapper'>
                    ";

foreach ($partners as $k => $v){
    $link = $v->metas->link ?? '#';
    echo "
                                <span class='qodef-e swiper-slide'>
                                  <span class='qodef-e-inner'>
                                    <span class='qodef-e-image'>
                                      <a itemprop='url' href='".$link."' target='_blank'>
                                        <span class='qodef-e-logo'>
                                          <img width='142' height='94' src='".$v->featured."' class='attachment-full size-full' alt='".$v->title."' decoding='async' loading='lazy' />
                                        </span>
                                      </a>
                                    </span>
                                  </span>
                                </span>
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
</main>
</div>
</div>
</div>
</div>
";