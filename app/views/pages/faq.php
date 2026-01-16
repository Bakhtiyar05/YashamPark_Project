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
        <div data-elementor-type='wp-page' data-elementor-id='1299' class='elementor elementor-1299'>
          <div class='elementor-inner'>
            <div class='elementor-section-wrap'>
              
              ";

            foreach ($posts as $k => $v){
                echo "
                    <section class='elementor-section elementor-top-section elementor-element elementor-element-238833d elementor-section-full_width elementor-section-height-default elementor-section-height-default qodef-elementor-content-no' data-id='238833d' data-element_type='section'>
                        <div class='elementor-container elementor-column-gap-no'>
                          <div class='elementor-row'>
                            <div class='elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-683e1cc' data-id='683e1cc' data-element_type='column'>
                              <div class='elementor-column-wrap elementor-element-populated'>
                                <div class='elementor-widget-wrap'>
                                  <div class='elementor-element elementor-element-a37927d elementor-widget elementor-widget-heading' data-id='a37927d' data-element_type='widget' data-widget_type='heading.default'>
                                    <div class='elementor-widget-container'>
                                      <h4 class='elementor-heading-title elementor-size-default'>".$v->title."</h4>
                                    </div>
                                  </div>
                                  <div class='elementor-element elementor-element-545e797 elementor-widget elementor-widget-text-editor' data-id='545e797' data-element_type='widget' data-widget_type='text-editor.default'>
                                    <div class='elementor-widget-container'>
                                      <div class='elementor-text-editor elementor-clearfix'>".$v->content."</div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </section>
                ";
            }

                echo "
              
            </div>
          </div>
        </div>
      </div>
      
    </div>
  </main>
</div>
";
