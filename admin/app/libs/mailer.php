<?php

if(!defined('check')){exit;}

class Mail
{
    private static $instance = NULL;

    private function __construct() {}

    private function __clone() {}

    public static function getInstance() {
        if(is_null(self::$instance)){
            self::$instance=new Mail();
        }

        return self::$instance;
    }

    //send mail
    public function sendMail($sendTo, $subject, $from='', $message, $cc=false, $files=false)
    {
        require_once 'Mailer/PHPMailer.php';
        require_once 'Mailer/Smtp.php';

        $email = new PHPMailer();
        
        //$email->SMTPDebug = 2;
    
        $email->IsSMTP();
        $email->Host = 'smtp.yandex.com';
        $email->SMTPAuth = true;
        $email->Username = 'info@ismytransfer.com';
        $email->Password = 'zza7livKAFAV';
        $email->SMTPSecure = 'tls';
        $email->SMTPOptions = array (
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true)
            );
        $email->Port = 587;
        $email->SetFrom('info@ismytransfer.com', 'İsmyTransfer.com');

        
        
        
        if (is_array($sendTo) && !empty((array)$sendTo)) {
            foreach($sendTo as $to){
                $email->AddAddress($to, '');
            }
        }elseif(!empty($sendTo)){
            $email->AddAddress($sendTo, '');
        }

        if (is_array($cc) && !empty((array)$cc)) {
            foreach($cc as $c){
                $email->addCC($c, '');
            }
        }elseif(!empty($cc)){
            $email->addCC($cc, '');
        }

        if(is_array($files) && !empty((array)$files)){
            foreach($files as $file){
                $email->addAttachment($file);
            }
        }

        $email->CharSet = 'UTF-8';

        $email->Subject = $subject;

        $email_content =$message;
        $email_content .=self::emailBottom();

        $email->MsgHTML($email_content);
        //$email->AddEmbeddedImage('".ASSETS."images/favicon.png');


        return (!$email->Send()) ? (DEBUG) ? $email->ErrorInfo : false : true;
    }



    public static function emailBottom(){

        return "
            <br/><br/>
            Hörmətlə,<br/>
            <a href='http://ismytransfer.com'>İsmyTransfer.com</a><br/>
            <img src='".self::getSrc()."/assets/images/black_logo.png' width='200' />
        ";
    }

    private static function getSrc(){
        return (defined('SITE_URL')) ? SITE_URL : BASE_URL;
    }
}