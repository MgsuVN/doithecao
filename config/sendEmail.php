<?php

if (!defined('IN_SITE')) {
    die('The Request Not Found');
}
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

function sendCSM($mail_nhan, $ten_nhan, $chu_de, $noi_dung, $bcc){
    $mail = new PHPMailer();
    $mail->SMTPDebug = 0;
    $mail ->Debugoutput = "html";
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'noreply.gachthecao@gmail.com'; // GMAIL STMP
    $mail->Password = 'nblszhhjhyevmbew'; // PASS STMP
    $mail->SMTPSecure = 'tls';
    $mail->Port =  587;
    $mail->setFrom('noreply.gachthecao@gmail.com', $bcc);
    $mail->addAddress($mail_nhan, $ten_nhan);
    $mail->addReplyTo('noreply.gachthecao@gmail.com', $bcc);
    $mail->isHTML(true);
    $mail->Subject = $chu_de;
    $mail->Body    = $noi_dung;
    $mail->CharSet = 'UTF-8';
    $send = $mail->send();
    return $send;
}
function sendCSM_mail_smtp($mail_nhan, $ten_nhan, $chu_de, $noi_dung, $bcc){
     global $IULA;
    $mail = new PHPMailer();
    $mail->SMTPDebug = 0;
    $mail ->Debugoutput = "html";
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = $IULA->site('smtp_email'); // GMAIL STMP
    $mail->Password = $IULA->site('smtp_password'); // PASS STMP
    $mail->SMTPSecure = 'tls';
    $mail->Port =  587;
    $mail->setFrom($IULA->site('smtp_email'), $bcc);
    $mail->addAddress($mail_nhan, $ten_nhan);
    $mail->addReplyTo($IULA->site('smtp_email'), $bcc);
    $mail->isHTML(true);
    $mail->Subject = $chu_de;
    $mail->Body    = $noi_dung;
    $mail->CharSet = 'UTF-8';
    $send = $mail->send();
    return $send;
}  