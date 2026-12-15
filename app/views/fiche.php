<div class="page-heading" id="top">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="inner-content">
                    <h2><?= htmlspecialchars($produit['nom']) ?></h2>
                    <span>Découvrez les détails de ce produit.</span>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="section" id="product">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="left-images">
                    <img src="/assets/images/<?= htmlspecialchars($produit['photo']) ?>"
                         alt="<?= htmlspecialchars($produit['nom']) ?>">
                </div>
            </div>

            <div class="col-lg-6">
                <div class="right-content">
                    <h4><?= htmlspecialchars($produit['nom']) ?></h4>

                    <span class="price">
                        $<?= number_format($produit['prix'], 2) ?>
                    </span>

                    <ul class="stars">
                        <?php for ($i = 0; $i < (int)$produit['note']; $i++): ?>
                            <li><i class="fa fa-star"></i></li>
                        <?php endfor; ?>
                    </ul>

                    <span>
                        <?= htmlspecialchars($produit['description'] ?? '') ?>
                    </span>

                    <div class="quantity-content">
                        <div class="left-content">
                            <h6>Quantité</h6>
                        </div>

                        <div class="right-content">
                            <div class="quantity buttons_added">
                                <input type="button" value="-" class="minus">
                                <input type="number" step="1" min="1" max=""
                                       name="quantity" value="1" class="input-text qty text">
                                <input type="button" value="+" class="plus">
                            </div>
                        </div>
                    </div>

                    <div class="total">
                        <h4>Total : $<span id="total"><?= number_format($produit['prix'], 2) ?></span></h4>
                        <div class="main-border-button">
                            <a href="#">Ajouter au panier</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const prix = <?= json_encode((float)$produit['prix']) ?>;
    const quantite = document.querySelector('input[name="quantity"]');
    const total = document.getElementById('total');

    function calculerTotal() {
        let q = parseInt(quantite.value) || 1;
        if (q < 1) q = 1;
        total.textContent = (prix * q).toFixed(2);
    }

    quantite.addEventListener('input', calculerTotal);

    document.querySelector('.plus').addEventListener('click', function () {
        quantite.value = (parseInt(quantite.value) || 1) + 1;
        calculerTotal();
    });

    document.querySelector('.minus').addEventListener('click', function () {
        if (parseInt(quantite.value) > 1) {
            quantite.value = parseInt(quantite.value) - 1;
            calculerTotal();
        }
    });
});
</script>