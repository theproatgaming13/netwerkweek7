# Contactformulier met PHPMailer

Dit project bevat:
1. Een HTML-contactformulier in `index.html`.
2. Een PHP-handler in `verwerk_formulier.php`.
3. SMTP-verzending via PHPMailer en Mailtrap.

## 1. Lokale setup

1. Installeer dependencies:

```powershell
composer install
```

2. Maak je lokale mailconfig:

```powershell
Copy-Item mail_config.example.php mail_config.php
```

3. Vul in `mail_config.php`:
1. `to`: jouw Graafschap College e-mailadres.
2. `smtp.username`: je Mailtrap username.
3. `smtp.password`: je Mailtrap password.

4. Start lokale server:

```powershell
php -S 127.0.0.1:8000
```

5. Open in browser:
1. `http://127.0.0.1:8000/index.html`

## 2. Lokaal testen van formulier en mail

1. Vul naam, e-mailadres en bericht in.
2. Klik op Verstuur.
3. Verwachte melding bij succes: `Email sent successfully!`
4. Controleer binnenkomende mail in je Mailtrap Inbox.

## 3. Git project en online repository

1. Voeg remote toe:

```powershell
git remote add origin https://github.com/<jouw-account>/<jouw-repo>.git
```

2. Push je code:

```powershell
git push -u origin master
```

Als je repository `main` gebruikt:

```powershell
git branch -M main
git push -u origin main
```

## 4. Deploy naar gc-webhosting.nl

Gebruik FTP of de file manager van gc-webhosting.

1. Upload minimaal deze bestanden naar je webroot (bijv. `public_html`):
1. `index.html`
2. `verwerk_formulier.php`
3. `composer.json`
4. `composer.lock`
5. `mail_config.php`
6. map `vendor/` (als Composer op hosting niet beschikbaar is)

2. Zet in `mail_config.php` op de server de juiste waarden:
1. jouw GC mailadres bij `to`
2. Mailtrap SMTP gegevens

3. Als SSH + Composer beschikbaar is op hosting, kun je op de server in de projectmap uitvoeren:

```bash
composer install --no-dev --optimize-autoloader
```

4. Test online:
1. Open `https://<jouwdomein>/index.html`
2. Verstuur een testbericht
3. Controleer de succesmelding op de pagina
4. Controleer het bericht in Mailtrap

## 5. Veelvoorkomende problemen

1. `Mailconfig is niet volledig ingevuld.`
1. Vul alle velden in `mail_config.php` in.

2. `Failed to send email.`
1. Controleer Mailtrap username/password/host/port.
2. Controleer of uitgaande SMTP verbindingen toegestaan zijn op hosting.

3. `Serverconfig ontbreekt.`
1. Controleer of `mail_config.php` bestaat naast `verwerk_formulier.php`.

## 6. Veiligheid

1. Commit `mail_config.php` niet naar git.
2. Dit project negeert `mail_config.php` en `vendor/` via `.gitignore`.