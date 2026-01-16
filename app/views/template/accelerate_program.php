<?php

if(!defined('check')){exit;}

$accelerate_program=$this->data->accelerate_program;
$btn_title=$this->translate->join_us;

if (isset($this->data->acceleration_programs)){
    $accelerate_program=$this->objectToArray($this->data->acceleration_programs)[0];

    $key='btn_title_'.$this->model_lang;
    $btn_title=$accelerate_program->metas->{$key};
}

echo "
<section class='accelerate_program_section full'>
    <div class='center'>
        <div class='full accelerate_program_section_in flex align_center justify_between'>

            <div class='flex direction_column accelerate_program_left_side'>
                <h2>".$accelerate_program->title."</h2>

                <div class='flex '>
                    <div>
                        <svg width='22' height='22' viewBox='0 0 22 22' fill='none' xmlns='http://www.w3.org/2000/svg'>
                            <rect width='22' height='22' rx='11' fill='white'/>
                            <path fill-rule='evenodd' clip-rule='evenodd' d='M15.4 14.025C15.4 14.7844 14.7844 15.4 14.025 15.4L6.05 15.4C5.74624 15.4 5.5 15.6462 5.5 15.95C5.5 16.2538 5.74624 16.5 6.05 16.5L14.025 16.5C15.3919 16.5 16.5 15.3919 16.5 14.025C16.5 12.6581 15.3919 11.55 14.025 11.55L7.975 11.55C7.21561 11.55 6.6 10.9344 6.6 10.175C6.6 9.41561 7.21561 8.8 7.975 8.8L14.6402 8.8L13.3996 10.0649C13.1869 10.2817 13.1903 10.63 13.4072 10.8427C13.6241 11.0554 13.9723 11.052 14.185 10.8351L16.3427 8.63511C16.5524 8.42122 16.5524 8.07878 16.3427 7.86489L14.185 5.66488C13.9723 5.44802 13.6241 5.44464 13.4072 5.65733C13.1903 5.87003 13.1869 6.21825 13.3996 6.43511L14.6402 7.7L7.975 7.7C6.6081 7.7 5.5 8.80809 5.5 10.175C5.5 11.5419 6.60809 12.65 7.975 12.65L14.025 12.65C14.7844 12.65 15.4 13.2656 15.4 14.025Z' fill='#502688'/>
                        </svg>
                    </div>

                    ".$accelerate_program->content."
                </div>

                <a href='".$accelerate_program->metas->link."' title='".$accelerate_program->title."' target='_blank' class='btn btn-white'>".$btn_title."</a>
            </div>

            <img src='".$accelerate_program->featured."' alt='".$accelerate_program->title."' title='".$accelerate_program->title."' />

        </div>
    </div>
</section>

";
