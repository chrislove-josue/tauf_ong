LOT DE DÉPLOIEMENT — MAIL (contact + inscriptions)
==================================================

Objectif
--------
- Email affiché sur le site : ongtauf2022@gmail.com (réglage "contact_email").
- Email de réception du formulaire contact : réglage "contact_recipient_email"
  = admin@ong-tauf-benin.bj. Repli automatique sur MAIL_FROM_ADDRESS si le
  réglage est absent (versions anciennes non encore mises à jour).
- Confirmations d'inscription (Dictée PGL, Test TAUF, Formations) : envoyées au
  candidat avec une copie (CC) à admin@ong-tauf-benin.bj via le même réglage
  "contact_recipient_email" (repli sur MAIL_FROM_ADDRESS si absent).

Fichiers à remplacer sur le serveur
-----------------------------------
1) app/Http/Controllers/Front/ContactController.php
   -> $recipient = tauf_setting('contact_recipient_email', config('mail.from.address'));

2) app/Http/Controllers/Concerns/SendsRegistrationConfirmations.php
   -> ->cc(tauf_setting('contact_recipient_email', config('mail.from.address')))

3) config/tauf.php
   -> ajoute le champ "contact_recipient_email" dans le groupe Contact.
   (Sans ce fichier, le champ n'apparaît pas dans Admin > Paramètres, mais le
    repli sur MAIL_FROM_ADDRESS continue de fonctionner.)

4) database/seeders/DatabaseSeeder.php (optionnel, uniquement pour une install
   neuve : fixe contact_recipient_email = admin@ong-tauf-benin.bj).

.env — lignes mail à vérifier sur le serveur
--------------------------------------------
MAIL_MAILER=smtp
MAIL_HOST=ong-tauf-benin.bj
MAIL_PORT=465
MAIL_USERNAME=admin@ong-tauf-benin.bj
MAIL_PASSWORD="VOTRE_MOT_DE_PASSE"
MAIL_SCHEME=smtps
MAIL_FROM_ADDRESS=admin@ong-tauf-benin.bj
MAIL_FROM_NAME="${APP_NAME}"

Note : pour le port 465, "smtps" (SSL implicite) est recommandé avec la config
actuelle de config/mail.php (clé MAIL_SCHEME). MAIL_ENCRYPTION n'est pas utilisé.

Réglage en base (Admin > Paramètres > Contact)
-----------------------------------------------
- E-mail de contact (affiché sur le site) = ongtauf2022@gmail.com
- E-mail de réception des messages (formulaire contact) = admin@ong-tauf-benin.bj
  >>> Pensez à ENREGISTRER le formulaire après déploiement : le champ est créé
      en base au premier save. Le seeder le fait aussi sur une install neuve.

Commandes après déploiement
---------------------------
cd /chemin/du/site
php artisan config:clear
php artisan config:cache
php artisan view:clear

Test
----
1) Ouvrir /admin/settings : le champ "E-mail de réception des messages" doit
   être visible et valoir admin@ong-tauf-benin.bj.
2) Envoyer un message depuis /contact.
3) Faire une inscription (formation/dictée/test).
4) Vérifier admin@ong-tauf-benin.bj (pensez aux indésirables).
5) Si rien n'arrive : regarder storage/logs/laravel.log (les erreurs SMTP sont
   catchées/reportées par le code, le formulaire affiche quand même un succès).

Sécurité
--------
Les mots de passe et APP_KEY ne doivent pas être partagés. Si des secrets ont été
collés dans un canal non privé, faites-les tourner côté hébergeur.
