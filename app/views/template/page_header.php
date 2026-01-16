<?php
if(!defined('check')){exit;}

$post=$this->post;

echo '
<div class="qodef-page-title qodef-m qodef-title--standard qodef-alignment--center qodef-vertical-alignment--window-top qodef--has-image " style="background-image: url('.$this->post->featured.')">
  <div class="qodef-m-inner">
    <div class="qodef-m-content qodef-content-grid ">
      
      ';
      
      if($post->type!=8){
        echo '
            <h1 class="qodef-m-title entry-title">'.$post->title.'</h1>
            <p class="qodef-m-subtitle">'.$post->excerpt.'</p>
            ';
      }
      
      echo '
    </div>
  </div>
</div>
';