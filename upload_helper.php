<?php
function ww_upload_file(string $fieldName, string $targetDir, array $allowedExtensions = ['jpg','jpeg','png','webp','gif','mp4','webm']): ?string {
    if (!isset($_FILES[$fieldName]) || !is_array($_FILES[$fieldName])) {
        return null;
    }
    if (($_FILES[$fieldName]['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return null;
    }
    $original = $_FILES[$fieldName]['name'] ?? '';
    $tmp = $_FILES[$fieldName]['tmp_name'] ?? '';
    $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExtensions, true)) {
        return null;
    }
    $relativeDir = trim($targetDir, '/');
    $absoluteDir = __DIR__ . '/' . $relativeDir;
    if (!is_dir($absoluteDir)) {
        mkdir($absoluteDir, 0777, true);
    }
    $safe = preg_replace('/[^a-zA-Z0-9-_]+/', '-', pathinfo($original, PATHINFO_FILENAME));
    $name = time() . '-' . $safe . '.' . $ext;
    $relativePath = $relativeDir . '/' . $name;
    $absolutePath = __DIR__ . '/' . $relativePath;
    if (move_uploaded_file($tmp, $absolutePath)) {
        return $relativePath;
    }
    return null;
}
?>