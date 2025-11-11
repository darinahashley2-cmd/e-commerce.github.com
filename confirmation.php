<?php
include 'includes/header.php';

$transaction_id = $_SESSION['transaction_id'] ?? '';

if (empty($transaction_id)) {
    header('Location: index.php');
    exit;
}

// Nettoyer la session
unset($_SESSION['transaction_id']);
?>

<section class="confirmation-section">
    <div class="confirmation-container">
        <div class="confirmation-icon">✓</div>
        <h1>Paiement Effectué avec Succès!</h1>

        <div class="confirmation-details">
            <p><strong>Numéro de transaction:</strong> <?php echo $transaction_id; ?></p>
            <p>Votre commande a été enregistrée et sera traitée dans les plus brefs délais.</p>
            <p>Vous recevrez un email/SMS de confirmation avec les détails de livraison.</p>
        </div>

        <div class="confirmation-actions">
            <a href="index.php" class="btn-primary">Retour à l'accueil</a>
            <a href="