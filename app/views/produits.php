<div class="container">
    <div class="row">

        <?php if (!empty($produits)): ?>

            <?php foreach ($produits as $produit): ?>

                <div class="col-lg-4">
                    <div class="item">

                        <div class="thumb">

                            <div class="hover-content">
                                <ul>
                                    <li>
                                        <a href="/produit/<?= $produit['id'] ?>">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                    </li>

                                    <li>
                                        <a href="/produit/<?= $produit['id'] ?>">
                                            <i class="fa fa-star"></i>
                                        </a>
                                    </li>

                                    <li>
                                        <a href="/produit/<?= $produit['id'] ?>">
                                            <i class="fa fa-shopping-cart"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>

                            <img
                                src="/assets/images/<?= htmlspecialchars($produit['photo']) ?>"
                                alt="<?= htmlspecialchars($produit['nom']) ?>"
                            >

                        </div>

                        <div class="down-content">

                            <h4>
                                <?= htmlspecialchars($produit['nom']) ?>
                            </h4>

                            <span>
                                $<?= number_format($produit['prix'], 2) ?>
                            </span>

                            <ul class="stars">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <li>
                                        <i class="fa fa-star"
                                           style="color: <?= $i <= $produit['note'] ? '#f5a623' : '#ccc' ?>">
                                        </i>
                                    </li>
                                <?php endfor; ?>
                            </ul>

                        </div>

                    </div>
                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="col-12 text-center">
                <h4>Aucun produit disponible dans cette catégorie.</h4>
            </div>

        <?php endif; ?>

    </div>
</div>