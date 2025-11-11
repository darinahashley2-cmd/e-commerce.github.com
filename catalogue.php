<?php
include 'includes/header.php';

// Récupérer tous les produits
$stmt = $pdo->query("SELECT p.*, g.nom as gamme_nom FROM produits p JOIN gammes g ON p.gamme_id = g.id ORDER BY p.date_ajout DESC");
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="catalogue-header">
    <h1>Notre Catalogue Complet</h1>
    <p>Découvrez tous nos smartphones Tecno</p>
</section>

<section class="catalogue-filtres">
    <div class="filtres">
        <a href="catalogue.php" class="filtre-btn active">Tous</a>
        <a href="gamme.php?gamme=pop" class="filtre-btn">Pop</a>
        <a href="gamme.php?gamme=spark" class="filtre-btn">Spark</a>
        <a href="gamme.php?gamme=camon" class="filtre-btn">Camon</a>
        <a href="gamme.php?gamme=phantom" class="filtre-btn">Phantom</a>
    </div>
</section>

<section class="produits-catalogue">
    <div class="produits-grid">
        <?php foreach ($produits as $produit): ?>
            <div class="produit-card">
                <span class="gamme-badge"><?php echo $produit['gamme_nom']; ?></span>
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