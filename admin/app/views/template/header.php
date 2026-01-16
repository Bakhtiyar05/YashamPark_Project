<?php
if(!defined("check")){exit;}

echo "
<!DOCTYPE html>
<html lang='".$this->sytem_language->slug, "'>
<head>
    <noscript>
        <meta http-equiv='refresh' content='0; url=".BASE_URL."/?cont=user&act=logout'>
    </noscript>

    <meta charset='utf-8'>
    <title>".SITE_TITLE."</title>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <meta name='robots' content='noindex'>
    <meta name='googlebot' content='noindex'>
    
     <base href='".SITE_URL."' />
    
    <link rel='icon' type='image/png' href='".SITE_FAVICON."' />
    ";

    echo "<script>var BASE_URL='".BASE_URL."'; var BASE_URL_MAIN='".BASE_URL."'; const SITE_URL='".SITE_URL."';</script>";
    echo $this->load_js(array('jquery-2.1.4.min'));

    if(!CONT || CONT=='home'){
        echo $this->load_css(array("kendo/kendo.common.min", "kendo/kendo.default.min"));
    }

    if(ACT=="add" || ACT=="edit" || (CONT=="neswletter" && ACT=="all")){
        echo $this->load_css(array("jquery-ui-timepicker-addon"));
    }

    echo $this->load_css(array("sweetalert", "jquery-ui"));
echo "
    
    <link rel='stylesheet' href='".PUBLIC_URL."/css/theme-default.css?tuyu' />
    
    <script src=\"https://kit.fontawesome.com/0f2cb1266f.js\" ></script> 
    
    <link rel='stylesheet' href='".PUBLIC_URL."/css/theme-default.css?dfgf=3.3' /> 
    <style>
        .search_location_box{
            height: auto;
            display: flex;
            flex-direction: column;
            flex-wrap: wrap; 
        }
        
        .selected_location_box{
            margin-bottom:7px;
        }
        
        div._loc_list{
            display: flex;
            flex-wrap: wrap;
            text-align: left;
            border-color: transparent;
            background-color: transparent;
            min-height: unset;
        }
        
        div.table_loc_list{
            width: 300px;
        }
        
        div.table_loc_list span.tag{
            padding-left: 5px;
        }
        
        .login-container .login-box .login-logo,
        .x-navigation>li.xn-logo>a:first-child{
            background-image: url('".SITE_LOGO."');
        }
        
        .x-navigation.x-navigation-minimized>li.xn-logo>a:first-child{
            background-image: url('".SITE_FAVICON."');
        }
    </style>
    
    
</head>
<body>
";

if (LOADING){
    echo "<div class='loading'></div>";
}

echo "
 <!-- START PAGE CONTAINER -->
        <div class='page-container'>

            <!-- START PAGE SIDEBAR -->
            <div class='page-sidebar'>
                <!-- START X-NAVIGATION -->
                <ul class='x-navigation'>
                    <li class='xn-logo'>
                        <a href='".BASE_URL."'></a>
                        <a href='#' class='x-navigation-control'></a>
                    </li>


                    <li "; if(!CONT){echo "class='active'"; } echo " >
                        <a href='".BASE_URL."' >
                        <span class='fa fa-home'></span> <span class='xn-text'>".$this->langs['home_page']."</span>
                        </a>
                    </li>
                    ";

                    $permission_list=$this->permission_list;

                    foreach($this->menus() as $k => $menu){
                        $opt=json_decode($menu->options, true);

                        $view=(isset($permission_list[$menu->id]) && $permission_list[$menu->id]['view']==1) ? true : false;
                        $add=(isset($permission_list[$menu->id]) && $permission_list[$menu->id]['add']==1) ? true : false;
                        $edit=(isset($permission_list[$menu->id]) && $permission_list[$menu->id]['edit']==1) ? true : false;
                        $delete=(isset($permission_list[$menu->id]) && $permission_list[$menu->id]['delete']==1) ? true : false;

                       if (!$view && !$add && !$edit && !$delete){
                           continue;
                       }

                        echo "
                            <li class='xn-openable "; if((TYPE==$menu->id && CONT==$opt['cont']) ||
                            (in_array(CONT, array('category', 'meta', 'post')) && TYPE==$menu->id) ||
                            (CONT=='meta' && $menu->id ==13)){echo " active "; } echo "'>
                                <a href='".BASE_URL."/?cont=".$opt['cont']."&act=all&type=".$menu->id."'>
                                <span class='fa fa-".$opt['icon']."'></span>
                                <span class='xn-text'>".$opt['name']['all']."</span>
                                </a>
                            <ul>
                            ";


                            if ($view){
                                echo "
                                <li "; if(TYPE==$menu->id && CONT==$opt['cont'] && ACT=='all'){echo "class='active'"; } echo " >
                                    <a href='".BASE_URL."/?cont=".$opt['cont']."&act=all&type=".$menu->id."'>
                                    <span class='xn-text'>".$opt['name']['all']."</span></a>
                                </li>
                                ";
                            }

                            if($opt['add_btn'] && $add){
                                echo "
                                    <li "; if(TYPE==$menu->id && CONT==$opt['cont'] && ACT=='add'){echo "class='active'"; } echo " >
                                        <a href='".BASE_URL."/?cont=".$opt['cont']."&act=add&type=".$menu->id."'>
                                        <span class='xn-text'>".$opt['name']['single']." ".$this->langs['add_lower']."</span></a>
                                    </li>";
                            }

                            if($opt['category'] && $add){
                                echo "
                                <li ";if(TYPE==$menu->id && CONT=='category'){echo "class='active'"; } echo " >
                                    <a href='".BASE_URL."/?cont=category&act=all&type=".$menu->id."'>
                                    <span class='xn-text'>".$this->langs['categories']."</span></a>
                                </li>
                                ";
                            }


                            echo "
                            </ul>
                        </li>
                        ";
                    }

                    foreach($this->menus(2) as $user){
                        $opt=json_decode($user->options, true);

                        $view=(isset($permission_list[$menu->id]) && $permission_list[$menu->id]['view']==1) ? true : false;
                        $add=(isset($permission_list[$menu->id]) && $permission_list[$menu->id]['add']==1) ? true : false;
                        $edit=(isset($permission_list[$menu->id]) && $permission_list[$menu->id]['edit']==1) ? true : false;
                        $delete=(isset($permission_list[$menu->id]) && $permission_list[$menu->id]['delete']==1) ? true : false;

                        if (!$view && !$add && !$edit && !$delete){
                           continue;
                        }

                        echo "
                        <li class='xn-openable "; if(CONT=='user'){echo " active "; } echo "'>
                            <a href='".BASE_URL."/?cont=user&act=all'>
                            <span class='fa fa-".$opt['icon']."'></span>
                            <span class='xn-text'>".$opt['name']['all']."</span>
                            </a>
                            <ul>
                            ";

                                if ($view){
                                    echo "
                                    <li "; if(CONT=='user' && ACT=="all"){echo "class='active'"; } echo " >
                                        <a href='".BASE_URL."/?cont=user&act=all'>
                                        <span class='xn-text'>".$opt['name']['all']."</span></a>
                                    </li>
                                    ";
                                }

                                if($add){
                                    echo "
                                        <li "; if(CONT=='user' && ACT=="add"){echo "class='active'"; } echo " >
                                            <a href='".BASE_URL."/?cont=user&act=add'>
                                            <span class='xn-text'>".$opt['name']['single']." ".$this->langs['add_lower']."</span></a>
                                        </li>
                                    ";
                                }
                            echo "
                            </ul>
                        </li>
                        ";
                    }

                    foreach($this->menus(1) as $menu){
                        $opt=json_decode($menu->options, true);
                        $this->menu_opt=$opt;

                        $view=(isset($permission_list[$menu->id]) && $permission_list[$menu->id]['view']==1) ? true : false;
                        $add=(isset($permission_list[$menu->id]) && $permission_list[$menu->id]['add']==1) ? true : false;
                        $edit=(isset($permission_list[$menu->id]) && $permission_list[$menu->id]['edit']==1) ? true : false;
                        $delete=(isset($permission_list[$menu->id]) && $permission_list[$menu->id]['delete']==1) ? true : false;

                        if (!$view && !$add && !$edit && !$delete){
                           continue;
                        }

                        echo "
                        <li class='xn-openable "; if(CONT=='menu'){echo " active "; } echo "'>
                            <a href='".BASE_URL."/?cont=menu&act=all&type=1'>
                            <span class='fa fa-".$opt['icon']."'></span>
                            <span class='xn-text'>".$opt['name']['all']."</span>
                            </a>
                            <ul>
                            ";

                        if ($add){
                            foreach($opt['positions'] as $k => $v){
                                echo "
                                <li "; if(TYPE==$k){echo "class='active'"; } echo " >
                                    <a href='".BASE_URL."/?cont=menu&act=all&type=$k'>
                                    <span class='xn-text'>".$v." ".$opt['name']['all']."</span>

                                    </a>
                                </li>";
                            }
                        }

                            echo "
                            </ul>
                        </li>
                        ";
                    }

                    foreach($this->menus(4) as $menu){
                        $opt=json_decode($menu->options, true);

                        $view=(isset($permission_list[$menu->id]) && $permission_list[$menu->id]['view']==1) ? true : false;
                        $add=(isset($permission_list[$menu->id]) && $permission_list[$menu->id]['add']==1) ? true : false;
                        $edit=(isset($permission_list[$menu->id]) && $permission_list[$menu->id]['edit']==1) ? true : false;
                        $delete=(isset($permission_list[$menu->id]) && $permission_list[$menu->id]['delete']==1) ? true : false;

                        if (!$view && !$add && !$edit && !$delete){
                           continue;
                        }

                        echo "
                            <li class='xn-openable "; if( CONT=='translate'){echo " active "; } echo "'>
                                <a href='".BASE_URL."/?cont=translate&act=all&type=".$menu->id."'>
                                <span class='fa fa-".$opt['icon']."'></span>
                                <span class='xn-text'>".$opt['name']['all']."</span>
                            </a>
                            <ul>
                            ";

                           if ($view){
                               echo "
                                    <li "; if(CONT=='translate' && ACT=='all'){echo "class='active'"; } echo " >
                                        <a href='".BASE_URL."/?cont=translate&act=all&type=".$menu->id."'>
                                        <span class='xn-text'>".$opt['name']['all']."</span></a>
                                    </li>
                                ";
                           }

                            if ($add){
                                echo "

                                <li "; if(CONT=='translate' && ACT=='add'){echo "class='active'"; } echo " >
                                    <a href='".BASE_URL."/?cont=translate&act=add&type=".$menu->id."'>
                                    <span class='xn-text'>".$opt['name']['single']." ".$this->langs['add_lower']."</span></a>
                                </li>                          
                            ";
                            }

                        echo "        
                            </ul>
                        </li>
                        ";
                    }


                    foreach($this->menus(5) as $menu){
                        $opt=json_decode($menu->options, true);

                        $view=(isset($permission_list[$menu->id]) && $permission_list[$menu->id]['view']==1) ? true : false;
                        $add=(isset($permission_list[$menu->id]) && $permission_list[$menu->id]['add']==1) ? true : false;
                        $edit=(isset($permission_list[$menu->id]) && $permission_list[$menu->id]['edit']==1) ? true : false;
                        $delete=(isset($permission_list[$menu->id]) && $permission_list[$menu->id]['delete']==1) ? true : false;

                        if (!$view && !$add && !$edit && !$delete){
                           continue;
                        }

                        if ($view){
                            echo "
                            <li class=' "; if((TYPE==$menu->id && CONT=='setting')){echo " active "; } echo "'>
                                <a href='".BASE_URL."/?cont=setting&act=all&type=".$menu->id."'>
                                <span class='fa fa-".$opt['icon']."'></span>
                                <span class='xn-text'>".$opt['name']['all']."</span>
                            </a>
                        </li>
                        ";
                        }
                    }


                echo "

                </ul>
                <!-- END X-NAVIGATION -->
            </div>
            <!-- END PAGE SIDEBAR -->

            <!-- PAGE CONTENT -->
            <div class='page-content'>

                <!-- START X-NAVIGATION VERTICAL -->
                <ul class='x-navigation x-navigation-horizontal x-navigation-panel'>
                    <!-- TOGGLE NAVIGATION -->
                    <li class='xn-icon-button'>
                        <a href='#' class='x-navigation-minimize'><span class='fa fa-dedent'></span></a>
                    </li>
                    <!-- END TOGGLE NAVIGATION -->


                    <!-- POWER OFF -->
                    <li class='xn-icon-button pull-right last'>
                        <a href='#'><span class='fa fa-power-off'></span></a>
                        <ul class='xn-drop-left animated zoomIn'>
                            <li><a href='#'><span class='fa fa-lock'></span> ".$this->langs['lock_screen']."</a></li>
                            <li><a href='#' class='mb-control' data-box='#mb-signout'><span class='fa fa-sign-out'></span> ".$this->langs['logout']."</a></li>
                        </ul>
                    </li>
                    <!-- END POWER OFF -->

                    <!-- User bar -->
                    <li class='xn-icon-button pull-right'>
                        <a href='#' style='padding: 0'><span ><img src='".str_replace('..', SITE_URL, $this->getUser()->avatar)."' style='width: 40px; height:40px; margin-top:5px;' /></span></a>
                        <span style='color: #ccc; padding: 16.5px 10px; float:left; cursor:pointer;border-right: 1px solid #ccc;' >".$this->langs['hello'].$this->getUser()->name." ".$this->getUser()->surname."</span>
                        <ul class='xn-drop-left xn-drop-white animated zoomIn'>
                            <li><a href='".BASE_URL."?cont=user&act=edit&id=".$this->getUser()->id."'> ".$this->langs['profile']."</a></li>
                        </ul>
                    </li>


                    <!-- END user bar -->
                </ul>
                <!-- END X-NAVIGATION VERTICAL -->


                <!-- PAGE CONTENT WRAPPER -->
                <div class='page-content-wrap page-content-wrap_margin'>

";
