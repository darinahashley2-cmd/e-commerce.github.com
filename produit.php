<?php
include 'includes/header.php';

$produit_id = $_GET['id'] ?? 0;

// Récupérer le produit
$stmt = $pdo->prepare("SELECT p.*, g.nom as gamme_nom FROM produits p JOIN gammes g ON p.gamme_id = g.id WHERE p.id = ?");
$stmt->execute([$produit_id]);
$produit = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produit) {
    header('Location: catalogue.php');
    exit;
}

// Traitement ajout au panier
if ($_POST['ajouter_panier']) {
    $quantite = $_POST['quantite'] ?? 1;

    // Vérifier si produit déjà dans panier
    $index = array_search($produit_id, array_column($_SESSION['panier'], 'produit_id'));

    if ($index !== false) {
        $_SESSION['panier'][$index]['quantite'] += $quantite;
    } else {
        $_SESSION['panier'][] = [
            'produit_id' => $produit_id,
            'quantite' => $quantite,
            'prix' => $produit['prix'],
            'nom' => $produit['nom'],
            'image' => $produit['image']
        ];
    }

    header('Location: panier.php');
    exit;
}
?>

<section class="produit-detail">
    <div class="produit-container">
        <div class="produit-image">
            <img src="assets/images/<?php echo $produit['image']; ?>" alt="<?php echo $produit['nom']; ?>">
        </div>
        <div class="produit-info">
            <span class="gamme-badge"><?php echo $produit['gamme_nom']; ?></span>
            <h1><?php echo $produit['nom']; ?></h1>

            <div class="prix-section">
                <span class="prix-actuel"><?php echo number_format($produit['prix'], 0, ',', ' '); ?> FCFA</span>
                <?php if ($produit['ancien_prix'] > $produit['prix']): ?>
                    <span class="ancien-prix"><?php echo number_format($produit['ancien_prix'], 0, ',', ' '); ?> FCFA</span>
                    <span
                        class="reduction">-<?php echo number_format((($produit['ancien_prix'] - $produit['prix']) / $produit['ancien_prix']) * 100, 0); ?>%</span>
                <?php endif; ?>
            </div>

            <div class="stock">
                <?php if ($produit['stock'] > 0): ?>
                    <span class="en-stock">✓ En stock (<?php echo $produit['stock']; ?> disponibles)</span>
                <?php else: ?>
                    <span class="rupture">✗ Rupture de stock</span>
                <?php endif; ?>
            </div>

            <div class="description">
                <h3>Description</h3>
                <p><?php echo $produit['description']; ?></p>
            </div>

            <div class="caracteristiques">
                <h3>Caractéristiques</h3>
                <ul>
                    <?php
                    $caracs = explode('|', $produit['caracteristiques']);
                    foreach ($caracs as $carac):
                        ?>
                        <li><?php echo trim($carac); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <?php if ($produit['stock'] > 0): ?>
                <form method="POST" class="ajout-panier">
                    <div class="quantite">
                        <label>Quantité:</label>
                        <input type="number" name="quantite" value="1" min="1" max="<?php echo $produit['stock']; ?>">
                    </div>
                    <button type="submit" name="ajouter_panier" class="btn-primary">Ajouter au panier</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>