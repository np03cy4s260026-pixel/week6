<?php
// Shared by add.php and edit.php. Needs $pdo and $values.
$levels = $pdo->query('SELECT level_id, level_name FROM levels ORDER BY level_id')->fetchAll();
$imageFile = null;
$imagePath = null;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $key => $old) {
        $input = $_POST[$key] ?? '';
        $values[$key] = is_string($input) ? trim($input) : '';
    }

    if ($values['title'] === '' || mb_strlen($values['title']) > 100) {
        $errors[] = 'Title is required (100 characters at most).';
    }
    if ($values['description'] === '' || mb_strlen($values['description']) > 255) {
        $errors[] = 'Description is required (255 characters at most).';
    }
    if (mb_strlen($values['alt']) > 150) {
        $errors[] = 'Image description must be 150 characters at most.';
    }
    if (filter_var($values['length_weeks'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 104]]) === false) {
        $errors[] = 'Length must be a whole number from 1 to 104.';
    }
    if (!in_array($values['level_id'], array_map('strval', array_column($levels, 'level_id')), true)) {
        $errors[] = 'Choose a level.';
    }

    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['size'] > 2 * 1024 * 1024) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } elseif ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }
}
