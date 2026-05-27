<?php
if(!empty($_GET['file'])){
    $fileName = basename($_GET['file']);
    $filePath = "files/".$fileName;
    if(!empty($fileName) && file_exists($filePath)){
        header("Cache-Control: public");
        header("Content-type: application/pdf");
        header("Content-Disposition: attachment;filename=$fileName");
        readfile($filePath);
        exit();
    }
}

//Mails from Website on my Post
if(isset($_POST['sendLetter'])){
    $message = $_POST['message'];
    $subject = $_POST['messageSubject'];
    $userEmail = $_POST['userEmail'];
    $userMail = $_POST['userEmail'];
    $to = "olgaokunevska@gmail.com";
    $subject = "=?utf-8?B?".base64_encode("$subject")."?=";
    $headers = "From: $userEmail\r\nReply-to: $userEmail\r\nContent-type: text/plain; charset=utf-8\r\n";

    mail($userEmail, $subject, $message, $headers);
}