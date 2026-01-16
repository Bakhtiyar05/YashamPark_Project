<?php

if(!defined('check')){exit;}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class Mailer
{
    private static $instance = NULL;

    private function __construct() {}

    private function __clone() {}

    public static function getInstance() {
        if(is_null(self::$instance)){
            self::$instance=new Mailer();
        }

        return self::$instance;
    }


    //send mail
    public function sendMail($sendTo, $subject, $message='', $cc=false, $files=false){

        require '../vendor/autoload.php';

        $mail = new PHPMailer(true);

        try {
            //Server settings
            //$mail->SMTPDebug = SMTP::DEBUG_SERVER;                      // Enable verbose debug output
            $mail->isSMTP();                                            // Send using SMTP
            $mail->Host       = 'smtp.gmail.com';                    // Set the SMTP server to send through
            $mail->SMTPAuth   = true;                                   // Enable SMTP authentication
            $mail->Username   = 'jetcare.nurse@gmail.com';                     // SMTP username
            $mail->Password   = 'gngovbtvhuyunxjy';                               // SMTP password
            $mail->SMTPSecure = true ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;         // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
            $mail->Port       = 465;

            //Recipients
            $mail->setFrom($mail->Username, 'Jetcare.az');
            if (is_array($sendTo) && !empty((array)$sendTo)) {
                foreach($sendTo as $to){
                    $mail->AddAddress($to, '');
                }
            }elseif(!empty($sendTo)){
                $mail->AddAddress($sendTo, '');
            }


            if (is_array($cc) && !empty((array)$cc)) {
                foreach($cc as $c){
                    $mail->addCC($c, '');
                }
            }elseif(!empty($cc)){
                $mail->addCC($cc, '');
            }

            if(is_array($files) && !empty((array)$files)){
                foreach($files as $file){
                    $mail->addAttachment($file);
                }
            }



            // Content
            $mail->CharSet = 'UTF-8';
            $mail->isHTML(true);                                  // Set email format to HTML
            $mail->Subject = $subject;
            $mail->Body    = $message;

            return (!$mail->Send()) ? (DEBUG) ? $mail->ErrorInfo : false : true;

        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    }



    private static function getSrc(){
        return (defined('SITE_URL')) ? SITE_URL : BASE_URL;
    }
}
