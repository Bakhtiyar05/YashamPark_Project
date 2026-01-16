<?php

if(!defined('check')){exit;}

$post=$this->post;

echo "
<section class='full faq_top_section has_bg' style='background-image: url(\"".$post->featured."\")'>
    <div class='center'>
        <div class='full faq_top_section_in flex direction_column'>
            <h2>".$post->title."</h2>
        </div>
    </div>
</section>

<section class='full default_page_section ' >
    <div class='center'>
        <div class='full faq_list_section_in flex direction_column'>
            ".$post->content."
        </div>
    </div>
</section>
";
