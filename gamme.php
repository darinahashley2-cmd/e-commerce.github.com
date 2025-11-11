<?php
include 'includes/header.php';

$gamme_nom = $_GET['gamme'] ?? '';

// Récupérer les produits de la gamme
$stmt = $pdo->prepare("SELECT p.*, g.nom as gamme_nom FROM produits p JOIN gammes g ON p.gamme_id = g.id WHERE LOWER(g.nom) = ?");
$stmt->execute([$gamme_nom]);
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($produits)) {
    header('Location: catalogue.php');
    exit;
}
?>

<section class="gamme-header">
    <h1>Gamme <?php echo ucfirst($produits[0]['gamme_nom']); ?></h1>
    <p>Découvrez tous les modèles de la série <?php echo ucfirst($produits[0]['gamme_nom']); ?></p>
</section>

<section class="produits-gamme">
    <div class="produits-grid">
        <?php foreach ($produits as $produit): ?>
            <div class="produit-card">
                <img src="assets/images/<?php echo $produit['image']; ?>" alt="<?php echo $produit['nom']; ?>">
                <h3><?php echo $produit['nom']; ?></h3>
                <div class="prix">
                    <span class="prix-actuel"><?php echo number_format($produit['prix'], 0, ',', ' '); ?> FCFA</span>
                    <?php if ($produit['ancien_prix'] > $produit['prix']): ?>
                        <span class="ancien-prix"><?php echo number_format($produit['ancien_prix'], 0, ',', ' '); ?> FCFA</span>
                    <?php endif; ?>
                </div>
                <a href="produit.php?id=<?php echo $produit['id']; ?>" class="btn-primary">Voir détails</a>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>