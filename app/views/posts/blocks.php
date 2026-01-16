<?php

if(!defined('check')){exit;}

$post=$this->post;


$show_type=$this->data->show_type;


echo "
<main id='main' class='residence_in_main blocks_main '>
    <div id='content-wrap'>
        <div id='primary' class='content-area primary_type_".$show_type."'>
            <div id='content' class='site-content container' role='main'>
                <h1 class='block_page_title flex justify-center'>".$post->title."</h1>
            ";

        if($show_type=='plans'){
            $floor_data=$this->data->floor_data;
            $apartments=$this->data->apartments;

            echo "
                

                <div class='single-room-blocks'>
                    <div class='single-room-block sr-first'>
                        <div class='single-floor-thumbnail'>
                            <a href='".$floor_data->featured."' data-fancybox>
                                <img src='".$floor_data->featured."' />
                            </a>
                        </div>
                    </div>
                    
                    <div class='single-room-block sr-second'>
                        <div class='single-content'>
                        ";

                        foreach ($apartments as $apartment){
                            echo "
                            <div class='flat-blocks'>
                                <div class='flat-block flat-first'>
                                    <div class='flat-table'>
                                        <table>
                                            <tbody>
                                                <tr>
                                                    <td colspan='2'>
                                                        <p>".$apartment->title." <span>m²</span></p>
                                                    </td>
                                                </tr>
                                                ";
                                            @$room_params=$apartment->metas->room_params;

                                            if (!empty($room_params)){
                                                $num=1;
                                                foreach ($room_params as $k => $v){
                                                    $row=$v->{$this->lang_id};

                                                    echo "
                                                    <tr>
                                                        <td width='311'>
                                                            <p>".$num.". ".$row->key."</p>
                                                        </td>
                                                        <td width='312'>
                                                            <p>".$row->value." <span>m²</span></p>
                                                        </td>
                                                    </tr>
                                                    ";

                                                    $num++;
                                                }
                                            }

                            echo "
                                            </tbody>
                                        </table>
                                    </div>
                                    
                                    <div class='flat-note'>".$this->translate->apartmant_note."</div>
                                </div>
                                <div class='flat-block flat-second'>
                                    <div class='flat_gallery'>
                                        <div class='flat-image'>
                                            <a href='".$apartment->featured."' data-fancybox>
                                                <img src='".$apartment->featured."' />
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            ";
                        }



                        echo "
                        </div>
                    </div>
                </div>
            ";
        }else {
            $block_and_rooms=$this->data->block_and_rooms;


            echo "
                <div class='steps-area'>
                        <div class='steps'>
                            
                            <div class='step-blocks'>
                                <div class='step-block step-number-area fontbold'>
                                    <div class='step-number-block'>
                                        <div class='step-number'>1</div>
                                        <div class='step-number-text'>" . $this->translate->mertebe . "</div>
                                    </div>
                                </div>
                                <div class='step-block step-inner-blocks'>
                                    <div class='non-flat-area fontbold'>" . $this->translate->q_y_sahesi . "</div>                        
                                </div>
                                <div class='step-block step-button'></div>
                            </div>
                            ";

            foreach ($block_and_rooms as $k => $v) {
                echo "
                    <div class='step-blocks'>
                        <div class='step-block step-number-area fontbold'>
                            <div class='step-number-block'>
                                <div class='step-number'>" . $v->floor_names . "</div>
                                <div class='step-number-text'>" . $this->translate->mertebe . "</div>
                            </div>
                        </div>
                        <div class='step-block step-inner-blocks'>
                            <div class='step-inner-block'>
                                <div class='block-icon-box'>
                                    <div class='block-icon'>
                                        <img src='" . ASSETS . "images/003-office.svg'  width='50' height='50'>
                                    </div>
                                    <div class='block-icon-details'>
                                        <div class='block-icon-sub-heading'>" . $this->translate->menzil_sayi . "</div>
                                        <div class='block-icon-heading fontbold'>" . $v->apartment_count . "</div>
                                    </div>
                                </div>
                            </div>
                            <div class='step-inner-block'>
                                <div class='block-icon-box'>
                                    <div class='block-icon'>
                                        <img src='" . ASSETS . "images/001-blueprint.svg' alt='Menzil novu' width='50' height='50'>
                                    </div>
                                    <div class='block-icon-details'>
                                        <div class='block-icon-sub-heading'>" . $this->translate->menziller_novu . "</div>
                                        <div class='block-icon-heading fontbold'>" . $v->room_types . " " . $this->translate->otaqli . "</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class='step-block step-button'>
                            <div class='block-button fontbold'>
                                <a href='" . $post->link . "?show_type=plans&floor_id=".$v->flor_id."&floor_ids=".$v->floor_ids."'>
                                    " . $this->translate->etrafli . "
                                    <span class='fa fa-arrow-right' aria-hidden='true'></span>
                                </a>
                            </div>
                        </div>
                    </div>
                ";
            }


            echo "
                            
                        </div>
                </div>
                ";
        }


            echo "
            </div>
        </div>
    </div>
</main>
";