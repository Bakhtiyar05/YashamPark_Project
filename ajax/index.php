<?php

if (
    isset($_POST['saveForm']) ||
    isset($_POST['ajaxForm'])

    /*&& isset($_SERVER['HTTP_X_REQUESTED_WITH'])*/
){
    ob_start();
    define('check', true);
    define('FILE_PATH', str_replace(array('ajax/index.php', '\\'), array('', '/'), __FILE__));


    require_once '../app/config/config.php';

    define('LANG_SLUG', DEF_LANG);
    define('SLUG', '');

    require_once '../app/libs/validate.php';
    require_once '../app/libs/db.php';
    require_once '../app/models/main.php';
    require_once '../app/models/model.php';
    require_once '../app/libs/controller.php';
    require_once '../app/models/post.php';
    require_once '../app/libs/mailer.php';

    @extract($_POST, EXTR_SKIP);

    $user_info['type']='error';

    $val=Validate::getInstance();
    $cont=new Controller();

    if(!$val->checkToken($token) || !$val->checkToken($validate, BASE_URL)){
        header('location:'.BASE_URL); exit;
    }

    /*if(
        isset($_POST['g-recaptcha-response']) &&
        !empty($_POST['g-recaptcha-response']) && $val->validateCaptcha()

    ) {*/


    $featured_path='';

    if (isset($_FILES['featured']) && !empty($_FILES['featured'])){
        $featured=$cont->uploadFile($_FILES['featured']);

        $featured_path='../'.$featured['ok']['file_path'];
    }

    $post_model=PostModel::getInstance(DEF_LANG_ID, DEF_LANG, '');

    $user_info['type']='success';
    $user_info['message']='success';
    $user_info['next_page']='/';


    if ($post_type==11){
        require_once '../app/models/user.php';
        $user_model=UserModel::getInstance(DEF_LANG_ID, DEF_LANG, '');

        //1 check email
        if (!$user_model->checkEmail($meta[5])){
            //
            $insert_and_get_id=$post_model->contactForm($post_type, [], $meta, $featured_path);

            //
            $user_model->registerUser($insert_and_get_id, $meta[5], $pass1);

            $user_info['message']='successfully_registered';
            $user_info['next_page']='/daxil-ol';

        }else{
            $user_info['type']='error';
            $user_info['message']='already_registered';
        }



    }else if($post_type=='login'){
        require_once '../app/models/user.php';
        $user_model=UserModel::getInstance(DEF_LANG_ID, DEF_LANG, '');

        $check_login=$user_model->login($email, $password);

        //1 check email
        if ($check_login){

            $logged_user_data=$post_model->getPostById($check_login->post_id);
            $logged_user_data->profile_status=$check_login->profile_status;


            $cont->createSessions(array(
                'user_login' => true,
                'logged_user'=>$logged_user_data
            ));

            $user_info['message']='you_are_entering';
            $user_info['next_page']='/randevularim';



        }else{
            $user_info['type']='error';
            $user_info['message']='email_or_password_is_incorrect';
        }

    }else if($post_type=='reset_password'){
        require_once '../app/models/user.php';
        $user_model=UserModel::getInstance(DEF_LANG_ID, DEF_LANG, '');

        $check_email=$user_model->checkEmail($email);

        //1 check email
        if ($check_email){
            $new_pass=$user_model->resetPassword($check_email->post_id);
            //send mail
            $mailer=Mailer::getInstance();


            $subject='Şifrəmi unutdum';
            $message="Profilinizə daxil olmaq üçün aşağıdakı şifrədən istifadə edə bilərsiniz.<br/>";
            $message .="Yeni şifrə: <strong>".$new_pass."</strong>";

            $send=$mailer->sendMail($check_email->email, $subject, $message);


            $user_info['message']='new_password_sent';
            $user_info['next_page']='/daxil-ol';



        }else{
            $user_info['type']='error';
            $user_info['message']='you_entered_is_invalid';
        }

    }else if($post_type=='update_profile'){
        require_once '../app/models/user.php';
        $user_model=UserModel::getInstance(DEF_LANG_ID, DEF_LANG, '');

        $featured_path='';

        if (isset($_FILES['featured']) && !empty($_FILES['featured'])){
            $featured=$cont->uploadFile($_FILES['featured']);

            $featured_path='../'.$featured['ok']['file_path'];
        }

        $user_model->updateProfile($featured_path);

        //update session
        $logged_user_data=$post_model->getPostById($_SESSION['logged_user']->id);
        $logged_user_data->profile_status=$_SESSION['logged_user']->profile_status;


        $cont->createSessions(array(
            'user_login' => true,
            'logged_user'=>$logged_user_data
        ));

        $user_info['message']='updated_successfully';
        $user_info['next_page']='/profil';

    }else if($post_type=='update_password'){
        require_once '../app/models/user.php';
        $user_model=UserModel::getInstance(DEF_LANG_ID, DEF_LANG, '');

        $new_pass=$user_model->resetPassword($_SESSION['logged_user']->id, $pass1);
        $user_info['message']='password_updated';

    }else if($post_type=='update_profile_status'){
        require_once '../app/models/user.php';
        $user_model=UserModel::getInstance(DEF_LANG_ID, DEF_LANG, '');

        $logged_user_data=$_SESSION['logged_user'];
        $new_status=$logged_user_data->profile_status==1 ? 0 : 1;

        $user_model->updateProfileStatus($_SESSION['logged_user']->id, $new_status);

        $user_info['message']='password_updated';
        $user_info['new_status']=$new_status;


        $logged_user_data->profile_status=$new_status;

        $cont->createSessions(array(
            'user_login' => true,
            'logged_user'=>$logged_user_data
        ));

    }else if($post_type=='accept_or_cancel_service'){
        require_once '../app/models/user.php';
        $user_model=UserModel::getInstance(DEF_LANG_ID, DEF_LANG, '');

        $check_appointment=$user_model->checkAppointmentStatus($id);
        $user_id=$_SESSION['logged_user']->id;

        //1 check email
        if ($check_appointment->status==5 && $check_appointment->parent!=$user_id){
            $user_info['type']='error';
            $user_info['message']='service_accepted';

        }else{
            $mailer=Mailer::getInstance();

            $subject=$type=='accept' ? 'Müraciət qəbul olundu' : 'Müraciətdən imtina olundu';
            $message="Adminə daxil oluraq müraciətə baxa bilərsiniz. <br/>";
            $message .="ID: <strong>".$id."</strong>";

            $send=$mailer->sendMail('jetcare.nurse@gmail.com', $subject, $message);

            $new_status=$type=='accept' ? 5 : 3;
            $parent_id=$type=='accept' ? $user_id : 0;

            $user_model->acceptOrCancelService($id, $new_status, $parent_id);

            //cancel service log
            if ($type=='cancel'){
                $user_model->cancelServiceLog($id, $user_id);
            }

            //get app data
            $get_app_data=$user_model->getAppointmentById($id);

            //send sms to user


            if($type=='accept'){
                $app_date=date('d.m.Y H:i', strtotime($get_app_data->app_date));

                require_once '../app/libs/sms.php';
                $sms_sender=SmsSender::getInstance();
                $sms_body="Sizin ".$app_date." tarixli randevunuz qeyde alindi. Imtina etmek istedikde +994514004346 nomresi ile elaqe saxlamaginizi xahis edirik.";

                $send_sms=$sms_sender::SendSms($get_app_data->phone_number, $sms_body);

            }



            $user_info['type']='success';
            $user_info['message']=$type=='accept' ? 'service_accepted_success' : 'service_cancel_success';
        }

    }else if($post_type=='check_promo_code'){
        require_once '../app/models/user.php';
        $user_model=UserModel::getInstance(DEF_LANG_ID, DEF_LANG, '');

        $check_promo_code=$user_model->checkPromoCode($promo_code);

        $discount=!empty($check_promo_code) ? $check_promo_code->discount : 0;

        $user_info['discount']=$discount;

    }else{
        $check_meta=$meta ?? false;

        $insert_and_get_id=$post_model->contactForm($post_type, [], $check_meta, $featured_path);

        if ($post_type==10){
            $mailer=Mailer::getInstance();


            $subject='Yeni müraciət';
            $message="Yeni müraciət daxil olmuşdur. Admin paneldən detaylı baxa bilərsiniz. <br/>";
            $message .="ID: <strong>".$insert_and_get_id."</strong>";

            $send=$mailer->sendMail('jetcare.nurse@gmail.com', $subject, $message);

            $user_info['next_page']='/';
        }


    }



    echo json_encode($user_info);

    /*}else{
        $this->user_info->message=$this->translate->v_form;
    }*/

}else{
    header('location:index.php');
    exit;
}
