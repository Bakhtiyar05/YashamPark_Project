<?php
if(!defined("check")){exit;}

echo "

                </div>
                <!-- END PAGE CONTENT WRAPPER -->
            </div>
            <!-- END PAGE CONTENT -->
        </div>
        <!-- END PAGE CONTAINER -->

        <!-- MESSAGE BOX-->
        <div class='message-box animated fadeIn' data-sound='alert' id='mb-signout'>
            <div class='mb-container'>
                <div class='mb-middle'>
                    <div class='mb-title'><span class='fa fa-sign-out'></span> ".$this->langs['logout']." ?</div>
                    <div class='mb-content'>
                        <p>".$this->langs['ask_logout']."</p>
                    </div>
                    <div class='mb-footer'>
                        <div class='pull-right'>
                            <a href='".BASE_URL."/?cont=user&act=logout' class='btn btn-success btn-lg'>".$this->langs['yes']."</a>
                            <button class='btn btn-default btn-lg mb-control-close'>".$this->langs['no']."</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- END MESSAGE BOX-->

<div class='ajax_loading_bg'>
    <div class='progress'>
        <div class='progress-bar progress-bar-success progress-bar-striped active' role='progressbar' aria-valuenow='40' aria-valuemin='0' aria-valuemax='100' style='width: 100%'>
            Loading...
        </div>
    </div>
</div>
";



echo $this->load_js(array("jquery-ui", "jquery.ui.touch-punch.min", "config", "langs/".$this->sytem_language->slug, "bootstrap.min",
    "sweetalert.min",
    "mcustomscrollbar/jquery.mCustomScrollbar.min",
    "validationengine/languages/jquery.validationEngine-".$this->sytem_language->slug, "validationengine/jquery.validationEngine",
    "bootstrap/bootstrap-select", "bootstrap/bootstrap-checkbox.min", "actions"));

//notification
echo $this->load_js(array("noty/jquery.noty", "noty/layouts/topRight", "noty/themes/default"));


//slug generator
echo $this->load_js(array('slug/check_slug'));

//editor
if((ACT=="add" || ACT=="edit") && (CONT=="post" || CONT=="user" || CONT=="price") || (CONT=='category' || CONT=='menu') ){
    echo $this->load_js(array("tinymce/tinymce.min", "tinymce/plugins/moxiemanager/js/moxman.loader.min",
        "jquery-ui-sliderAccess", "jquery-ui-timepicker-addon"));

    echo "<script src='".PUBLIC_URL."/js/post_add.js?v=4.0' ></script>";
}


if(in_array(CONT, array('menu', 'category', 'meta', 'make')) ){
    echo $this->load_js(array("nestable/jquery.nestable"));

    echo "<script src='".PUBLIC_URL."/js/menu/menu.js?v=6' ></script>";
}

$all=array('post', 'user', 'translate', 'price', 'customer', 'order');

if(in_array(ACT, array('all', 'update_all')) && in_array(CONT, $all)){
    echo $this->load_js(array("datatables/jquery.dataTables.min"));

    echo "<script src='".PUBLIC_URL."/js/post_all.js?v=5.0' ></script>";
}

if(!CONT|| CONT=="home") {
    echo $this->load_js(array("tagsinput/jquery.tagsinput.min", "kendo/kendo.all.min"));
    echo "
<script src='".PUBLIC_URL."/js/kendo_chart.js?v=2'></script>
<script>
    $(document).ready(function(){
        $('.tagsinput').each(function(){

            $(this).tagsInput({
            width: '100%',
            height:'auto',
            defaultText: langs.add_tag});
        })
    });
</script>
";
}



//file upload
if(CONT=="post" && ACT!="all") {
    echo "<script src='".PUBLIC_URL."/js/file_upload.js?v=1.1' ></script>";
}




if (CONT=='user' && in_array(ACT, array('add', 'edit'))){
    echo "
<script>
    $(document).ready(function() {
      
        $('.check_all_p').change(function() {
          var bu=$(this),
              id=bu.data('type');  
            
            $('.check_'+id).prop('checked', bu.prop('checked'));
        });
        
    });
</script>
";
}

if (CONT=='translate'){
    echo "
        <script>
            $(document).ready(function() {
                var ajax_req;
                
                $('.make_key').on('copy cut paste keyup', function() {
                  var bu=$(this),
                      val=$.trim(bu.val()),
                      tr_key=$('#tr_key');
                  
                  var data={
                    translate : true,
                     val : val
                  };
                  
                  $(window).unbind(ajax_func());
                  
                  if (ajax_req){
                      ajax_req.abort();
                  }
                  
                  if(val.length >  0){
                      
                      ajax_req=$.ajax({
                        url : BASE_URL+\"/ajax/ajax.php\",
                        type : \"POST\",
                        data : data,
                        dataType: \"json\",
                        cache: false,
                        success: function(cavab){
                            tr_key.val(cavab.translate);
                        }
                      });
                      
                  }else{
                      tr_key.val('');
                  }
                });
            });
        </script>
    ";
}

//main js

echo "
<script src='".PUBLIC_URL."/js/main.js?v=2'></script>
</body>
</html>
";
