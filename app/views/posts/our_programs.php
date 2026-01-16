<?php


if(!defined('check')){exit;}

$post=$this->post;
$logo=$this->objectToArray($post->metas->logo);

$key='btn_title_'.$this->model_lang;
$btn_text=$post->metas->{$key};

$timelines=$this->data->timelines;
$admission_prosses=$this->data->admission_prosses;
$support_functions=$this->data->support_functions;

echo "
<section class='full join_academy_top'>
    <div class='center'>
        <div class='full join_academy_top_in flex justify_between'>

            <div class='page_top_right_section'>
                <img src='".$post->featured."' alt='".$post->title."' title='".$post->title."' class='full full_h fit-cover' />

                <span class='full_h full image_cover_bg'></span>

                <span class='border_span border_span_1 border_span_1_2'></span>
                <span class='border_span border_span_2 border_span_2_2'></span>
            </div>

            <div class='flex direction_column join_acc_left'>
                <div class='flex direction_column join_acc_logo_box join_acc_logo_box_web'>
                    <img src='".$logo[0]."'  alt='".$post->title."' title='".$post->title."' class='join_acc_logo' />
                </div>

                <div class='flex direction_column join_acc_left_info_box full'>
                    ".$post->content."
                </div>
                ";

                if(!empty($btn_text)){
                    echo "
                        <div class='full flex justify_end join_us_arrow_box flex_wrap align_end' >
                            <span  class='join_us_arrow has_bg' ></span>
                            <a href='".$post->metas->btn_link."' class='btn btn-filled' target='_blank'>".$btn_text."</a>
                        </div>
                    ";
                }

                echo "
            </div>
            
            <div class='flex direction_column join_acc_logo_box join_acc_logo_box_mobile'>
                <img src='".$logo[0]."' alt='".$post->title."' title='".$post->title."' class='join_acc_logo' />
            </div>

        </div>
    </div>
</section>

<section class='full our_programs_list_section'>
    <div class='center'>
        <div class='full flex direction_column our_programs_list_section_in'>
";

        if (!empty($timelines)) {
            echo "
            <h2 class='full flex justify_center align_start section_title section_title_2'>
                <span class='section_title_counter flex justify_center align_center' data-count='1'></span>
                " . $this->translate->program_timeline . "
            </h2>

            <div class='full time_line_box flex direction_column'>

                <div class='full time_line_section time_line_top_section'>
                    <ul class='full flex justify_between time_line_list time_line_list_top'>
                        ";

            foreach ($timelines as $k => $v) {
                $index = $k + 1;
                if ( ($index == 1 || $index == 3 || $index == 5) || IS_MOBILE) {
                    echo "
                        <li>
                            <div class='full flex justify_between time_line_title'>
                                <h2>" . $v->title . "</h2>
                                <span>" . $v->metas->week . " " . $this->translate->weeks . "</span>
                            </div>

                            <div class='full time_line_desc' data-count='0" . $index . "'>
                                " . $v->content . "
                            </div>

                            <span class='time_line_icon_box flex align_center justify_center'>
                                <img src='" . $v->featured . "' alt='" . $v->title . "' title='" . $v->title . "' class='fit-contain' />
                            </span>
                        </li>
                    ";
                }

            }

            echo "
                    </ul>
                </div>

                <div class='full time_line_section time_line_bottom_section'>
                    <ul class='full flex justify_center time_line_list time_line_list_bottom'>
                    ";

            foreach ($timelines as $k => $v) {
                $index = $k + 1;
                if ($index == 2 || $index == 4) {
                    echo "
                                <li>
                                    <div class='full flex justify_between time_line_title'>
                                        <h2>" . $v->title . "</h2>
                                        <span>" . $v->metas->week . " " . $this->translate->weeks . "</span>
                                    </div>
        
                                    <div class='full time_line_desc' data-count='0" . $index . "'>
                                        " . $v->content . "
                                    </div>
        
                                    <span class='time_line_icon_box flex align_center justify_center'>
                                        <img src='" . $v->featured . "' alt='" . $v->title . "' title='" . $v->title . "' class='fit-contain' />
                                    </span>
                                </li>
                            ";
                }

            }

            echo " 
                    </ul>
                </div>

            </div>
        ";
        }

        if (!empty((array)$admission_prosses) ) {
            echo "
            <div class='full admission_prosses_box_main' >
                <h2 class='full flex justify_center align_start section_title section_title_2'>
                    <span class='section_title_counter flex justify_center align_center' data-count='2'></span>
                    " . $this->translate->qebul_prosesi . "
                </h2>

                <div class='full admission_prosses_box'>
                    <ul class='full flex justify_between pillar_list admission_prosses_list' >
                        ";

            foreach ($admission_prosses as $k => $v) {
                echo "
                            <li>
                                <img src='" . $v->featured . "' alt='" . $v->title . "' title='" . $v->title . "'  />
                                <div class='full flex align_end justify_between pillar_item_title pillar_item_title2'>
                                    <h2>" . $v->title . "</h2>
                                    <span class='add_step_info'>" . $this->translate->step . " " . $v->metas->step . "</span>
                                </div>
    
                                " . $v->content . "
                            </li>
                            ";
            }

            echo "
                    </ul>
                </div>

            </div>
        ";
        }

        if(!empty($support_functions)) {
            echo "
            <div class='full support_functions_box_main' >
                <h2 class='full flex justify_center align_start section_title section_title_2'>
                    <span class='section_title_counter flex justify_center align_center' data-count='3'></span>
                    " . $this->translate->support_functions . "
                </h2>

                <ul class='full flex flex_wrap support_functions_list'>
                    ";
            foreach ($support_functions as $k => $v) {
                $i = $k + 1;
                $filled = $i == 1 || $i == 4 || $i == 5 || $i == 8 || $i == 9 || $i == 10 ? 'filled' : 'has_border';

                echo "
                                <li class='" . $filled . "'>
                                    <img src='" . $v->featured . "' alt='" . $v->title . "' title='" . $v->title . "' class='fit-cover' />
    
                                    <div class='flex direction_column support_functions_info'>
                                        <h2>" . $v->title . "</h2>
                                        " . $v->content . "
                                    </div>
                                </li>
                            ";
            }
            echo "
                </ul>

            </div>
        ";
        }

        if (!empty($btn_text)){
            echo "
                <div class='full flex justify_center '>
                    <a href='".$post->metas->btn_link."'  target='_blank' class='btn btn-filled apply_now_btn'>".$this->translate->apply_now."</a>
                </div>
            ";
        }

        echo "
        </div>
    </div>
</section>
";

$this->render(['template/accelerate_program']);