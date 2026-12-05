<?php
require __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/layout.php';
require_once __DIR__ . '/includes/staff.php';
require_once __DIR__ . '/includes/storytelling.php';
if (is_admin() && empty($_SESSION['storytelling_csrf'])) {
    $_SESSION['storytelling_csrf'] = bin2hex(random_bytes(32));
}
$storyToken = $_SESSION['storytelling_csrf'] ?? '';
require_login();
if (!is_admin()) {
    redirect_to('index.php');
}

$directory = staff_load();
$people = [];
foreach ($directory['people'] as $person) {
    $people[] = staff_public_person($person);
}
$flags = JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE;
$staffJson = json_encode($people, $flags);
$employeesJson = json_encode(employees_read(), $flags);
if ($staffJson === false) {
    $staffJson = '[]';
}
if ($employeesJson === false) {
    $employeesJson = '[]';
}
$dateText = htmlspecialchars(header_date_read(), ENT_QUOTES, 'UTF-8');
$story = storytelling_load($directory);
$storyPeople = storytelling_people($directory, $story);
layout_start('Редактирование — Q digest', 'edit');
?>
    <header class="hero">
      <div class="hero-copy">
        <p class="eyebrow">Admin</p>
        <h1>Редактирование</h1>
        <p class="hero-lead">Список сотрудников, Storytelling, карточки Q digest и настройки.</p>
      </div>
    </header>

    <section id="home-image-panel" class="admin-panel">
      <h2>Изображение главной страницы</h2>
      <img class="staff-preview" id="home-image-preview" src="<?= asset_href(home_image()) ?>" alt="Текущее изображение главной страницы">
      <form id="home-image-form" method="post" action="save_home_image.php" enctype="multipart/form-data">
        <input type="hidden" name="csrf" value="<?= storytelling_escape($storyToken) ?>">
        <label for="home-image-upload">JPEG, PNG, GIF, WebP или AVIF до 8 МБ</label>
        <input id="home-image-upload" name="image" type="file" accept="image/jpeg,image/png,image/gif,image/webp,image/avif" required>
        <button type="submit" class="btn">Сохранить изображение главной</button>
        <p role="status"></p>
      </form>
    </section>

    <section id="home-news-editor" class="admin-panel">
      <h2>Новостная лента</h2>
      <form id="home-news-form" class="story-admin-form" method="post" action="save_home_news.php">
        <input type="hidden" name="csrf" value="<?= storytelling_escape($storyToken) ?>">
        <label for="home-news-text">Текст новостей</label>
        <textarea id="home-news-text" name="news" rows="8" maxlength="12000"><?= htmlspecialchars(home_news(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></textarea>
        <button type="submit" class="btn">Сохранить новости</button>
        <p class="story-form-status" role="status"></p>
      </form>
    </section>

    <section id="staff-panel" class="admin-panel">
      <h2>Список сотрудников</h2>
      <p class="panel-note">Фамилия, имя, должность и фото. Отсюда можно добавить сотрудников в Q digest и Storytelling.</p>
      <form id="staff-form">
        <input type="hidden" name="csrf" value="<?= storytelling_escape($storyToken) ?>">
        <input type="hidden" id="staff-edit-id" value="">
        <input type="text" id="staff-last" placeholder="Фамилия" required maxlength="80">
        <input type="text" id="staff-first" placeholder="Имя" required maxlength="80">
        <input type="text" id="staff-position" placeholder="Должность" required maxlength="80">
        <div class="image-upload-container">
          <input type="file" id="staff-image-upload" accept="image/jpeg,image/png,image/gif,image/webp" hidden>
          <input type="text" id="staff-image" placeholder="Путь к фото" readonly required>
          <button type="button" id="staff-choose-image" class="btn ghost">Выбрать фото</button>
        </div>
        <div class="button-row">
          <button type="submit" class="btn" id="staff-submit">Добавить в список</button>
          <button type="button" class="btn ghost" id="staff-cancel" hidden>Отмена</button>
        </div>
      </form>
      <div id="staff-list"></div>
    </section>

    <?php require __DIR__ . '/includes/storytelling-editor.php'; ?>

    <section id="admin-panel" class="admin-panel">
      <h2>Q digest</h2>
      <p class="panel-note">Выберите сотрудника из списка и опишите достижения.</p>

      <form id="employee-form">
        <select id="staff-id" required>
          <option value="">Выберите сотрудника</option>
        </select>
        <img id="staff-preview" class="staff-preview" alt="" hidden>
        <textarea id="achievements" placeholder="Достижения" required></textarea>
        <button type="submit" class="btn">Добавить в Q digest</button>
      </form>

      <div id="edit-form-container" hidden>
        <h3>Изменить карточку</h3>
        <form id="edit-employee-form">
          <input type="hidden" id="edit-index">
          <select id="edit-staff-id" required>
            <option value="">Выберите сотрудника</option>
          </select>
          <img id="edit-staff-preview" class="staff-preview" alt="" hidden>
          <textarea id="edit-achievements" placeholder="Достижения" required></textarea>
          <div class="button-row">
            <button type="submit" class="btn">Сохранить изменения</button>
            <button type="button" id="cancel-edit" class="btn ghost">Отмена</button>
          </div>
        </form>
      </div>

      <div id="employee-list"></div>

      <div class="admin-grid">
        <section class="admin-card">
          <h3>Дата в заголовке</h3>
          <p class="panel-note">Сейчас: <strong id="header-date"><?= $dateText ?></strong></p>
          <input type="text" id="header-date-input" placeholder="Например: июль 2026" maxlength="80">
          <button type="button" id="update-date-btn" class="btn">Обновить дату</button>
        </section>

        <section class="admin-card">
          <h3>Почта для «Напиши мне»</h3>
          <form id="email-settings-form">
            <label for="sender-email">Адрес отправителя и получателя</label>
            <input type="email" id="sender-email" required>
            <label for="smtp-app-password">Пароль внешнего приложения Mail.ru</label>
            <input type="password" id="smtp-app-password" autocomplete="new-password" maxlength="256"
                   aria-describedby="smtp-password-status">
            <p id="smtp-password-status" class="locked-mail" aria-live="polite"></p>
            <input type="text" id="email-subject" placeholder="Тема письма" required maxlength="150">
            <button type="submit" class="btn">Сохранить настройки</button>
          </form>
        </section>

        <section class="admin-card">
          <h3>Пароль аккаунта expert</h3>
          <form id="expert-password-form">
            <input type="password" id="expert-password" placeholder="Новый пароль" autocomplete="new-password" required minlength="4" maxlength="72">
            <button type="submit" class="btn">Сохранить пароль</button>
          </form>
        </section>
      </div>
    </section>
    <script type="application/json" id="staff-bootstrap"><?= $staffJson ?></script>
    <script type="application/json" id="employees-bootstrap"><?= $employeesJson ?></script>
<script src="<?= asset_href('story-editor.js') ?>" defer></script>
<script src="<?= asset_href('home-news.js') ?>" defer></script>
<?php layout_end('script.js'); ?>
