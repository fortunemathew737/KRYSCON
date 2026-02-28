<?php
namespace App;

class Validation
{
    public static function sanitizeString($s): string
    {
        return trim(filter_var((string)$s, FILTER_SANITIZE_STRING));
    }

    public static function validateEmail($email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function validateRequired(array $data, array $fields): array
    {
        $errors = [];
        foreach ($fields as $f) {
            if (empty($data[$f])) {
                $errors[$f] = 'Required';
            }
        }
        return $errors;
    }

    public static function sanitizeFilename(string $name): string
    {
        $name = preg_replace('/[^A-Za-z0-9_.-]/', '-', $name);
        return substr($name, 0, 200);
    }

    public static function isPdfUpload(array $file): bool
    {
        if (empty($file) || $file['error'] !== UPLOAD_ERR_OK) return false;
        if ($file['size'] > 2 * 1024 * 1024) return false; // 2MB
        // check MIME
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        $allowed = ['application/pdf', 'application/x-pdf'];
        if (!in_array($mime, $allowed, true)) return false;
        // verify magic bytes for PDF
        $h = fopen($file['tmp_name'], 'rb');
        if (!$h) return false;
        $magic = fread($h, 4);
        fclose($h);
        if ($magic !== "%PDF") return false;
        return true;
    }
}
