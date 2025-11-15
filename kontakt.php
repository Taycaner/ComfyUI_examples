<div class="contact-page">
    <div class="container">
        <div class="contact-content">
            <h1>📬 Kontakt</h1>
            <p class="contact-intro">
                Haben Sie Fragen, Anregungen oder möchten Sie mit uns in Kontakt treten?<br>
                Wir freuen uns auf Ihre Nachricht!
            </p>

            <div class="contact-grid">
                <!-- Kontaktinformationen -->
                <div class="contact-info">
                    <h2>📍 Kontaktdaten</h2>

                    <div class="info-card">
                        <div class="info-icon">🏢</div>
                        <div class="info-text">
                            <h3>Unternehmen</h3>
                            <p>
                                <strong>Sauer rent-my GmbH</strong><br>
                                65199 Wiesbaden<br>
                                Deutschland
                            </p>
                        </div>
                    </div>

                    <div class="info-card">
                        <div class="info-icon">📧</div>
                        <div class="info-text">
                            <h3>E-Mail</h3>
                            <p>
                                <a href="mailto:redaktion@rent-my-radio.de">redaktion@rent-my-radio.de</a>
                            </p>
                        </div>
                    </div>

                    <div class="info-card">
                        <div class="info-icon">📞</div>
                        <div class="info-text">
                            <h3>Telefon</h3>
                            <p>
                                <a href="tel:+4915253751778">+49 1525 3751778</a>
                            </p>
                        </div>
                    </div>

                    <div class="info-card">
					   <div class="info-icon">🎵</div>
                        <div class="info-text">
                            <h3>Radio Stream</h3>
                            <p>
                                24/7 KI-Musik & Podcasts<br>
                                <strong><a href="player.php">Jetzt live hören!</a></strong>
                            </p>
                        </div>
                    </div>


                </div>

                <!-- Kontaktformular -->
                <div class="contact-form-container">
                    <h2>✉️ Nachricht senden</h2>

                    <form id="contactForm" class="contact-form" method="POST" action="send-contact.php">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token ?? ''); ?>">

                        <div class="form-group">
                            <label for="name">Ihr Name *</label>
                            <input type="text" id="name" name="name" required placeholder="Max Mustermann">
                        </div>

                        <div class="form-group">
                            <label for="email">Ihre E-Mail *</label>
                            <input type="email" id="email" name="email" required placeholder="ihre@email.de">
                        </div>

                        <div class="form-group">
                            <label for="subject">Betreff *</label>
                            <input type="text" id="subject" name="subject" required placeholder="Worum geht es?">
                        </div>

                        <div class="form-group">
                            <label for="message">Ihre Nachricht *</label>
                            <textarea id="message" name="message" rows="6" required placeholder="Schreiben Sie uns Ihre Nachricht..."></textarea>
                        </div>

                        <div class="form-group checkbox-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="privacy" required>
                                <span>Ich habe die <a href="/datenschutz.php">Datenschutzerklärung</a> gelesen und akzeptiere diese. *</span>
                            </label>
                        </div>

                        <button type="submit" class="btn-submit">
                            <span class="btn-icon">📤</span>
                            <span>Nachricht senden</span>
                        </button>

                        <p class="form-note">* Pflichtfelder</p>
                    </form>

                    <div id="formMessage" class="form-message" style="display: none;"></div>
                </div>
            </div>

            <div class="back-button">
                <a href="/" class="btn-primary">← Zurück zur Startseite</a>
            </div>
        </div>
    </div>
</div>

<style>
/* Contact Page Styles */
.contact-page {
    min-height: 100vh;
    padding: 8rem 2rem 4rem;
    background: linear-gradient(135deg, #0a0e27 0%, #1a1f3a 100%);
}

.contact-content {
    max-width: 1200px;
    margin: 0 auto;
}

.contact-content h1 {
    font-size: 2.5rem;
    margin-bottom: 1rem;
    background: linear-gradient(135deg, #00d9ff 0%, #00ff88 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    text-align: center;
}

.contact-intro {
    text-align: center;
    color: #a0aec0;
    font-size: 1.1rem;
    line-height: 1.8;
    margin-bottom: 3rem;
}

.contact-grid {
    display: grid;
    grid-template-columns: 1fr 1.5fr;
    gap: 3rem;
    margin-bottom: 3rem;
}

/* Contact Info Section */
.contact-info {
    background: rgba(21, 26, 48, 0.8);
    border-radius: 20px;
    padding: 2.5rem;
    border: 1px solid rgba(0, 217, 255, 0.2);
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
}

.contact-info h2 {
    font-size: 1.5rem;
    color: #00d9ff;
    margin-bottom: 2rem;
    font-weight: 600;
}

.info-card {
    display: flex;
    align-items: flex-start;
    gap: 1.5rem;
    background: rgba(0, 217, 255, 0.05);
    border: 1px solid rgba(0, 217, 255, 0.15);
    border-radius: 15px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    transition: all 0.3s ease;
}

.info-card:hover {
    background: rgba(0, 217, 255, 0.1);
    border-color: #00d9ff;
    transform: translateX(5px);
}

.info-icon {
    font-size: 2.5rem;
    min-width: 50px;
    text-align: center;
}

.info-text h3 {
    font-size: 1.1rem;
    color: #fff;
    margin-bottom: 0.5rem;
    font-weight: 600;
}

.info-text p {
    color: #a0aec0;
    line-height: 1.6;
    margin: 0;
}

.info-text a {
    color: #00d9ff;
    text-decoration: none;
    transition: color 0.3s ease;
}

.info-text a:hover {
    color: #00ff88;
}

.social-links {
    margin-top: 2rem;
    padding-top: 2rem;
    border-top: 1px solid rgba(0, 217, 255, 0.2);
}

.social-links h3 {
    color: #fff;
    font-size: 1.1rem;
    margin-bottom: 1rem;
}

.social-icons {
    display: flex;
    gap: 1rem;
}

.social-icon {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.5rem;
    padding: 1rem;
    background: rgba(0, 217, 255, 0.05);
    border: 1px solid rgba(0, 217, 255, 0.2);
    border-radius: 15px;
    text-decoration: none;
    transition: all 0.3s ease;
    flex: 1;
}

.social-icon:hover {
    background: rgba(0, 217, 255, 0.1);
    border-color: #00d9ff;
    transform: translateY(-5px);
}

.social-icon span:first-child {
    font-size: 2rem;
}

.social-label {
    color: #a0aec0;
    font-size: 0.9rem;
}

/* Contact Form Section */
.contact-form-container {
    background: rgba(21, 26, 48, 0.8);
    border-radius: 20px;
    padding: 2.5rem;
    border: 1px solid rgba(0, 217, 255, 0.2);
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
}

.contact-form-container h2 {
    font-size: 1.5rem;
    color: #00d9ff;
    margin-bottom: 2rem;
    font-weight: 600;
}

.contact-form .form-group {
    margin-bottom: 1.5rem;
}

.contact-form label {
    display: block;
    color: #fff;
    font-weight: 500;
    margin-bottom: 0.5rem;
    font-size: 0.95rem;
}

.contact-form input[type="text"],
.contact-form input[type="email"],
.contact-form textarea {
    width: 100%;
    padding: 1rem;
    background: rgba(0, 217, 255, 0.05);
    border: 1px solid rgba(0, 217, 255, 0.2);
    border-radius: 10px;
    color: #fff;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.contact-form input[type="text"]:focus,
.contact-form input[type="email"]:focus,
.contact-form textarea:focus {
    outline: none;
    border-color: #00d9ff;
    background: rgba(0, 217, 255, 0.1);
}

.contact-form textarea {
    resize: vertical;
    min-height: 150px;
    font-family: inherit;
}

.checkbox-group {
    margin: 2rem 0;
}

.checkbox-label {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    cursor: pointer;
    color: #a0aec0;
    font-size: 0.9rem;
    line-height: 1.5;
}

.checkbox-label input[type="checkbox"] {
    margin-top: 0.25rem;
    width: 18px;
    height: 18px;
    cursor: pointer;
    accent-color: #00d9ff;
}

.checkbox-label a {
    color: #00d9ff;
    text-decoration: none;
}

.checkbox-label a:hover {
    color: #00ff88;
}

.btn-submit {
    width: 100%;
    padding: 1.2rem;
    background: linear-gradient(135deg, #00d9ff 0%, #00ff88 100%);
    color: #0a0e27;
    font-weight: 600;
    font-size: 1.1rem;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0, 217, 255, 0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 217, 255, 0.6);
}

.btn-submit:active {
    transform: translateY(0);
}

.btn-icon {
    font-size: 1.3rem;
}

.form-note {
    text-align: center;
    color: #a0aec0;
    font-size: 0.85rem;
    margin-top: 1rem;
    font-style: italic;
}

.form-message {
    margin-top: 1.5rem;
    padding: 1rem;
    border-radius: 10px;
    text-align: center;
    font-weight: 500;
}

.form-message.success {
    background: rgba(0, 255, 136, 0.1);
    border: 1px solid rgba(0, 255, 136, 0.3);
    color: #00ff88;
}

.form-message.error {
    background: rgba(255, 68, 68, 0.1);
    border: 1px solid rgba(255, 68, 68, 0.3);
    color: #ff4444;
}

.back-button {
    text-align: center;
    margin-top: 3rem;
}

.back-button .btn-primary {
    display: inline-block;
    padding: 1rem 2rem;
    background: linear-gradient(135deg, #00d9ff 0%, #00ff88 100%);
    color: #0a0e27;
    font-weight: 600;
    border-radius: 10px;
    text-decoration: none;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0, 217, 255, 0.4);
}

.back-button .btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 217, 255, 0.6);
}

/* Mobile Anpassungen */
@media (max-width: 768px) {
    .contact-page {
        padding: 6rem 1rem 2rem;
    }

    .contact-content h1 {
        font-size: 2rem;
    }

    .contact-intro {
        font-size: 1rem;
        margin-bottom: 2rem;
    }

    .contact-grid {
        grid-template-columns: 1fr;
        gap: 2rem;
    }

    .contact-info,
    .contact-form-container {
        padding: 2rem 1.5rem;
    }

    .info-card {
        padding: 1rem;
        gap: 1rem;
    }

    .info-icon {
        font-size: 2rem;
        min-width: 40px;
    }

    .social-icons {
        flex-direction: column;
    }

    .social-icon {
        flex-direction: row;
        justify-content: center;
    }
}
</style>

<script>
// Kontaktformular Handling
document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.getElementById('contactForm');
    const formMessage = document.getElementById('formMessage');

    if (contactForm) {
        contactForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            const formData = new FormData(contactForm);
            const submitBtn = contactForm.querySelector('.btn-submit');
            const originalBtnText = submitBtn.innerHTML;

            // Button deaktivieren und Loading anzeigen
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span>📤</span><span>Wird gesendet...</span>';

            try {
                const response = await fetch('send-contact.php', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    formMessage.className = 'form-message success';
                    formMessage.textContent = result.message || 'Vielen Dank! Ihre Nachricht wurde erfolgreich versendet.';
                    formMessage.style.display = 'block';
                    contactForm.reset();
                } else {
                    formMessage.className = 'form-message error';
                    formMessage.textContent = result.message || 'Es gab einen Fehler beim Senden Ihrer Nachricht. Bitte versuchen Sie es erneut.';
                    formMessage.style.display = 'block';
                }
            } catch (error) {
                formMessage.className = 'form-message error';
                formMessage.textContent = 'Es gab einen Fehler beim Senden Ihrer Nachricht. Bitte versuchen Sie es später erneut.';
                formMessage.style.display = 'block';
            } finally {
                // Button wieder aktivieren
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnText;

                // Nachricht nach 5 Sekunden ausblenden
                setTimeout(() => {
                    formMessage.style.display = 'none';
                }, 5000);
            }
        });
    }
});
</script>
