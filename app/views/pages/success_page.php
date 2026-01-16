<?php

if(!defined('check')){exit;}

$post=$this->post;

echo "
<section class='full success_page'>
    <div class='center '>
        <div class='full flex direction_column align_center success_page_in'>

            <img src='".$post->featured."' alt='".$post->title."' title='".$post->title."' />

            <h2>".$post->title."</h2>
            ".$post->content."

            <a href='".BASE_URL."/".$this->lang_slug."' class='btn btn-filled'>".$this->translate->home_page."</a>
        </div>
    </div>
</section>
";
