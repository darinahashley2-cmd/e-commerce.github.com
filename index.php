<?php
include 'includes/header.php';

// Récupérer les produits populaires
$stmt = $pdo->query("SELECT * FROM produits ORDER BY date_ajout DESC LIMIT 8");
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupérer les gammes
$stmt = $pdo->query("SELECT * FROM gammes");
$gammes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="hero">
    <div class="hero-content">
        <h2>Bienvenue chez Tecno Shop</h2>
        <p>Découvrez les meilleurs smartphones Tecno aux prix imbattables</p>
        <a href="catalogue.php" class="btn-primary">Voir le catalogue</a>
    </div>
</section>

<section class="gammes-section">
    <h2>Nos Gammes de Produits</h2>
    <div class="gammes-grid">
        <?php foreach ($gammes as $gamme): ?>
            <div class="gamme-card">
                <img src="assets/images/<?php echo $gamme['image']; ?>" alt="<?php echo $gamme['nom']; ?>">
                <h3><?php echo $gamme['nom']; ?></h3>
                <p><?php echo $gamme['description']; ?></p>
                <a href="gamme.php?gamme=<?php echo strtolower($gamme['nom']); ?>" class="btn-secondary">Découvrir</a>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="produits-section">
    <h2>Nouveautés</h2>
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