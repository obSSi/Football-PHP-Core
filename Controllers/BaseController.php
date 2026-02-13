<?php
namespace App\Controllers;

class BaseController
{
    protected function render(string $view, array $data = []): void
    {
        extract($data);
        require __DIR__ . '/../Views/layout/header.lame.php';
        require __DIR__ . '/../Views/' . $view;
        require __DIR__ . '/../Views/layout/footer.lame.php';
    }

    /** Déplace un fichier image uploadé et retourne le chemin relatif ou null */
    protected function handleImageUpload(string $fieldName): ?string
    {
        if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) {
            return null;
        }
        $file = $_FILES[$fieldName];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        if (!isset($allowed[$mime])) {
            return null; // type refusé
        }
        $ext = $allowed[$mime];
        $name = uniqid('img_', true) . '.' . $ext;
        $destDir = __DIR__ . '/../Public/uploads/';
        if (!is_dir($destDir)) { @mkdir($destDir, 0775, true); }
        $destPath = $destDir . $name;
        if (!move_uploaded_file($file['tmp_name'], $destPath)) {
            return null;
        }
        return 'Public/uploads/' . $name; // chemin relatif côté web
    }
}

?>