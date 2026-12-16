LOT DE DÉPLOIEMENT — MAIL (contact + inscriptions)
==================================================

Objectif
--------
- Formulaire de contact : l'email affiché sur le site reste "ongtauf2022@gmail.com" (réglage contact_email),
  mais le message est envoyé à "admin@ong-tauf-benin.bj" via MAIL_FROM_ADDRESS.
- Confirmations d'inscription (Dictée PGL, Test TAUF, Formations) : envoyées au candidat
  avec une copie (CC) à "admin@ong-tauf-benin.bj" via MAIL_FROM_ADDRESS.

Fichiers à remplacer sur le serveur
-----------------------------------
1) app/Http/Controllers/Front/ContactController.php
   -> ligne 38 : $recipient = config('mail.from.address');

2) app/Http/Controllers/Concerns/SendsRegistrationConfirmations.php
   -> ligne 24 : ->cc(config('mail.from.address'))

Ne PAS remplacer config/tauf.php : la config de production peut rester telle quelle.
Le champ "E-mail de réception des messages" n'est plus nécessaire.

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
actuelle de config/mail.php (clé MAIL_SCHEME). MAIL_ENCRYPTION n'est pas utilisé ici.

Réglage en base (Admin > Paramètres > Contact)
-----------------------------------------------
- E-mail de contact (affiché sur le site) = ongtauf2022@gmail.com
- Aucun autre champ à renseigner pour la réception : elle utilise MAIL_FROM_ADDRESS.

Commandes après déploiement
---------------------------
cd /chemin/du/site
php artisan config:clear
php artisan config:cache
php artisan view:clear

Test
----
1) Envoyer un message depuis /contact.
2) Faire une inscription (formation/dictée/test).
3) Vérifier admin@ong-tauf-benin.bj (pensez aux indésirables).
4) Si rien n'arrive : regarder storage/logs/laravel.log (les erreurs SMTP sont
   catchées/reportées par le code, le formulaire affiche quand même un succès).

Sécurité
--------
Les mots de passe et APP_KEY ne doivent pas être partagés. Si des secrets ont été
collés dans un canal non privé, faites-les tourner côté hébergeur.
