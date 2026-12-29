<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT title, image FROM courses WHERE course_id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM courses WHERE course_id = :id');
        $del->execute(['id' => $id]);
        if (!empty($record['image'])) {
            $path = __DIR__ . '/uploads/' . basename($record['image']);
            if (is_file($path)) {
                unlink($path);
            }
        }
        header('Location: index.php');
        exit;
    } catch (PDOException $ex) {
        error_log($ex->getMessage());
        $error = 'This record could not be deleted. It may still have resources.';
    }
}

require __DIR__ . '/blade.php';
echo $blade->run('delete', [
    'record' => $record,
    'errors' => $error ? [$error] : [],
]);
