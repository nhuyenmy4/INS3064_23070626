<?php
namespace App\Core;

/**
 * Validates product images with several independent checks and stores them
 * under a random name.
 */
class ImageUploader
{
    private const MAX_SIZE = 2 * 1024 * 1024;
    private const EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif'];
    private const MIME_TO_EXT = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif'];

    private string $dir;

    public function __construct()
    {
        $this->dir = dirname(__DIR__, 2) . '/public/uploads/';
    }

    /** @return array{0: ?string, 1: ?string} [new file name, error message] */
    public function upload(?array $file): array
    {
        if ($file === null || ($file['error'] ?? null) === UPLOAD_ERR_NO_FILE) {
            return [null, null];
        }
        if (!is_int($file['error'] ?? null)) {
            return [null, 'Invalid upload.'];
        }
        if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
            return [null, 'Image size must not exceed 2 MB.'];
        }
        if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            return [null, 'File upload failed.'];
        }

        // 1. Size (measured on the server)
        if (filesize($file['tmp_name']) > self::MAX_SIZE) {
            return [null, 'Image size must not exceed 2 MB.'];
        }

        $invalid = [null, 'Only JPEG, PNG, and GIF images are allowed.'];

        // 2. Extension allowlist
        $extension = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, self::EXTENSIONS, true)) {
            return $invalid;
        }

        // 3. MIME type read from the content, never from $_FILES['type']
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = (string) finfo_file($finfo, $file['tmp_name']);
        if (!isset(self::MIME_TO_EXT[$mime])) {
            return $invalid;
        }

        // 4. It must really parse as an image of the same type
        $info = @getimagesize($file['tmp_name']);
        if ($info === false || $info['mime'] !== $mime) {
            return $invalid;
        }

        if (!is_dir($this->dir)) {
            mkdir($this->dir, 0755, true);
        }

        // 5. Random name; the extension comes from the detected type, not the user
        $newName = bin2hex(random_bytes(16)) . '.' . self::MIME_TO_EXT[$mime];
        if (!move_uploaded_file($file['tmp_name'], $this->dir . $newName)) {
            return [null, 'Could not save uploaded image.'];
        }

        return [$newName, null];
    }

    public function delete(?string $fileName): void
    {
        if (!$fileName) {
            return;
        }
        $path = $this->dir . basename($fileName);   // basename() blocks path traversal
        if (is_file($path)) {
            unlink($path);
        }
    }
}
