<?php
//gp:3 
    //ID:25530066 25531634 25529853 25529580
    //nm:Fung Kin Long, Mak Hau Ying, Tin Kam Fai, Zihan Liu
    //dt:2026-12-1
    //tl:Functionalities
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const USERS_XML        = __DIR__ . '/../data/users.xml'; 
const CODE_TTL         = 600; 
const PASSWORD_MIN_LEN = 8; 

function reset_clear_code(): void
{
    $keys = [
        'reset_code',
        'reset_username',
        'reset_email',
        'reset_expires',
        'reset_verified',
        'reset_verified_at',
    ];
    foreach ($keys as $key) {
        unset($_SESSION[$key]);
    }
}

function reset_code_expired(): bool
{
    if (!isset($_SESSION['reset_code'], $_SESSION['reset_expires'])) {
        return true;
    }

    return (int) $_SESSION['reset_expires'] <= time();
}



function find_user(SimpleXMLElement $xml, string $username, string $email): ?SimpleXMLElement
{
    foreach ($xml->user as $user) {
        if ((string) $user->username === $username
            && strcasecmp((string) $user->email, $email) === 0) {
            return $user;
        }
    }

    return null;
}


function update_password(string $username, string $email, string $newPassword): bool
{
    if (!is_file(USERS_XML) || !is_writable(USERS_XML)) {
        return false;
    }

    $handle = fopen(USERS_XML, 'c+');
    if ($handle === false) {
        return false;
    }

    try {
        if (!flock($handle, LOCK_EX)) {
            return false;
        }

        $raw = stream_get_contents($handle);
        if ($raw === false || trim($raw) === '') {
            return false;
        }

        $xml = simplexml_load_string($raw);
        if ($xml === false) {
            return false;
        }

        $user = find_user($xml, $username, $email);
        if ($user === null) {
            return false;
        }

        $user->password = password_hash($newPassword, PASSWORD_DEFAULT);

        $serialized = $xml->asXML();
        if ($serialized === false) {
            return false;
        }

        rewind($handle);
        ftruncate($handle, 0);
        $written = fwrite($handle, $serialized);
        fflush($handle);

        return $written === strlen($serialized);
    } finally {
        flock($handle, LOCK_UN);
        fclose($handle);
    }
}
