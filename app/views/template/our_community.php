<?php

if(!defined('check')){exit;}

$our_community=$this->data->our_community;
$class=(!isset($this->data->home_page)) ? ' our_community_section2 ' : '';

echo "
<section class='full our_community_section ".$class."'>
    <div class='center'>
        <div class='full flex align_center direction_column our_community_section_in'>

            <h2 class='flex align_center'>".$this->translate->our_community."</h2>

            <ul class='our_community_slider full has_arrow'>
            ";

            foreach ($our_community as $k => $v){
                echo "<li>
                        <a href='".$v->metas->link."'  title='".$v->title."'  target='_blank'><img src='".$v->featured."' alt='".$v->title."' title='".$v->title."' /></a>
                      </li>";
            }

            echo "
            </ul>

        </div>
    </div>
</section>

";
