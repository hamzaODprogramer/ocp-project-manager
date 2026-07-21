<?php
//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
require_once '../../../mailer/phpmailer/phpmailer/src/SMTP.php';
require_once '../../../mailer/phpmailer/phpmailer/src/PHPMailer.php';
require_once '../../../mailer/phpmailer/phpmailer/src/Exception.php';
//Load Composer's autoloader
require '../../../mailer/autoload.php';
//Create an instance; passing `true` enables exceptions
    $message = "<!DOCTYPE html>
    <html>
    <head>
    <title></title>
    <meta http-equiv='Content-Type' content='text/html; charset=utf-8' />
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge' />
    <style type='text/css'>
    
    body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
    table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
    img { -ms-interpolation-mode: bicubic; }
    
    img { border: 0; height: auto; line-height: 100%; outline: none; text-decoration: none; }
    table { border-collapse: collapse !important; }
    body { height: 100% !important; margin: 0 !important; padding: 0 !important; width: 100% !important; }
    
    
    a[x-apple-data-detectors] {
        color: inherit !important;
        text-decoration: none !important;
        font-size: inherit !important;
        font-family: inherit !important;
        font-weight: inherit !important;
        line-height: inherit !important;
    }
    
    @media screen and (max-width: 480px) {
        .mobile-hide {
            display: none !important;
        }
        .mobile-center {
            text-align: center !important;
        }
    }
    div[style*='margin: 16px 0;'] { margin: 0 !important; }
    </style>
    <body style='margin: 0 !important; padding: 0 !important; background-color: #eeeeee;' bgcolor='#eeeeee'>
    <table border='0' cellpadding='0' cellspacing='0' width='100%'>
        <tr>
            <td align='left' style='background-color: #eeeeee;' bgcolor='#eeeeee'>
            
            <table align='center' border='0' cellpadding='0' cellspacing='0' width='100%'>
                <tr>
                    <td align='left' style='font-size:0; padding:auto -100px;' bgcolor='white' >
                   
                    <div style='padding: -100px;display:inline-block; max-width:50%; min-width:100px; vertical-align:top; width:100%;'>
                        <table align='left' border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width:300px;'>
                            <tr>
                                <td valign='top' style='text-align:left;font-family: Open Sans, Helvetica, Arial, sans-serif; font-size: 36px; font-weight: 800; line-height: 48px;' class='mobile-center'>
                                    <img height='20px' width='200px' style='margin-top:-80px;margin-bottom: -80px;margin-left: 10px;' src='https://o.remove.bg/downloads/5158523d-220f-451a-970e-d88173e8515b/logo-ocp-removebg-preview.png' alt='' onerror='this.src='https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS0DVC8va8tHCRMcYR242Ifjn9j_ictC3mlGA&usqp=CAU''>
                                </td>
                            </tr>
                        </table>
                    </div>
                    </div>
                  
                    </td>
                </tr>
                <tr>
                    <td align='center' style='padding: 35px 35px 20px 35px; background-color: #ffffff;border: solid 1px #96be27;' bgcolor='#ffffff'>
                    <table align='center' border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width:600px;'>
                        <tr>
                            <td align='center' style='font-family: Open Sans, Helvetica, Arial, sans-serif; font-size: 16px; font-weight: 400; line-height: 24px; padding-top: 25px;'>
                                <img style='margin-top:-50px;' width='50%'  src='' width='125' height='120' style='display: block; border: 0px;' /><br>
                                <h2 style='font-size: 30px; font-weight: 800; line-height: 36px; color: #333333; margin: 0;'>
                                    informations de votre compte
                                </h2>
                            </td>
                        </tr>
                        <tr>
                            <td align='left' style='padding-top: 20px;'>
                                <table cellspacing='0' cellpadding='0' border='0' width='100%'>
                                    <tr>
                                        <td width='75%' align='left' bgcolor='#eeeeee' style='font-family: Open Sans, Helvetica, Arial, sans-serif; font-size: 16px; font-weight: 800; line-height: 24px; padding: 10px;'>
                                            Employe
                                        </td>
                                        <td width='25%' align='left' bgcolor='#eeeeee' style='font-family: Open Sans, Helvetica, Arial, sans-serif; font-size: 16px; font-weight: 800; line-height: 24px; padding: 10px;'>
                                            ".$_GET['nom']."
                                        </td>
                                    </tr>
                                    <tr>
                                        <td width='75%' align='left' style='font-family: Open Sans, Helvetica, Arial, sans-serif; font-size: 16px; font-weight: 400; line-height: 24px; padding: 15px 10px 5px 10px;'>
                                            nom d'utilisateur
                                        </td>
                                        <td width='25%' align='left' style='font-family: Open Sans, Helvetica, Arial, sans-serif; font-size: 16px; font-weight: 400; line-height: 24px; padding: 15px 10px 5px 10px;'>
                                            ".$_GET['username']."
                                        </td>
                                    </tr>
                                    <tr>
                                        <td width='75%' align='left' style='font-family: Open Sans, Helvetica, Arial, sans-serif; font-size: 16px; font-weight: 400; line-height: 24px; padding: 15px 10px 5px 10px;'>
                                            mot de passe
                                        </td>
                                        <td width='25%' align='left' style='font-family: Open Sans, Helvetica, Arial, sans-serif; font-size: 16px; font-weight: 400; line-height: 24px; padding: 15px 10px 5px 10px;'>
                                            ".$_GET['password']."
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                    </td>
    </table>
    </body>
    </html>
    ";
    $mail = new PHPMailer();
    $mail->isSMTP();
    $mail->SMTPAuth = true;
    $SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->SMTPDebug = SMTP::DEBUG_SERVER;
    $mail->Host = 'smtp.gmail.com';
    $mail->Username = 'hamzaouadoud116@gmail.com';
    $mail->Password = 'asdmyshszwjzercc';
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587 ;
    $mail->setFrom('hamzaouadoud116@gmail.com', 'OCP - GESTION EMPLOYE');
    $mail->addAddress($_GET['email'], 'Recipient Name');
    $mail->Subject = 'password reset ';
    $mail->isHTML(true);
    $mail->Body = $message;
    if ($mail->send()) echo "success_email_send"
?>


