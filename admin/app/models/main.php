<?php

if(!defined("check")){exit;}

class MainModel{
    protected $def_lang_id;
    protected $db;

    public function __construct()
    {
        $this->db=DB::getInstance();
        $this->getDefaultLang();
    }

    private function getDefaultLang(){
        $this->def_lang_id=DEFAULT_LANG_ID;
    }

    public function json_generate($value)
    {
        $from = array('\u00fc','\u00f6','\u011f','\u0131','\u0259','\u00e7','\u015f','\u00dc','\u00d6','\u011e','\u0130','\u018f','\u00c7','\u015e');
        $to = array('ü','ö','ğ','ı','ə','ç','ş','Ü','Ö','Ğ','İ','Ə','Ç','Ş');
        return str_replace($from, $to, json_encode($value));
    }

    public function featured($src){
        return '..'.substr($src, strpos($src, '/uploads/'));
    }

}