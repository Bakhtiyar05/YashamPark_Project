<?php

if(!defined('check')){exit;}

$post=$this->post;
$this->render(['template/page_header']);

$blocks=$this->data->blocks;
$residence_offers=$this->data->residence_offers;
$residence_services=$this->data->residence_services;
$residence_nearby=$this->data->residence_nearby;

echo "
<div id='qodef-page-outer' class='qodef-page-outer_2'>
  <div id='qodef-page-inner' class='qodef-content-full-width qodef-page-inner_2'>
    <main id='qodef-page-content' class='qodef-grid qodef-layout--template residence_in_main'>
      <div class='qodef-grid-inner clear'>
        <div class='qodef-grid-item qodef-page-content-section qodef-col--12'>
          <div data-elementor-type='wp-page' data-elementor-id='319' class='elementor elementor-319'>
            <div class='elementor-inner'>
              <div class='elementor-section-wrap'>
                <section class='elementor-section elementor-top-section elementor-element elementor-element-a2c0481 elementor-section-full_width elementor-section-height-default elementor-section-height-default qodef-elementor-content-no' data-id='a2c0481' data-element_type='section'>
                  <div class='elementor-container elementor-column-gap-no'>
                    <div class='elementor-row'>
                      <div class='elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-235fb40' data-id='235fb40' data-element_type='column'>
                        <div class='elementor-column-wrap elementor-element-populated'>
                          <div class='elementor-widget-wrap'>
                            <div class='elementor-element elementor-element-924d922 elementor-widget elementor-widget-hendon_core_image_map' data-id='924d922' data-element_type='widget' data-widget_type='hendon_core_image_map.default'>
                              <div class='elementor-widget-container'>
                                <div class='qodef-e qodef-image-map qodef-layout--template ' data-image-map-name='Floors'>
                                  <div class='qodef-map-holder-inner'>
                                    <div class='qodef-image-map-holder' data-options='{&quot;id&quot;:8438,&quot;editor&quot;:{&quot;selected_shape&quot;:&quot;poly-8626&quot;,&quot;tool&quot;:&quot;poly&quot;,&quot;shapeCounter&quot;:{&quot;polys&quot;:5}},&quot;general&quot;:{&quot;name&quot;:&quot;Floors&quot;,&quot;shortcode&quot;:&quot;Floors&quot;,&quot;width&quot;:1920,&quot;height&quot;:1080,&quot;naturalWidth&quot;:1920,&quot;naturalHeight&quot;:1080},&quot;image&quot;:{&quot;url&quot;:&quot;https:\/\/hendon.qodeinteractive.com\/wp-content\/uploads\/2020\/05\/h7-image-1.jpg&quot;},&quot;tooltips&quot;:{&quot;enable_tooltips&quot;:0},&quot;spots&quot;:[{&quot;id&quot;:&quot;poly-231&quot;,&quot;title&quot;:&quot;Floor 5&quot;,&quot;type&quot;:&quot;poly&quot;,&quot;x&quot;:29.48799999999999954525264911353588104248046875,&quot;y&quot;:22.004999999999999005240169935859739780426025390625,&quot;width&quot;:59.3780000000000001136868377216160297393798828125,&quot;height&quot;:34.4140000000000014779288903810083866119384765625,&quot;x_image_background&quot;:29.48799999999999954525264911353588104248046875,&quot;y_image_background&quot;:22.004999999999999005240169935859739780426025390625,&quot;width_image_background&quot;:59.3780000000000001136868377216160297393798828125,&quot;height_image_background&quot;:34.4140000000000014779288903810083866119384765625,&quot;default_style&quot;:{&quot;background_type&quot;:&quot;image&quot;,&quot;background_image_url&quot;:&quot;https:\/\/hendon.qodeinteractive.com\/wp-content\/uploads\/2020\/05\/pattern-5.png&quot;,&quot;background_image_opacity&quot;:0.0299999999999999988897769753748434595763683319091796875,&quot;background_image_scale&quot;:1.0100000000000000088817841970012523233890533447265625,&quot;background_opacity&quot;:0.05128205128205128027207848617763374932110309600830078125,&quot;stroke_opacity&quot;:0.58999999999999996891375531049561686813831329345703125},&quot;mouseover_style&quot;:{&quot;background_image_url&quot;:&quot;https:\/\/hendon.qodeinteractive.com\/wp-content\/uploads\/2020\/05\/pattern-5.png&quot;,&quot;background_image_opacity&quot;:0.95999999999999996447286321199499070644378662109375,&quot;background_image_scale&quot;:1.0100000000000000088817841970012523233890533447265625,&quot;background_color&quot;:&quot;#000000&quot;,&quot;background_opacity&quot;:0.28205128205128204843532557788421399891376495361328125,&quot;stroke_opacity&quot;:0.58999999999999996891375531049561686813831329345703125},&quot;tooltip_content&quot;:{&quot;squares_settings&quot;:{&quot;containers&quot;:[{&quot;id&quot;:&quot;sq-container-170581&quot;,&quot;settings&quot;:{&quot;elements&quot;:[{&quot;settings&quot;:{&quot;name&quot;:&quot;Heading&quot;,&quot;iconClass&quot;:&quot;fa fa-header&quot;},&quot;options&quot;:{&quot;heading&quot;:{&quot;text&quot;:&quot;Poly 0&quot;}}}]}}]}},&quot;points&quot;:[{&quot;x&quot;:0,&quot;y&quot;:45.07772020725388983919401653110980987548828125},{&quot;x&quot;:0,&quot;y&quot;:75.647668393782396378810517489910125732421875},{&quot;x&quot;:46.95945945945945965149803669191896915435791015625,&quot;y&quot;:44.04145077720206558069548918865621089935302734375},{&quot;x&quot;:77.1959459459459225172395235858857631683349609375,&quot;y&quot;:77.720207253886002263243426568806171417236328125},{&quot;x&quot;:77.3648648648648560310903121717274188995361328125,&quot;y&quot;:88.08290155440414537224569357931613922119140625},{&quot;x&quot;:100,&quot;y&quot;:100},{&quot;x&quot;:99.831081081081066486149211414158344268798828125,&quot;y&quot;:74.611398963730579225739347748458385467529296875},{&quot;x&quot;:77.246811085732900892253383062779903411865234375,&quot;y&quot;:57.6273784226265206598327495157718658447265625},{&quot;x&quot;:77.1959459459459225172395235858857631683349609375,&quot;y&quot;:45.07772020725388983919401653110980987548828125},{&quot;x&quot;:47.29729729729729825749018345959484577178955078125,&quot;y&quot;:0},{&quot;x&quot;:47.29729729729729825749018345959484577178955078125,&quot;y&quot;:0}]},{&quot;id&quot;:&quot;poly-193&quot;,&quot;title&quot;:&quot;Floor 4&quot;,&quot;type&quot;:&quot;poly&quot;,&quot;x&quot;:29.48799999999999954525264911353588104248046875,&quot;y&quot;:38.0529999999999972715158946812152862548828125,&quot;width&quot;:59.47800000000000153477230924181640148162841796875,&quot;height&quot;:25.67699999999999960209606797434389591217041015625,&quot;x_image_background&quot;:29.48799999999999954525264911353588104248046875,&quot;y_image_background&quot;:38.0529999999999972715158946812152862548828125,&quot;width_image_background&quot;:59.47800000000000153477230924181640148162841796875,&quot;height_image_background&quot;:25.67699999999999960209606797434389591217041015625,&quot;default_style&quot;:{&quot;background_type&quot;:&quot;image&quot;,&quot;background_image_url&quot;:&quot;https:\/\/hendon.qodeinteractive.com\/wp-content\/uploads\/2020\/05\/pattern-4.png&quot;,&quot;background_image_opacity&quot;:0.0299999999999999988897769753748434595763683319091796875,&quot;background_opacity&quot;:0},&quot;mouseover_style&quot;:{&quot;background_image_url&quot;:&quot;https:\/\/hendon.qodeinteractive.com\/wp-content\/uploads\/2020\/05\/pattern-4.png&quot;,&quot;background_color&quot;:&quot;#000000&quot;,&quot;background_opacity&quot;:0.319978632478632452063038726919330656528472900390625},&quot;tooltip_content&quot;:{&quot;squares_settings&quot;:{&quot;containers&quot;:[{&quot;id&quot;:&quot;sq-container-403761&quot;,&quot;settings&quot;:{&quot;elements&quot;:[{&quot;settings&quot;:{&quot;name&quot;:&quot;Heading&quot;,&quot;iconClass&quot;:&quot;fa fa-header&quot;},&quot;options&quot;:{&quot;heading&quot;:{&quot;text&quot;:&quot;Poly 2&quot;}}}]}}]}},&quot;points&quot;:[{&quot;x&quot;:0.168634064080944334751421820328687317669391632080078125,&quot;y&quot;:41.6666666666666714036182384006679058074951171875},{&quot;x&quot;:46.54300168634063794570465688593685626983642578125,&quot;y&quot;:0},{&quot;x&quot;:76.8971332209106179789159796200692653656005859375,&quot;y&quot;:43.0555555555555571345394128002226352691650390625},{&quot;x&quot;:77.0657672849915655888253240846097469329833984375,&quot;y&quot;:54.861111111111114269078825600445270538330078125},{&quot;x&quot;:99.8313659359190523900906555354595184326171875,&quot;y&quot;:72.2222222222222143273029359988868236541748046875},{&quot;x&quot;:100,&quot;y&quot;:100},{&quot;x&quot;:77.403035413153446597789297811686992645263671875,&quot;y&quot;:88.888888888888885730921174399554729461669921875},{&quot;x&quot;:77.2344013490725131987346685491502285003662109375,&quot;y&quot;:80.5555555555555571345394128002226352691650390625},{&quot;x&quot;:47.38617200674536178439666400663554668426513671875,&quot;y&quot;:52.77777777777777856726970640011131763458251953125},{&quot;x&quot;:0.50590219224283305976541669224388897418975830078125,&quot;y&quot;:80.5555555555555571345394128002226352691650390625},{&quot;x&quot;:0,&quot;y&quot;:80.5555555555555571345394128002226352691650390625}]},{&quot;id&quot;:&quot;poly-2928&quot;,&quot;title&quot;:&quot;Floor 3&quot;,&quot;type&quot;:&quot;poly&quot;,&quot;x&quot;:29.58899999999999863575794734060764312744140625,&quot;y&quot;:52.3179999999999978399500832892954349517822265625,&quot;width&quot;:59.27799999999999869260136620141565799713134765625,&quot;height&quot;:19.07900000000000062527760746888816356658935546875,&quot;x_image_background&quot;:29.58899999999999863575794734060764312744140625,&quot;y_image_background&quot;:52.3179999999999978399500832892954349517822265625,&quot;width_image_background&quot;:59.27799999999999869260136620141565799713134765625,&quot;height_image_background&quot;:19.07900000000000062527760746888816356658935546875,&quot;default_style&quot;:{&quot;background_type&quot;:&quot;image&quot;,&quot;background_image_url&quot;:&quot;https:\/\/hendon.qodeinteractive.com\/wp-content\/uploads\/2020\/05\/pattern-3.png&quot;,&quot;background_image_opacity&quot;:0,&quot;background_opacity&quot;:0},&quot;mouseover_style&quot;:{&quot;background_image_url&quot;:&quot;https:\/\/hendon.qodeinteractive.com\/wp-content\/uploads\/2020\/05\/pattern-3.png&quot;,&quot;background_image_scale&quot;:1.0100000000000000088817841970012523233890533447265625,&quot;background_color&quot;:&quot;#000000&quot;,&quot;background_opacity&quot;:0.309999999999999997779553950749686919152736663818359375},&quot;tooltip_content&quot;:{&quot;squares_settings&quot;:{&quot;containers&quot;:[{&quot;id&quot;:&quot;sq-container-403761&quot;,&quot;settings&quot;:{&quot;elements&quot;:[{&quot;settings&quot;:{&quot;name&quot;:&quot;Heading&quot;,&quot;iconClass&quot;:&quot;fa fa-header&quot;},&quot;options&quot;:{&quot;heading&quot;:{&quot;text&quot;:&quot;Poly 3&quot;}}}]}}]}},&quot;points&quot;:[{&quot;x&quot;:0,&quot;y&quot;:86.9158878504672856024626526050269603729248046875},{&quot;x&quot;:47.03891708967851315037478343583643436431884765625,&quot;y&quot;:68.22429906542055277895997278392314910888671875},{&quot;x&quot;:77.1573604060913709190572262741625308990478515625,&quot;y&quot;:85.9813084112149539350866689346730709075927734375},{&quot;x&quot;:77.3265651438240269044399610720574855804443359375,&quot;y&quot;:92.5233644859813040284279850311577320098876953125},{&quot;x&quot;:100,&quot;y&quot;:100},{&quot;x&quot;:100,&quot;y&quot;:61.682242990654202685618656687438488006591796875},{&quot;x&quot;:77.4957698815566828898226958699524402618408203125,&quot;y&quot;:45.79439252336448618052600068040192127227783203125},{&quot;x&quot;:77.3265651438240269044399610720574855804443359375,&quot;y&quot;:35.51401869158878099597131949849426746368408203125},{&quot;x&quot;:47.20812182741116913575751823373138904571533203125,&quot;y&quot;:0},{&quot;x&quot;:0,&quot;y&quot;:35.51401869158878099597131949849426746368408203125}]},{&quot;id&quot;:&quot;poly-8626&quot;,&quot;title&quot;:&quot;Floor 2&quot;,&quot;type&quot;:&quot;poly&quot;,&quot;x&quot;:29.288000000000000255795384873636066913604736328125,&quot;y&quot;:66.048000000000001818989403545856475830078125,&quot;width&quot;:59.679000000000002046363078989088535308837890625,&quot;height&quot;:13.9079999999999994741983755375258624553680419921875,&quot;x_image_background&quot;:29.288000000000000255795384873636066913604736328125,&quot;y_image_background&quot;:66.048000000000001818989403545856475830078125,&quot;width_image_background&quot;:59.679000000000002046363078989088535308837890625,&quot;height_image_background&quot;:13.9079999999999994741983755375258624553680419921875,&quot;default_style&quot;:{&quot;background_type&quot;:&quot;image&quot;,&quot;background_image_url&quot;:&quot;https:\/\/hendon.qodeinteractive.com\/wp-content\/uploads\/2020\/05\/pattern-2.png&quot;,&quot;background_image_opacity&quot;:0.0299999999999999988897769753748434595763683319091796875,&quot;background_opacity&quot;:0},&quot;mouseover_style&quot;:{&quot;background_image_url&quot;:&quot;https:\/\/hendon.qodeinteractive.com\/wp-content\/uploads\/2020\/05\/pattern-2.png&quot;,&quot;background_image_scale&quot;:1.0100000000000000088817841970012523233890533447265625,&quot;background_color&quot;:&quot;#000000&quot;,&quot;background_opacity&quot;:0.289999999999999980015985556747182272374629974365234375},&quot;tooltip_content&quot;:{&quot;squares_settings&quot;:{&quot;containers&quot;:[{&quot;id&quot;:&quot;sq-container-403761&quot;,&quot;settings&quot;:{&quot;elements&quot;:[{&quot;settings&quot;:{&quot;name&quot;:&quot;Heading&quot;,&quot;iconClass&quot;:&quot;fa fa-header&quot;},&quot;options&quot;:{&quot;heading&quot;:{&quot;text&quot;:&quot;Poly 4&quot;}}}]}}]}},&quot;points&quot;:[{&quot;x&quot;:0.5042016806722688926356568117626011371612548828125,&quot;y&quot;:24.35897435897435769902585889212787151336669921875},{&quot;x&quot;:47.22689075630251664961178903467953205108642578125,&quot;y&quot;:0},{&quot;x&quot;:77.1428571428571530077533680014312267303466796875,&quot;y&quot;:23.076923076923076649791255476884543895721435546875},{&quot;x&quot;:77.310924369747908713179640471935272216796875,&quot;y&quot;:30.769230769230770050626233569346368312835693359375},{&quot;x&quot;:100,&quot;y&quot;:39.74358974358974450069581507705152034759521484375},{&quot;x&quot;:100,&quot;y&quot;:91.025641025641021997216739691793918609619140625},{&quot;x&quot;:77.310924369747908713179640471935272216796875,&quot;y&quot;:93.58974358974359120111330412328243255615234375},{&quot;x&quot;:47.22689075630251664961178903467953205108642578125,&quot;y&quot;:92.3076923076923065991650219075381755828857421875},{&quot;x&quot;:0,&quot;y&quot;:100},{&quot;x&quot;:0.33613445378151263209787202868028543889522552490234375,&quot;y&quot;:100}]}]}'>
                                      <div id='image-map-pro-8438'></div>
                                      <div class='qodef-image-map-holder-overlay'></div>
                                    </div>
                                  </div>
                                  <div class='qodef-im-info-section-holder'>
                                    <div class='qodef-im-info-section'>
                                      <div class='qodef-m-items'>
                                        <div class='qodef-m-item' data-imp-shape=''>
                                          <h6 class='qodef-e-subtitle'>".$post->excerpt."</h6>
                                          <h5 class='qodef-e-title'>".$post->title."</h5>
                                          <p class='qodef-e-additional-info'><i class='fa fa-phone-alt'></i> ".$post->metas->contact_info."</p>
                                        </div>
                                      </div>
                                    </div>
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
                
                <section class='full'>
                    <div class='slider-bottom-blocks'>
                        <div class='container'> 
                            <div class='slider-bottom-block slider-bottom-first'>
                                <div class='slide-icon-boxes'>
                                    <div class='slide-icon-box'>
                                        <div class='slide-icon'>
                                            <img src='".ASSETS."/images/flat.svg'  width='24' height='24'>
                                        </div>
                                        <div class='slide-icon-details'>
                                            <div class='slide-icon-subheading'>".$this->translate->mertebe_sayi."</div>
                                            <div class='slide-icon-heading fontbold'>".$post->metas->floor_count." ".$this->translate->mertebe."</div>
                                        </div>
                                    </div>
                                    <div class='slide-icon-box'>
                                        <div class='slide-icon'>
                                            <img src='".ASSETS."/images/condo.svg'  width='24' height='24'>
                                        </div>
                                        <div class='slide-icon-details'>
                                            <div class='slide-icon-subheading'>".$this->translate->blok_sayi."</div>
                                            <div class='slide-icon-heading fontbold'>".$post->metas->block_count." ".$this->translate->blok."</div>
                                        </div>
                                    </div>
                                    <div class='slide-icon-box'>
                                        <div class='slide-icon'>
                                            <img src='".ASSETS."/images/house.svg'  width='24' height='24'>
                                        </div>
                                        <div class='slide-icon-details'>
                                            <div class='slide-icon-subheading'>".$this->translate->menziller_novu."</div>
                                            <div class='slide-icon-heading fontbold'>".$post->metas->apartment_count." ".$this->translate->otaqli."</div>
                                        </div>
                                    </div>
                                    <div class='slide-icon-box'>
                                        <div class='slide-icon'>
                                            <img src='".ASSETS."/images/blueprint.svg'  width='24' height='24'>
                                        </div>
                                        <div class='slide-icon-details'>
                                            <div class='slide-icon-subheading'>".$this->translate->avtodayanacaq."</div>
                                            <div class='slide-icon-heading fontbold'>".$post->metas->parking_count." ".$this->translate->yerlik."</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                
                <section class='all-sections full'>
                    
                    <div class='home-blocks-area full'>
                        <div class='container'>
                            <div class='home-heading'>".$this->translate->bloklar."</div>
                            <div class='home-blocks'>
                                
                                
                                    ";

                                    foreach ($blocks as $k => $v){
                                        echo "
                                            <div class='home-block'>
                                                <a href='".$v->link."?show_type=list'>
                                                    <div class='home-block-thumbnail'>
                                                        <img loading='lazy' src='".$v->featured."' alt='".$v->title."' width='720' height='900'>
                                                    </div>
                                                    <div class='home-block-details'>
                                                        <div class='home-block-title fontbold'>".$v->title."</div>
                                                        <div class='home-block-button'>".$this->translate->daha_etrali."<i class='fe fe-arrow-right'></i></div>
                                                    </div>
                                                </a>
                                            </div>
                                        ";
                                    }

                                echo "
                                
                                                    
                            </div>
                        </div>
                    </div>
                    
                    <div class='features-area'>
                        <div class='container'>
                            <div class='features-blocks'>
                                <div class='feature-block feature-first'>
                                    <div class='home-heading'>".$this->translate->teklif_etdiklerimiz."</div>
                                </div>
                                <div class='feature-block feature-second'>
                                ";

                                    $offer_desc='offer_desc_'.$this->lang_id;

                                echo "
                                    <div class='feature-main-heading fontbold'>".$post->metas->{$offer_desc}."</div>
                                    <div class='feature-icon-boxes'>
                                    ";

                                    foreach ($residence_offers as $k => $v){
                                        echo "
                                            <div class='feature-icon-box'>
                                                <div class='feature-icon'>
                                                    <img loading='lazy' src='".$v->featured."' alt='".$v->title."' width='34' height='34'>
                                                </div>
                                                <div class='feature-icon-details'>
                                                    <div class='feature-icon-heading fontbold'>".$v->title."</div>
                                                    <div class='feature-icon-desc'>".$v->excerpt."</div>
                                                </div>
                                            </div>
                                        ";
                                    }



                                    echo "
                                                                    
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    
                    <div class='main-features-area'>
                        <div class='container'>
                            <div class='home-heading'>".$this->translate->tam_techizatimiz."</div>
                            <div class='main-features'>
                            ";

                            foreach ($residence_services as $k => $v){
                                echo "
                                    <div class='main-feature'>
                                        <div class='mf-thumbnail'>
                                            <img loading='lazy' src='".$v->featured."' alt='".$v->title."' width='500' height='300'>                        </div>
                                        <div class='mf-heading fontbold'>".$v->title."</div>
                                        <div class='mf-description'>".$v->excerpt."</div>
                                    </div>
                                ";
                            }

                            echo "
                            </div>
                        </div>
                    </div>
                    
                    
                    <div class='location_box'>
                        <div class='container'>
                            <div class='locations'>
                    ";

                        foreach ($residence_nearby as $k => $v){
                            echo "
                                <div class='location'>
                                    <div class='location-block'>
                                        <div class='location-thumbnail'>
                                            <img loading='lazy' src='".$v->featured."' alt='".$v->title."' width='590' height='400'>
                                        </div>
                                        <div class='location-details'>
                                            <div class='location-heading fontbold'>".$v->title."</div>
                                            <div class='location-distance'>".$v->excerpt."</div>
                                        </div>
                                    </div>
                                </div>
                            ";
                        }

                    echo "    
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