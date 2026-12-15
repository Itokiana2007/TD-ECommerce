<div class="single-product">
    <div class="container">
        <div class="row">

            <!-- Photo du produit -->
            <div class="col-lg-6">
                <div class="left-images">
                    <img
                        src="/assets/images/<?= htmlspecialchars($produit['photo']) ?>"
                        alt="<?= htmlspecialchars($produit['nom']) ?>"
                    >
                </div>
            </div>

            <!-- Informations du produit -->
            <div class="col-lg-6">

                <div class="right-content">

                    <h4>
                        <?= htmlspecialchars($produit['nom']) ?>
                    </h4>

                    <span class="price">
                        $<?= number_format($produit['prix'], 2) ?>
                    </span>

                    <!-- Note -->
                    <ul class="stars">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <li>
                                <i class="fa fa-star"
                                   style="color: <?= $i <= $produit['note'] ? '#f5a623' : '#ccc' ?>">
                                </i>
                            </li>
                        <?php endfor; ?>
                    </ul>

                    <!-- Description -->
                    <span>
                        <?= nl2br(htmlspecialchars($produit['description'])) ?>
                    </span>

                    <div class="quote">
                        <i class="fa fa-quote-left"></i>
                        Découvrez notre produit et profitez de notre collection.
                    </div>

                    <!-- Quantité -->
                    <div class="quantity-content">

                        <div class="left-content">
                            <h6>Quantité</h6>
                        </div>

                        <div class="right-content">
                            <div class="quantity buttons_added">

                                <input
                                    type="button"
                                    value="-"
                                    class="minus"
                                    onclick="changerQuantite(-1)"
                                >

                                <input
                                    type="number"
                                    id="quantite"
                                    class="input-text qty text"
                                    value="1"
                                    min="1"
                                >

                                <input
                                    type="button"
                                    value="+"
                                    class="plus"
                                    onclick="changerQuantite(1)"
                                >

                            </div>
                        </div>

                    </div>

                    <!-- Total -->
                    <div class="total">

                        <h4>
                            Total :
                            <span id="total">
                                $<?= number_format($produit['prix'], 2) ?>
                            </span>
                        </h4>

                    </div>

                    <a href="/produits" class="main-border-button">
                        Retour aux produits
                    </a>

                </div>

            </div>

        </div>
    </div>
</div>

<script>
    const prixUnitaire = <?= (float) $produit['prix'] ?>;

    function changerQuantite(valeur) {

        const input = document.getElementById('quantite');

        let quantite = parseInt(input.value) || 1;

        quantite += valeur;

        if (quantite < 1) {
            quantite = 1;
        }

        input.value = quantite;

        calculerTotal();
    }

    function calculerTotal() {

        const quantite = parseInt(
            document.getElementById('quantite').value
        ) || 1;

        const total = prixUnitaire * Math.max(1, quantite);

        document.getElementById('total').textContent =
            '$' + total.toFixed(2);
    }

    document.getElementById('quantite').addEventListener('input', calculerTotal);
</script>