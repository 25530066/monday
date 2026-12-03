<?php
//gp:3 
    //ID:25530066 25531634 25529853 25529580
    //nm:Fung Kin Long, Mak Hau Ying, Tin Kam Fai, Zihan Liu
    //dt:2026-12-1
    //tl:Functionalities
require __DIR__ . '/reset-common.php';
require __DIR__ . '/../includes/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;

function back_with_error(string $message): void
{
    $_SESSION['reset_error'] = $message;
    header('Location: forgetpassword.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: forgetpassword.php');
    exit;
}

$username = trim((string) ($_POST['username'] ?? ''));
$email    = trim((string) ($_POST['email'] ?? ''));

if ($username === '' || $email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    back_with_error('請填寫用戶名稱和有效的電郵地址。');
}

$xml = @simplexml_load_file(USERS_XML);
if ($xml === false) {
    $xml = new SimpleXMLElement('<users/>');
}

$user = find_user($xml, $username, $email);
if ($user === null) {
    back_with_error('用戶名稱與登記電郵不符。');
}

$code    = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
$minutes = (int) (CODE_TTL / 60);

$_SESSION['reset_code']      = password_hash($code, PASSWORD_DEFAULT);
$_SESSION['reset_username']  = (string) $user->username;
$_SESSION['reset_email']     = (string) $user->email;
$_SESSION['reset_expires']   = time() + CODE_TTL;
$_SESSION['reset_verified']  = false;
unset($_SESSION['reset_verified_at']);

$config   = require __DIR__ . '/gmail-mail-config.php';
$template = @file_get_contents(__DIR__ . '/../includes/template/reset-code.html');


$html = strtr($template, [
    '{{username}}' => htmlspecialchars((string) $user->username, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
    '{{code}}'     => $code,
    '{{minutes}}'  => (string) $minutes,
    '{{sent_at}}'  => date('Y-m-d H:i:s T'),
]);

$mail = new PHPMailer(true);

$mail->isSMTP();
$mail->Host       = 'smtp.gmail.com';
$mail->SMTPAuth   = true;
$mail->Username   = $config['username'];
$mail->Password   = $config['app_password'];
$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
$mail->Port       = 587;
$mail->Timeout    = 20;
$mail->CharSet    = 'UTF-8';

$mail->setFrom($config['username'], $config['from_name']);
$mail->addAddress((string) $user->email);
$mail->addReplyTo('forget_password@ehell.com', 'ehell');

$mail->isHTML(true);
$mail->Subject = '原子健康系統：密碼重設驗證碼';
$mail->Body    = $html;
$mail->AltBody = "你的密碼重設驗證碼是 {$code}，{$minutes} 分鐘內有效。";

$mail->send();

header('Location: verify.php');
exit;
