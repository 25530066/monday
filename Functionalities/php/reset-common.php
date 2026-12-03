<?php
//gp:3 
    //ID:25530066 25531634 25529853 25529580
    //nm:Fung Kin Long, Mak Hau Ying, Tin Kam Fai, Zihan Liu
    //dt:2026-12-1
    //tl:Functionalities
    /* session start */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

    /* users path */
const USERS_XML        = __DIR__ . '/../data/users.xml'; 
    /* code ttl */
const CODE_TTL         = 600; 
    /* min password */
const PASSWORD_MIN_LEN = 8; 

    /* clear reset code */
function reset_clear_code(): void
{
    /* clear keys */
    $keys = [
        'reset_code',
        'reset_username',
        'reset_email',
        'reset_expires',
        'reset_verified',
        'reset_verified_at',
    ];
    /* clear session keys */
    foreach ($keys as $key) {
        unset($_SESSION[$key]);
    }
}

    /* check expired */
function reset_code_expired(): bool
{
    /* missing code */
    if (!isset($_SESSION['reset_code'], $_SESSION['reset_expires'])) {
        return true;
    }

    /* timeout check */
    return (int) $_SESSION['reset_expires'] <= time();
}



    /* find user function */
function find_user(SimpleXMLElement $xml, string $username, string $email): ?SimpleXMLElement
{
    /* loop users */
    foreach ($xml->user as $user) {
        /* match user and email */
        if ((string) $user->username === $username
            && strcasecmp((string) $user->email, $email) === 0) {
            return $user;
        }
    }

    return null;
}


    /* update password function */
function update_password(string $username, string $email, string $newPassword): bool
{
    /* file check */
    if (!is_file(USERS_XML) || !is_writable(USERS_XML)) {
        return false;
    }

    /* open file */
    $handle = fopen(USERS_XML, 'c+');
    if ($handle === false) {
        return false;
    }

    try {
        /* lock file */
        if (!flock($handle, LOCK_EX)) {
            return false;
        }

        /* read xml */
        $raw = stream_get_contents($handle);
        if ($raw === false || trim($raw) === '') {
            return false;
        }

        /* parse xml */
        $xml = simplexml_load_string($raw);
        if ($xml === false) {
            return false;
        }

        /* find user call */
        $user = find_user($xml, $username, $email);
        /* user missing */
        if ($user === null) {
            return false;
        }

        /* set new password */
        $user->password = password_hash($newPassword, PASSWORD_DEFAULT);

        /* to xml text */
        $serialized = $xml->asXML();
        if ($serialized === false) {
            return false;
        }

        /* rewrite file */
        rewind($handle);
        ftruncate($handle, 0);
        /* write file */
        $written = fwrite($handle, $serialized);
        fflush($handle);

        return $written === strlen($serialized);
    } finally {
        /* always unlock */
        flock($handle, LOCK_UN);
        fclose($handle);
    }
}
