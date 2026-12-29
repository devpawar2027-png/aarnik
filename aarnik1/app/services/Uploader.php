<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Core\Env;

final class Uploader
{
    private const IMAGE_MIMES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];

    private const DOC_MIMES = [
        'application/pdf' => 'pdf',
        'application/msword' => 'doc',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
    ];

    public static function uploadImage(array $file, string $folder = 'general'): array
    {
        return self::handle($file, $folder, self::IMAGE_MIMES, Env::int('UPLOAD_MAX_IMAGE_MB', 5) * 1024 * 1024, false);
    }

    public static function uploadResume(array $file): array
    {
        return self::handle($file, 'resumes', self::DOC_MIMES, Env::int('UPLOAD_MAX_RESUME_MB', 5) * 1024 * 1024, true);
    }

    private static function handle(array $file, string $folder, array $allowedMimes, int $maxBytes, bool $private): array
    {
        if (empty($file['tmp_name']) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return ['ok' => false, 'empty' => true, 'message' => 'No file selected.'];
        }
        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'message' => 'File upload failed with error code ' . (int) $file['error'] . '.'];
        }
        if (!is_uploaded_file($file['tmp_name'])) {
            return ['ok' => false, 'message' => 'Invalid upload source.'];
        }
        $size = (int) ($file['size'] ?? 0);
        if ($size <= 0 || $size > $maxBytes) {
            return ['ok' => false, 'message' => 'File exceeds maximum allowed size (' . round($maxBytes / 1048576, 1) . ' MB).'];
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = $finfo ? (string) finfo_file($finfo, $file['tmp_name']) : '';
        if ($finfo) {
            finfo_close($finfo);
        }
        if (!isset($allowedMimes[$mime])) {
            return ['ok' => false, 'message' => 'Unsupported file format (' . $mime . ').'];
        }

        $rawBase = strtolower(basename((string) ($file['name'] ?? '')));
        $originalExt = strtolower(pathinfo($rawBase, PATHINFO_EXTENSION));
        $safeExt = $allowedMimes[$mime];
        if (!$private && preg_match('/\.(php|phtml|phar|php[0-9]|htaccess|js|mjs|html?|svg|exe|sh|bat|cmd|ps1|zip|rar)\./i', $rawBase)) {
            return ['ok' => false, 'message' => 'Unsafe filename detected. Only clean image files are allowed.'];
        }
        if (!in_array($originalExt, array_merge(array_values($allowedMimes), ['jpeg']), true)) {
            return ['ok' => false, 'message' => 'Only JPG, JPEG, PNG, WebP, and GIF image files are allowed.'];
        }

        // Additional check for images
        if (!$private && str_starts_with($mime, 'image/') && @getimagesize($file['tmp_name']) === false) {
            return ['ok' => false, 'message' => 'Uploaded file is not a valid image.'];
        }

        $folderParts = array_filter(explode('/', str_replace('\\', '/', $folder)), fn($p) => $p !== '' && $p !== '.' && $p !== '..');
        $cleanParts = array_values(array_filter(array_map(fn($p) => preg_replace('/[^a-z0-9_-]/i', '', $p), $folderParts)));
        $safeFolder = $cleanParts ? implode('/', $cleanParts) : 'general';
        $targetDir = ($private ? PRIVATE_UPLOAD_PATH : UPLOAD_PATH) . '/' . $safeFolder;
        if (!is_dir($targetDir) && !@mkdir($targetDir, 0750, true)) {
            return ['ok' => false, 'message' => 'Unable to create upload directory.'];
        }

        $storedName = date('Ymd_His') . '_' . bin2hex(random_bytes(8)) . '.' . $safeExt;
        $targetPath = $targetDir . '/' . $storedName;
        if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
            return ['ok' => false, 'message' => 'Failed to store uploaded file.'];
        }

        $relativePath = $private
            ? 'private/' . $safeFolder . '/' . $storedName
            : 'uploads/' . $safeFolder . '/' . $storedName;

        // Track in media_files if DB available
        if (Database::isAvailable()) {
            try {
                Database::insert('media_files', [
                    'original_name' => substr(basename((string) ($file['name'] ?? $storedName)), 0, 255),
                    'stored_name' => $storedName,
                    'file_path' => $relativePath,
                    'mime_type' => $mime,
                    'file_size' => $size,
                    'folder' => $safeFolder,
                    'is_private' => $private ? 1 : 0,
                    'uploaded_by' => Auth::id(),
                ]);
            } catch (\Throwable) {
            }
        }

        return [
            'ok' => true,
            'path' => $relativePath,
            'stored_name' => $storedName,
            'mime' => $mime,
            'size' => $size,
        ];
    }

    public static function resolvePrivatePath(string $relativePath): ?string
    {
        if (!str_starts_with($relativePath, 'private/')) {
            return null;
        }
        $sub = substr($relativePath, strlen('private/'));
        $full = realpath(PRIVATE_UPLOAD_PATH . '/' . $sub);
        $base = realpath(PRIVATE_UPLOAD_PATH);
        if (!$full || !$base || !str_starts_with($full, $base . DIRECTORY_SEPARATOR)) {
            return null;
        }
        return is_file($full) ? $full : null;
    }
}
