<?php
require __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/layout.php';
require_login();

$poster = home_image();
$size = @getimagesize(app_root() . '/' . $poster);
layout_start('Главная — Dream Team', 'home');
?>
    <main class="home-main">
      <header class="page-head home-heading">
        <h1>Супергерои в деле<br>За нами бездымное будущее</h1>
      </header>
      <div id="home-poster-view">
        <div class="home-poster-view">
          <img class="home-poster" src="<?= asset_href($poster) ?>"
               <?= $size ? $size[3] : '' ?> alt="Постер команды Dream Team">
          <button id="home-news-open" class="home-news-trigger" type="button" aria-label="Открыть новости"
                  aria-controls="home-news" aria-expanded="false" hidden>
            <img src="<?= asset_href('img/news_icon.png') ?>" alt="">
          </button>
        </div>
        <nav class="home-mobile-nav" aria-label="Разделы сайта">
          <a class="btn ghost" href="q-digest.php">Q digest</a>
          <a class="btn ghost" href="storytelling.php">Storytelling</a>
          <a class="btn ghost" href="team-building.php">Team building</a>
          <?php if (is_admin()): ?>
            <a class="btn ghost" href="edit.php">Редактирование</a>
          <?php endif; ?>
          <button type="button" class="btn js-feedback">Напиши мне</button>
        </nav>
      </div>
      <?php $news = home_news(); ?>
      <section id="home-news" class="home-news" aria-labelledby="home-news-title" hidden>
        <img class="home-news-banner" src="<?= asset_href('img/superhero_news.png') ?>"
             width="2172" height="724" alt="Новости в Qstore">
        <h2 id="home-news-title" tabindex="-1">Новостная лента</h2>
        <div class="home-news-feed">
          <p<?= $news !== '' ? ' data-news-text' : '' ?>><?= $news !== '' ? htmlspecialchars($news, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') : 'Пока новостей нет.' ?></p>
        </div>
        <div class="home-news-actions">
          <button data-news-back type="button" class="btn ghost">Вернуться к постеру</button>
        </div>
      </section>
    </main>
<?php layout_end('home-news.js'); ?>
