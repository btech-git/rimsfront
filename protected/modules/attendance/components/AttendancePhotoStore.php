<?php

/**
 * Stores attendance and enrollment photos outside the web root and streams them back.
 */
class AttendancePhotoStore {

    private $_basePath;

    public function __construct($basePath) {
        $this->_basePath = rtrim($basePath, '/\\');
    }

    /**
     * Saves an uploaded JPEG/PNG photo.
     * @param CUploadedFile $file
     * @param string $folder sub folder, e.g. "log/2026-12" or "enroll"
     * @param integer $maxSize bytes
     * @return string|null relative file name, or null when the file is not a valid image.
     */
    public function saveUploadedPhoto($file, $folder, $maxSize) {
        if ($file === null || $file->hasError || $file->size <= 0 || $file->size > $maxSize) {
            return null;
        }

        $info = @getimagesize($file->tempName);
        if ($info === false || !in_array($info[2], array(IMAGETYPE_JPEG, IMAGETYPE_PNG), true)) {
            return null;
        }

        $extension = $info[2] === IMAGETYPE_PNG ? 'png' : 'jpg';
        $folder = trim(str_replace(array('..', '\\'), array('', '/'), $folder), '/');
        $directory = $this->_basePath . DIRECTORY_SEPARATOR . $folder;
        $this->ensureDirectory($directory);

        $name = $folder . '/' . date('YmdHis') . '_' . self::randomToken() . '.' . $extension;
        if (!$file->saveAs($this->_basePath . DIRECTORY_SEPARATOR . $name)) {
            return null;
        }

        return $name;
    }

    /**
     * @param string $name relative file name
     * @return string|null absolute path when the file exists inside the storage folder.
     */
    public function resolve($name) {
        if (empty($name) || strpos($name, '..') !== false) {
            return null;
        }

        $path = $this->_basePath . DIRECTORY_SEPARATOR . $name;

        return is_file($path) ? $path : null;
    }

    public function delete($name) {
        $path = $this->resolve($name);
        if ($path !== null) {
            @unlink($path);
        }
    }

    /**
     * Sends the photo to the browser and ends the request.
     */
    public function stream($name) {
        $path = $this->resolve($name);
        if ($path === null) {
            throw new CHttpException(404, 'Foto tidak ditemukan.');
        }

        $mime = substr($path, -4) === '.png' ? 'image/png' : 'image/jpeg';
        header('Content-Type: ' . $mime);
        header('Content-Length: ' . filesize($path));
        header('Cache-Control: private, max-age=86400');
        header('X-Content-Type-Options: nosniff');
        readfile($path);
        Yii::app()->end();
    }

    private function ensureDirectory($directory) {
        if (!is_dir($directory)) {
            mkdir($directory, 0775, true);
        }

        // Block direct web access in case the storage folder is under a served path.
        $htaccess = $this->_basePath . DIRECTORY_SEPARATOR . '.htaccess';
        if (!is_file($htaccess)) {
            @file_put_contents($htaccess, "Deny from all\n");
        }
    }

    private static function randomToken() {
        if (function_exists('openssl_random_pseudo_bytes')) {
            return bin2hex(openssl_random_pseudo_bytes(8));
        }

        return md5(uniqid(mt_rand(), true));
    }

}
