<div class="contact-form">
    <?php if (isset($_GET['message']) && $_GET['message'] === 'success') : ?>
        <div class="form-success">Votre message a été envoyé avec succès !</div>
    <?php endif; ?>

    <form method="post" action="">
        <div class="form-group">
            <label for="name">Nom</label>
            <input type="text" id="name" name="name" required>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
        </div>

        <div class="form-group">
            <label for="message">Message</label>
            <textarea id="message" name="message" rows="5" required></textarea>
        </div>

        <button type="submit" name="contact_submit">Envoyer</button>
    </form>
</div>