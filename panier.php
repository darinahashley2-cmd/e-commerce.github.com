<?php
include 'includes/header.php';

// Supprimer un produit du panier
if (isset($_GET['supprimer'])) {
    $index = $_GET['supprimer'];
    unset($_SESSION['panier'][$index]);
    $_SESSION['panier'] = array_values($_SESSION['panier']);
    header('Location: panier.php');
    exit;
}

// Mettre à jour les quantités
if ($_POST['update_panier']) {
    foreach ($_POST['quantite'] as $index => $quantite) {
        if ($quantite > 0) {
            $_SESSION['panier'][$index]['quantite'] = $quantite;
        } else {
            unset($_SESSION['panier'][$index]);
        }
    }
    $_SESSION['panier'] = array_values($_SESSION['panier']);
    header('Location: panier.php');
    exit;
}

$total_panier = 0;
?>

<section class="panier-section">
    <h1>Votre Panier</h1>

    <?php if (empty($_SESSION['panier'])): ?>
        <div class="panier-vide">
            <p>Votre panier est vide</p>
            <a href="catalogue.php" class="btn-primary">Continuer vos achats</a>
        </div>
    <?php else: ?>

        <form method="POST">
            <div class="panier-items">
                <?php foreach ($_SESSION['panier'] as $index => $item):
                    $sous_total = $item['prix'] * $item['quantite'];
                    $total_panier += $sous_total;
                    ?>
                    <div class="panier-item">
                        <img src="assets/images/<?php echo $item['image']; ?>" alt="<?php echo $item['nom']; ?>">
                        <div class="item-info">
                            <h3><?php echo $item['nom']; ?></h3>
                            <p class="prix-unitaire"><?php echo number_format($item['prix'], 0, ',', ' '); ?> FCFA</p>
                        </div>
                        <div class="item-quantite">
                            <input type="number" name="quantite[<?php echo $index; ?>]" value="<?php echo $item['quantite']; ?>"
                                min="1">
                        </div>
                        <div class="item-sous-total">
                            <span><?php echo number_format($sous_total, 0, ',', ' '); ?> FCFA</span>
                        </div>
                        <div class="item-actions">
                            <a href="panier.php?supprimer=<?php echo $index; ?>" class="btn-supprimer">Supprimer</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="panier-actions">
                <button type="submit" name="update_panier" class="btn-secondary">Actualiser le panier</button>
                <a href="catalogue.php" class="btn-secondary">Continuer les achats</a>
            </div>
        </form>

        <div class="panier-total">
            <h2>Total: <?php echo number_format($total_panier, 0, ',', ' '); ?> FCFA</h2>
            <a href="commande.php" class="btn-primary">Passer la commande</a>
        </div>

    <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>