<?php
include 'includes/header.php';

// Vérifier si panier vide
if (empty($_SESSION['panier'])) {
    header('Location: panier.php');
    exit;
}

// Calculer le total
$total_commande = 0;
foreach ($_SESSION['panier'] as $item) {
    $total_commande += $item['prix'] * $item['quantite'];
}

// Traitement du formulaire de commande
if ($_POST['valider_commande']) {
    // Valider les données
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $telephone = trim($_POST['telephone']);
    $adresse = trim($_POST['adresse']);
    $ville = trim($_POST['ville']);

    if (empty($nom) || empty($email) || empty($telephone) || empty($adresse)) {
        $erreur = "Veuillez remplir tous les champs obligatoires";
    } else {
        // Enregistrer le client
        $stmt = $pdo->prepare("INSERT INTO clients (nom, email, telephone, adresse, ville) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nom, $email, $telephone, $adresse, $ville]);
        $client_id = $pdo->lastInsertId();

        // Enregistrer la commande
        $stmt = $pdo->prepare("INSERT INTO commandes (client_id, total) VALUES (?, ?)");
        $stmt->execute([$client_id, $total_commande]);
        $commande_id = $pdo->lastInsertId();

        // Enregistrer les détails de la commande
        foreach ($_SESSION['panier'] as $item) {
            $stmt = $pdo->prepare("INSERT INTO commande_details (commande_id, produit_id, quantite, prix) VALUES (?, ?, ?, ?)");
            $stmt->execute([$commande_id, $item['produit_id'], $item['quantite'], $item['prix']]);
        }

        // Rediriger vers paiement
        $_SESSION['commande_id'] = $commande_id;
        header('Location: paiement.php');
        exit;
    }
}
?>

<section class="commande-section">
    <h1>Validation de la commande</h1>

    <div class="commande-container">
        <div class="recap-commande">
            <h2>Récapitulatif de votre commande</h2>
            <?php foreach ($_SESSION['panier'] as $item):
                $sous_total = $item['prix'] * $item['quantite'];
                ?>
                <div class="commande-item">
                    <span><?php echo $item['nom']; ?> x <?php echo $item['quantite']; ?></span>
                    <span><?php echo number_format($sous_total, 0, ',', ' '); ?> FCFA</span>
                </div>
            <?php endforeach; ?>
            <div class="commande-total">
                <strong>Total: <?php echo number_format($total_commande, 0, ',', ' '); ?> FCFA</strong>
            </div>
        </div>

        <div class="form-commande">
            <h2>Informations de livraison</h2>

            <?php if (isset($erreur)): ?>
                <div class="erreur"><?php echo $erreur; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="nom">Nom complet *</label>
                    <input type="text" id="nom" name="nom" value="<?php echo $_POST['nom'] ?? ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" value="<?php echo $_POST['email'] ?? ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="telephone">Téléphone *</label>
                    <input type="tel" id="telephone" name="telephone" value="<?php echo $_POST['telephone'] ?? ''; ?>"
                        required>
                </div>

                <div class="form-group">
                    <label for="adresse">Adresse de livraison *</label>
                    <textarea id="adresse" name="adresse" required><?php echo $_POST['adresse'] ?? ''; ?></textarea>
                </div>

                <div class="form-group">
                    <label for="ville">Ville</label>
                    <input type="text" id="ville" name="ville" value="<?php echo $_POST['ville'] ?? ''; ?>">
                </div>

                <button type="submit" name="valider_commande" class="btn-primary">Procéder au paiement</button>
            </form>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>