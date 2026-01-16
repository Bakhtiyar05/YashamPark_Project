<?php
if(!defined("check")){exit;}

echo "
<!DOCTYPE html>
<html lang='".$this->sytem_language->slug, "'  >
<head>
    <meta charset='utf-8'>
    <title>".SITE_TITLE."</title>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge' />
    <meta name='robots' content='noindex'>
    <meta name='googlebot' content='noindex'>
    
    <link rel='icon' type='image/png' href='".SITE_FAVICON."' />

    <noscript>
        <meta http-equiv='refresh' content='0; url=".BASE_URL."/noJs.php'>
    </noscript>
    ";

echo $this->load_css(array("sweetalert", "theme-default"));

echo "
<style>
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
<div class='login-container'>
    <div class='login-box animated fadeInDown'>
        <div class='login-body'>
            <div class='login-logo'></div>
            <form id='validate' role='form' action='".BASE_URL."/?cont=user&act=login' class='form-horizontal form-material' method='post' autocomplete='off'>
            <input type='hidden' id='token' name='token' value='".$this->validate->createToken()."' />
            <div class='form-group'>
                <div class='col-md-12'>
                    <input type='text' class='validate[required] form-control' ".$this->validate->fillField('user')." name='user' autocomplete='off'
                     placeholder='".$this->langs['username']."' data-toggle='tooltip' data-placement='right' data-original-title='".$this->langs['username']."' />
                </div>
            </div>
            <div class='form-group'>
                <div class='col-md-12'>
                    <input type='password' class='validate[required,minSize[5],] form-control' name='pass' autocomplete='off'
                    placeholder='".$this->langs['pass']."' data-title='".$this->langs['pass']."' data-toggle='tooltip' data-placement='right' data-original-title='".$this->langs['pass']."'/>
                </div>
            </div>
            <div class='form-group login-form-group'>
                <div class='col-md-6 '>
                    <div class='pull pull-left menu-group '>
                        <input type='checkbox' name='remember' class='remember' value='1' />
                        <span class='remember_me'>".$this->langs['remember_me']."</span>
                    </div>
                </div>
                <div class='col-md-6'>
                     <button class='btn btn-danger btn-block login_btn' name='login' type='submit'>".$this->langs['login']."</button>
                </div>
            </div>
            </form>
        </div>
    </div>

</div>
";

echo $this->load_js(array("jquery-2.1.4.min", "config", "langs/".$this->sytem_language->slug, "sweetalert.min",
    "validationengine/languages/jquery.validationEngine-".$this->sytem_language->slug, "validationengine/jquery.validationEngine",
    "jquery-validation/jquery.validate",
    "bootstrap/bootstrap.min", "bootstrap/bootstrap-checkbox.min"));


if(isset($this->data['login_message'])){
    $redirect=($this->data['login_message']['redirect']) ? 'true' : 'false';

    echo "
        <script>
            function alert_func(text, title, type, login){
                title = (typeof(title) == 'undefined') ? langs.error : title;
                type = (typeof(type) == 'undefined') ? 'error' : type;

                if(login=='true'){
                    swal({
                        title: title,
                        text: text,
                        closeOnConfirm: false,
                        closeOnCancel: false,
                        allowOutsideClick: false,
                        imageUrl: '".PUBLIC_URL."/css/img/loading.gif',
                        timer: 2000,
                        showConfirmButton: false
                    });

                }else{
                   swal({
                        title: title,
                        text: text,
                        type: type,
                        confirmButtonText: langs.close ,
                        closeOnConfirm: true,
                        closeOnCancel: true,
                        allowOutsideClick: true
                    });
                }


            }

            alert_func('".$this->data['login_message']['message']."', '".$this->data['login_message']['title']."', '".$this->data['login_message']['type']."', '".$redirect."');
        </script>
    ";
}

echo "
<script>
    $(document).ready(function(){
        $('.remember').checkboxpicker();
        $(\"form[id^='validate']\").validationEngine('attach', {promptPosition : 'bottomLeft', scroll: false});
    });
</script>

</body>
</html>
";
