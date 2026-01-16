<?php

if(!defined("check")){exit;}

$data=json_decode($this->data['site_data']->options, true);

echo "
<!-- START WIDGETS -->
<div class='row'>
    
    
    <div class='col-md-6'>
        <div class='panel panel-default'>
            
            <div class='panel-heading widget-header'>
                <h3 class='panel-title'>".$this->langs['site_info']."</h3>
            </div>

            <div class='panel-body posts'>
                <div class='demo-section k-content wide'>
                    <div id='chart'></div>
                </div>
            </div>
            
        </div>

    </div>


    <div class='col-md-6'>
        <div class='panel panel-default'>
            <div class='panel-heading widget-header'>
                <h3 class='panel-title'>".$this->langs['site_meta']."</h3>
            </div>

            <div class='panel-body '>
                <form role='form' id='site_date' method='post' class='form-horizontal' action='' onsubmit='return false;' autocomplete='off' >
                    <input type='hidden' id='token' name='token' value='".$this->validate->createToken()."'/>
                    ";
                        foreach ($this->langList() as $k => $v) {
                            echo "
                                <div class='form-group menu-group'>
                                    <label class='col-md-3 control-label post-control-label'>".$v->title."
                                        <small class='help-block'>".$v->title." ".$this->langs['menu_title']."</small>
                                    </label>
                                    <div class='col-md-9'>
                                        <input type='text' autocomplete='off' value='".$data['title'][$v->id]."' name='title[".$v->id."]'  class=' form-control'/>
                                    </div>
                                </div>
                            ";
                        }

                        echo "
                        <div class=' tabs home_tabs solid_border'>
                                <ul class='nav nav-tabs' role='tablist' style='padding: 0;'>
                                    ";
                                $active_class = true;
                                foreach ($this->langList() as $k => $v) {
                                    echo "<li ";if ($active_class) {echo "class='active'";}echo ">
                                        <a href='#tab-" . $v->id . "' role='tab' data-toggle='tab'>".strtoupper($v->slug)." <small>".$this->langs['site_title_desc']."</small></a>
                                        </li>";
                                    $active_class = false;
                                }
                                echo "
                                </ul>

                            <div class=' tab-content'>
                            ";
                            $active_class = true;
                            foreach ($this->langList() as $k => $v) {
                                echo "
                                    <div class='tab-pane ";
                                if ($active_class) {
                                    echo " active ";
                                }
                                echo "' id='tab-" . $v->id . "'>
                                        <textarea name='description[" . $v->id . "]' id='content[" . $v->id . "]' class='resize_no form-control ' >".$data['description'][$v->id]."</textarea>
                                    </div>
                                ";
                                $active_class = false;
                            }
                            echo "
                            </div>
                        </div>
                        ";

                        echo "
                        <div class=' tabs home_tabs tag_tabs solid_border'>
                                <ul class='nav nav-tabs' role='tablist' style='padding: 0;'>
                                    ";
                        $active_class = true;
                        foreach ($this->langList() as $k => $v) {
                            echo "<li ";if ($active_class) {echo "class='active'";}echo ">
                                    <a href='#keyword_tab-" . $v->id . "' role='tab' data-toggle='tab'>".strtoupper($v->slug)." <small>".$this->langs['seo_key']."</small></a>
                                </li>";
                            $active_class = false;
                        }
                        echo "
                            </ul>

                        <div class=' tab-content'>
                        ";

                        $active_class = true;
                        foreach ($this->langList() as $k => $v) {

                            echo " <div class='tab-pane ";
                            if ($active_class) {
                                echo " active ";
                            }
                            echo "' id='keyword_tab-" . $v->id . "'>
                                    <input type='text' autocomplete='off' name='keywords[".$v->id."]'  class='tagsinput form-control' value='".$data['keywords'][$v->id]."' />
                                </div>
                            ";
                            $active_class = false;
                        }
                        echo "
                            </div>
                        </div>

                        <div class='clearfix'></div>
                        
                        <div class='form-group menu-group solid_border'>
                            <label class='col-md-3 control-label post-control-label'>".$this->langs['google_index'].":
                                <small class='help-block '>".$this->langs['active_or_passive']."</small>
                            </label>
                            <div class='col-md-9'>
                                ";
                                $checked=($data['google_index']==1) ? "checked" : "";
                                echo "
                                <input type='checkbox' name='index' class='status' $checked value='1'>
                            </div>
                        </div>

                        <div class='form-group menu-group solid_border'>
                            <div class='col-md-12'>
                                <div class='btn-group pull-right'>
                                    <button class='btn btn-success' name='update' id='update_site_info'  type='button'>".$this->langs['keep_mind']."</button>
                                </div>
                            </div>
                        </div>
                </form>
            </div>

        </div>

    </div><!-- col md 6 right-->

</div>
<!-- END DASHBOARD WIDGETS -->
";
