<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT title, description, level_id, length_weeks, image, alt
     FROM courses WHERE course_id = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$values = array_map('strval', $record);
$oldImage = $values['image'];
unset($values['image']);
require __DIR__ . '/course-form.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$errors) {
    try {
        $stmt = $pdo->prepare(
            'UPDATE courses SET title = :title, description = :description, level_id = :level_id,
             length_weeks = :length_weeks, alt = :alt, image = COALESCE(:image, image)
             WHERE course_id = :id'
        );
        $stmt->execute($values + ['image' => $imageFile, 'id' => $id]);
        if ($imageFile !== null && $oldImage !== '') {
            $oldPath = __DIR__ . '/uploads/' . basename($oldImage);
            if (is_file($oldPath)) {
                unlink($oldPath);
            }
        }
        header('Location: index.php');
        exit;
    } catch (PDOException $ex) {
        if ($imagePath !== null && is_file($imagePath)) {
            unlink($imagePath);
        }
        error_log($ex->getMessage());
        $errors[] = 'The record could not be saved. Please try again.';
    }
}

require __DIR__ . '/blade.php';
echo $blade->run('course-form', [
    'heading' => 'Edit course',
    'button' => 'Save changes',
    'values' => $values,
    'levels' => $levels,
    'errors' => $errors,
]);
