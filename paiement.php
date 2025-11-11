<?php
include 'includes/header.php';

// Vérifier si commande existe
if (!isset($_SESSION['commande_id'])) {
    header('Location: commande.php');
    exit;
}

$commande_id = $_SESSION['commande_id'];

// Récupérer info commande
$stmt = $pdo->prepare("SELECT c.*, cl.nom, cl.email, cl.telephone FROM commandes c JOIN clients cl ON c.client_id = cl.id WHERE c.id = ?");
$stmt->execute([$commande_id]);
$commande = $stmt->fetch(PDO::FETCH_ASSOC);

// Traitement paiement
if ($_POST['effectuer_paiement']) {
    $mode_paiement = $_POST['mode_paiement'];

    // Générer numéro transaction
    $transaction_id = strtoupper(substr($mode_paiement, 0, 2)) . date('YmdHis') . rand(100, 999);

    // Mettre à jour commande
    $stmt = $pdo->prepare("UPDATE commandes SET mode_paiement = ?, transaction_id = ? WHERE id = ?");
    $stmt->execute([$mode_paiement, $transaction_id, $commande_id]);

    // Simuler envoi SMS/Email
    $message = "TECNO SHOP - Paiement $mode_paiement\n";
    $message .= "Commande #$commande_id\n";
    $message .= "Montant: " . number_format($commande['total'], 0, ',', ' ') . " FCFA\n";
    $message .= "Code: $transaction_id\n";
    $message .= "Merci pour votre achat!";

    // Vider le panier
    $_SESSION['panier'] = [];
    unset($_SESSION['commande_id']);

    // Rediriger vers confirmation
    $_SESSION['transaction_id'] = $transaction_id;
    header('Location: confirmation.php');
    exit;
}
?>

<section class="paiement-section">
    <h1>Paiement de votre commande</h1>

    <div class="paiement-container">
        <div class="recap-paiement">
            <h2>Détails de la commande</h2>
            <div class="commande-info">
                <p><strong>N° Commande:</strong> #<?php echo $commande_id; ?></p>
                <p><strong>Client:</strong> <?php echo $commande['nom']; ?></p>
                <p><strong>Téléphone:</strong> <?php echo $commande['telephone']; ?></p>
                <p><strong>Total à payer:</strong> <?php echo number_format($commande['total'], 0, ',', ' '); ?> FCFA
                </p>
            </div>
        </div>

        <div class="form-paiement">
            <h2>Choisissez votre mode de paiement</h2>

            <form method="POST">
                <div class="modes-paiement">
                    <div class="mode-paiement">
                        <input type="radio" id="orange_money" name="mode_paiement" value="orange_money" required>
                        <label for="orange_money">
                            <div class="paiement-logo">OM</div>
                            <div class="paiement-info">
                                <h3>Orange Money</h3>
                                <p>Paiement sécurisé via Orange Money</p>
                            </div>
                        </label>
                    </div>

                    <div class="mode-paiement">
                        <input type="radio" id="mobile_money" name="mode_paiement" value="mobile_money" required>
                        <label for="mobile_money">
                            <div class="paiement-logo">MM</div>
                            <div class="paiement-info">
                                <h3>Mobile Money</h3>
                                <p>Paiement sécurisé via Mobile Money</p>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="instructions-paiement">
                    <h3>Instructions de paiement:</h3>
                    <p>Après validation, vous recevrez un code de transaction par email/SMS.</p>
                    <p>Utilisez ce code pour effectuer le paiement via votre application mobile.</p>
                </div>

                <button type="submit" name="effectuer_paiement" class="btn-primary">Valider le paiement</button>
            </form>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>