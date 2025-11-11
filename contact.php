<?php
include 'includes/header.php';

// Traitement du formulaire de contact
if ($_POST['envoyer_message']) {
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $sujet = trim($_POST['sujet']);
    $message = trim($_POST['message']);

    if (empty($nom) || empty($email) || empty($sujet) || empty($message)) {
        $erreur = "Veuillez remplir tous les champs obligatoires";
    } else {
        // Simulation envoi email
        $destinataire = "contact@tecnoshop.cm";
        $headers = "From: $email\r\n";
        $headers .= "Reply-To: $email\r\n";
        $headers .= "Content-Type: text/plain; charset=utf-8\r\n";

        $corps_message = "Nom: $nom\n";
        $corps_message .= "Email: $email\n";
        $corps_message .= "Sujet: $sujet\n\n";
        $corps_message .= "Message:\n$message\n";

        // En production, décommenter cette ligne :
        // mail($destinataire, "Contact Tecno Shop: $sujet", $corps_message, $headers);

        $succes = "Votre message a été envoyé avec succès! Nous vous répondrons dans les plus brefs délais.";

        // Réinitialiser le formulaire
        $_POST = [];
    }
}
?>

<section class="contact-section">
    <h1>Contactez-nous</h1>

    <div class="contact-container">
        <div class="contact-info">
            <h2>Informations de contact</h2>
            <div class="contact-item">
                <h3>📞 Téléphone</h3>
                <p>+237 6 99 99 99 99</p>
            </div>
            <div class="contact-item">
                <h3>📧 Email</h3>
                <p>contact@tecnoshop.cm</p>
            </div>
            <div class="contact-item">
                <h3>📍 Adresse</h3>
                <p>Douala, Cameroun</p>
            </div>
            <div class="contact-item">
                <h3>🕒 Horaires</h3>
                <p>Lun - Ven: 8h00 - 18h00</p>
                <p>Sam: 9h00 - 16h00</p>
            </div>
        </div>

        <div class="contact-form">
            <h2>Envoyez-nous un message</h2>

            <?php if (isset($erreur)): ?>
                <div class="erreur"><?php echo $erreur; ?></div>
            <?php endif; ?>

            <?php if (isset($succes)): ?>
                <div class="succes"><?php echo $succes; ?></div>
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
                    <label for="sujet">Sujet *</label>
                    <input type="text" id="sujet" name="sujet" value="<?php echo $_POST['sujet'] ?? ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="message">Message *</label>
                    <textarea id="message" name="message" required><?php echo $_POST['message'] ?? ''; ?></textarea>
                </div>

                <button type="submit" name="envoyer_message" class="btn-primary">Envoyer le message</button>
            </form>
        </div>
    </div>
</section>

<style>
    .contact-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 3rem;
        margin-top: 2rem;
    }

    .contact-info,
    .contact-form {
        background: white;
        padding: 2rem;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .contact-item {
        margin-bottom: 1.5rem;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid #eee;
    }

    .contact-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
    }

    .contact-item h3 {
        color: var(--tecno-blue);
        margin-bottom: 0.5rem;
    }

    @media (max-width: 768px) {
        .contact-container {
            grid-template-columns: 1fr;
        }
    }
</style>

<?php include 'includes/footer.php'; ?>