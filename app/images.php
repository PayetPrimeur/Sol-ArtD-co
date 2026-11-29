<?php
declare(strict_types=1);

const IMG_MAX_BYTES = 8 * 1024 * 1024;
const IMG_MAX_PIXELS = 40000000;
const IMG_BIG = 1600;
const IMG_THUMB = 640;

function uploads_dir(): string
{
    return WWW_DIR . '/uploads';
}

function image_name_ok(string $f): bool
{
    return (bool)preg_match('/^[a-f0-9]{24}\.(jpg|png)$/', $f);
}

function image_thumb_name(string $f): string
{
    return substr($f, 0, -4) . '-t' . substr($f, -4);
}

function image_url(string $f, bool $thumb = false): string
{
    return '/uploads/' . ($thumb ? image_thumb_name($f) : $f);
}

function upload_error_message(int $code): string
{
    return match ($code) {
        UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Photo trop lourde pour le serveur (maximum ' . ini_get('upload_max_filesize') . ').',
        UPLOAD_ERR_PARTIAL                        => 'Envoi interrompu, recommencez.',
        UPLOAD_ERR_NO_TMP_DIR, UPLOAD_ERR_CANT_WRITE, UPLOAD_ERR_EXTENSION => 'Le serveur n’a pas pu enregistrer la photo.',
        default                                   => 'Photo non reçue.',
    };
}

function image_process(string $tmp, int $err, string $origName, bool $keepAlpha = false): array
{
    $label = '« ' . mb_substr(preg_replace('/[^\p{L}\p{N} ._()-]/u', '', $origName) ?: 'photo', 0, 40) . ' » : ';
    if ($err !== UPLOAD_ERR_OK) return [null, $label . upload_error_message($err)];
    if (!is_uploaded_file($tmp)) return [null, $label . 'fichier invalide.'];
    if (!extension_loaded('gd')) return [null, 'Le traitement des photos n’est pas disponible sur ce serveur (extension GD manquante).'];
    $size = (int)@filesize($tmp);
    if ($size <= 0) return [null, $label . 'fichier vide.'];
    if ($size > IMG_MAX_BYTES) return [null, $label . 'photo trop lourde (maximum 8 Mo).'];

    $info = @getimagesize($tmp);
    $types = [IMAGETYPE_JPEG => 'jpeg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
    if ($info === false || !isset($types[$info[2]])) return [null, $label . 'format non accepté (JPG, PNG ou WebP uniquement).'];
    [$w, $h] = $info;
    if ($w < 1 || $h < 1 || $w * $h > IMG_MAX_PIXELS) return [null, $label . 'dimensions trop grandes.'];
    if ($w < 200 || $h < 200) return [null, $label . 'photo trop petite (200 × 200 pixels minimum).'];

    $loader = 'imagecreatefrom' . $types[$info[2]];
    if (!function_exists($loader)) return [null, $label . 'format non pris en charge par ce serveur.'];
    $src = @$loader($tmp);
    if (!$src) return [null, $label . 'image illisible ou abîmée.'];

    if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
        $ex = @exif_read_data($tmp);
        $o = (int)($ex['Orientation'] ?? 1);
        $rot = [3 => 180, 6 => -90, 8 => 90][$o] ?? 0;
        if ($rot !== 0 && ($r = imagerotate($src, $rot, 0))) { $src = $r; }
        [$w, $h] = [imagesx($src), imagesy($src)];
    }

    $base = bin2hex(random_bytes(12));
    $dir = uploads_dir();
    if (!is_dir($dir) || !is_writable($dir)) return [null, 'Le dossier des photos n’est pas accessible en écriture.'];

    $alpha = $keepAlpha && $info[2] !== IMAGETYPE_JPEG;
    $ext = $alpha ? '.png' : '.jpg';
    $ok = image_save_scaled($src, $w, $h, IMG_BIG, $dir . '/' . $base . $ext, $alpha)
       && image_save_scaled($src, $w, $h, IMG_THUMB, $dir . '/' . $base . '-t' . $ext, $alpha);
    unset($src);
    if (!$ok) {
        @unlink($dir . '/' . $base . $ext); @unlink($dir . '/' . $base . '-t' . $ext);
        return [null, $label . 'enregistrement impossible.'];
    }
    return [$base . $ext, null];
}

function image_save_scaled($src, int $w, int $h, int $max, string $dest, bool $alpha = false): bool
{
    $k = min(1, $max / max($w, $h));
    $nw = max(1, (int)round($w * $k));
    $nh = max(1, (int)round($h * $k));
    $dst = imagecreatetruecolor($nw, $nh);
    if ($alpha) {
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        imagefill($dst, 0, 0, imagecolorallocatealpha($dst, 0, 0, 0, 127));
    } else {
        imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
    }
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
    $ok = $alpha ? imagepng($dst, $dest, 7) : imagejpeg($dst, $dest, 84);
    unset($dst);
    if ($ok) @chmod($dest, 0644);
    return $ok;
}

function image_delete_files(string $f): void
{
    if (!image_name_ok($f)) return;
    @unlink(uploads_dir() . '/' . $f);
    @unlink(uploads_dir() . '/' . image_thumb_name($f));
}
