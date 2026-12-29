<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$values = ['title' => '', 'description' => '', 'level_id' => '', 'length_weeks' => '', 'alt' => ''];
require __DIR__ . '/course-form.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$errors) {
    try {
        $stmt = $pdo->prepare(
            'INSERT INTO courses (title, description, level_id, length_weeks, image, alt)
             VALUES (:title, :description, :level_id, :length_weeks, :image, :alt)'
        );
        // the image column is NOT NULL, so use an empty string for no file
        $stmt->execute($values + ['image' => $imageFile ?? '']);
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
    'heading' => 'Add course',
    'button' => 'Add',
    'values' => $values,
    'levels' => $levels,
    'errors' => $errors,
]);
