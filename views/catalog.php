<h2 class="page-title">Каталог товаров</h2>

<div class="product-grid">
    <?php foreach ($products as $item): ?>
        <div class="product-card">
            <img
                class="product-card__img"
                src="/img/<?= htmlspecialchars($item['image']) ?>"
                alt="<?= htmlspecialchars($item['name']) ?>"
            >
            <div class="product-card__body">
                <h3 class="product-card__name"><?= htmlspecialchars($item['name']) ?></h3>
                <p class="product-card__price"><?= $item['price'] ?> ₽</p>
                <button class="btn btn--sm">В корзину</button>
            </div>
        </div>
    <?php endforeach; ?>
</div>
