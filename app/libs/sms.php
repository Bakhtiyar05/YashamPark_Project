<?php

if(!defined('check')){exit;}

class SmsSender
{
    private static $instance = NULL;

    private function __construct()
    {
    }

    private function __clone()
    {
    }

    public static function getInstance()
    {
        if (is_null(self::$instance)) {
            self::$instance = new SmsSender();
        }

        return self::$instance;
    }

    public static function SendSms($phone_number, $message){
        $controlid=uniqid();
        $curl = curl_init();

        $check_phone_number=str_replace([' ', '+'], ['', ''], $phone_number);

        curl_setopt_array($curl, array(
            CURLOPT_URL => SMS_URL,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS =>'<?xml version="1.0" encoding="UTF-8"?>
                <request>
                <head>
                    <operation>submit</operation>
                    <login>'.SMS_LOGIN.'</login>
                    <password>'.SMS_PASSWORD.'</password>
                    <title>'.SMS_TITLE.'</title>
                    <scheduled>now</scheduled>
                    <isbulk>false</isbulk>
                    <controlid>'.$controlid.'</controlid>
                </head>
                <body>
                    <msisdn>'.$check_phone_number.'</msisdn>
                    <message>'.$message.'</message>
                </body>
                </request>',
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/xml'
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);

        return $response;
    }
}
