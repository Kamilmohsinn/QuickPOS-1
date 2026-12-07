<?php /* Epic 5: Contact - posts to contact.php */ ?>
<section class="section contact" id="contact" aria-labelledby="contact-title">
    <div class="container contact-grid">
        <div class="contact-info">
            <p class="kicker">Contact</p>
            <h2 id="contact-title">Talk to the QuickPOS team</h2>
            <p>Questions about plans, hardware or moving from your current system? Send us a message and we'll reply within one business day.</p>
            <ul class="contact-points">
                <li><span aria-hidden="true">✉</span> hello@quickpos.example</li>
                <li><span aria-hidden="true">☎</span> +92 300 0000000</li>
                <li><span aria-hidden="true">⌖</span> Faisalabad, Pakistan</li>
            </ul>
        </div>

        <form class="contact-form" action="contact.php" method="post" novalidate>
            <div class="field">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" autocomplete="name" maxlength="100">
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" autocomplete="email">
            </div>

            <div class="field">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="5" maxlength="2000"></textarea>
            </div>

            <button class="btn btn-primary btn-block btn-lg" type="submit">Send message</button>
            <p class="form-note">Demo form: messages are validated on the server but not stored or emailed.</p>
        </form>
    </div>
</section>
