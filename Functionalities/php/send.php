<?php
//gp:3 
    //ID:25530066 25531634 25529853 25529580
    //nm:Fung Kin Long, Mak Hau Ying, Tin Kam Fai, Zihan Liu
    //dt:2026-12-1
    //tl:Functionalities
    /* load common */
require __DIR__ . '/reset-common.php';
    /* load mailer */
require __DIR__ . '/../includes/vendor/autoload.php';

    /* mailer class */
use PHPMailer\PHPMailer\PHPMailer;

    /* error helper */
function back_with_error(string $message): void
{
    /* save error */
    $_SESSION['reset_error'] = $message;
    /* redirect back */
    header('Location: forgetpassword.php');
    /* exit */
    exit;
}

    /* post only */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    /* redirect back */
    header('Location: forgetpassword.php');
    /* exit */
    exit;
}

    /* read input */
$username = trim((string) ($_POST['username'] ?? ''));
$email    = trim((string) ($_POST['email'] ?? ''));

    /* validate input */
if ($username === '' || $email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    /* back error */
    back_with_error('請填寫用戶名稱和有效的電郵地址。');
}

    /* load xml */
$xml = @simplexml_load_file(USERS_XML);
    /* empty xml fallback */
if ($xml === false) {
    $xml = new SimpleXMLElement('<users/>');
}

    /* find user */
$user = find_user($xml, $username, $email);
    /* user not found */
if ($user === null) {
    /* back error */
    back_with_error('用戶名稱與登記電郵不符。');
}

    /* make code */
$code    = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    /* ttl minutes */
$minutes = (int) (CODE_TTL / 60);

    /* save code hash */
$_SESSION['reset_code']      = password_hash($code, PASSWORD_DEFAULT);
    /* save username */
$_SESSION['reset_username']  = (string) $user->username;
    /* save email */
$_SESSION['reset_email']     = (string) $user->email;
    /* save expires */
$_SESSION['reset_expires']   = time() + CODE_TTL;
    /* reset verified flag */
$_SESSION['reset_verified']  = false;
    /* clear verified time */
unset($_SESSION['reset_verified_at']);

    /* load mail config */
$config   = require __DIR__ . '/gmail-mail-config.php';
    /* load template */
$template = @file_get_contents(__DIR__ . '/../includes/template/reset-code.html');


    /* fill template */
$html = strtr($template, [
    '{{username}}' => htmlspecialchars((string) $user->username, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
    '{{code}}'     => $code,
    '{{minutes}}'  => (string) $minutes,
    '{{sent_at}}'  => date('Y-m-d H:i:s T'),
]);

    /* new mail */
$mail = new PHPMailer(true);

    /* smtp on */
$mail->isSMTP();
    /* smtp host */
$mail->Host       = 'smtp.gmail.com';
    /* smtp auth */
$mail->SMTPAuth   = true;
    /* mail user */
$mail->Username   = $config['username'];
    /* mail password */
$mail->Password   = $config['app_password'];
    /* tls */
$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    /* smtp port */
$mail->Port       = 587;
    /* timeout */
$mail->Timeout    = 20;
    /* charset */
$mail->CharSet    = 'UTF-8';

    /* from */
$mail->setFrom($config['username'], $config['from_name']);
    /* to user */
$mail->addAddress((string) $user->email);
    /* reply to */
$mail->addReplyTo('forget_password@ehell.com', 'ehell');

    /* html mail */
$mail->isHTML(true);
    /* subject */
$mail->Subject = '原子健康系統：密碼重設驗證碼';
    /* html body */
$mail->Body    = $html;
    /* plain text body */
$mail->AltBody = "你的密碼重設驗證碼是 {$code}，{$minutes} 分鐘內有效。";

    /* send mail */
$mail->send();

    /* go verify */
header('Location: verify.php');
    /* exit */
exit;
