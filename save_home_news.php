<?php
require __DIR__ . '/includes/bootstrap.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['success' => false, 'error' => 'Неверный метод'], 405);
}
$token = $_SESSION['storytelling_csrf'] ?? '';
$submittedToken = $_POST['csrf'] ?? null;
if ($token === '' || !is_string($submittedToken) || !hash_equals($token, $submittedToken)) {
    json_response(['success' => false, 'error' => 'Обновите страницу и повторите попытку'], 403);
}
$news = $_POST['news'] ?? null;
if (!is_string($news) || !preg_match('//u', $news) || text_length($news) > 12000) {
    json_response(['success' => false, 'error' => 'Введите текст до 12 000 символов'], 400);
}

try {
    lock_project_storage();
    if (!write_project_file(data_dir() . '/home-news.txt', trim($news))) {
        throw new RuntimeException('Не удалось записать новостную ленту');
    }
    json_response(['success' => true]);
} catch (RuntimeException $error) {
    error_log($error->getMessage());
    json_response(['success' => false, 'error' => 'Не удалось сохранить новости'], 500);
}
