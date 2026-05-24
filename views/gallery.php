<?php
$smallDir = ROOT . '/images/small/';
$bigDir   = ROOT . '/images/big/';
?>

<h2 class="page-title">Галерея</h2>

<?php if (!empty($flash)): ?>
    <div class="flash <?= str_contains($flash, 'успешно') ? 'flash--ok' : 'flash--err' ?>">
        <?= htmlspecialchars($flash) ?>
    </div>
<?php endif; ?>

<section class="upload-box">
    <h3>Загрузить фото</h3>
    <form method="POST" enctype="multipart/form-data" onsubmit="return checkSize()">
        <label class="file-label">
            <input type="file" name="photo" id="photoInput" accept="image/*" required>
        </label>
        <button class="btn" type="submit">Загрузить</button>
    </form>
</section>

<script>
function checkSize() {
    const f = document.getElementById('photoInput').files[0];
    if (f && f.size > 10 * 1024 * 1024) {
        alert('Файл больше 10 МБ — загрузка отклонена.');
        return false;
    }
    return true;
}
</script>

<section class="photo-grid">
    <?php if (empty($photos)): ?>
        <p>Фотографий пока нет.</p>
    <?php else: ?>
        <?php foreach ($photos as $filename): ?>
            <?php
                $smallUrl = '/photo.php?path=' . urlencode($smallDir . $filename);
                $bigUrl   = '/photo.php?path=' . urlencode($bigDir   . $filename);
            ?>
            <a class="photo-grid__item" href="<?= $bigUrl ?>" target="_blank">
                <img src="<?= $smallUrl ?>" alt="<?= htmlspecialchars($filename) ?>">
            </a>
        <?php endforeach; ?>
    <?php endif; ?>
</section>
