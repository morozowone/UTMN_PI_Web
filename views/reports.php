<h2 class="page-title">Отчёты</h2>

<?php if (!empty($notice)): ?>
    <p class="notice"><?= htmlspecialchars($notice) ?></p>
<?php endif; ?>

<ul class="doc-list">
    <?php foreach ($docs as $doc): ?>
        <li class="doc-list__item">
            <a href="/doc/<?= htmlspecialchars($doc) ?>"><?= htmlspecialchars($doc) ?></a>
        </li>
    <?php endforeach; ?>
</ul>

<hr>

<section class="upload-box">
    <h3>Загрузить документ</h3>
    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="document">
        <button class="btn" type="submit">Загрузить</button>
    </form>
</section>
