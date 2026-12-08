# Mise à jour du site sur LWS

Le site en ligne tourne sur la toute première version du code, avec des retouches faites
directement sur le serveur. Cette mise à jour remplace le code, garde les données et les
photos. À faire dans l'ordre, de préférence le soir (peu d'inscriptions).

## 0. Urgent, sans attendre la mise à jour

Dans le gestionnaire de fichiers LWS :

1. Supprimer `ffaci-platform/storage/logs/laravel.log` et `ffaci-platform/arborescence.txt`
   (ils sont téléchargeables par n'importe qui aujourd'hui).
2. Remplacer le `.htaccess` à la racine (`htdocs/`) par `deploy/lws/.htaccess`.
3. Copier `deploy/lws/.htaccess-application` en `ffaci-platform/.htaccess`.
4. Vérifier : `https://coffaci.com/ffaci-platform/composer.json` doit répondre « Forbidden ».

## 1. Sauvegardes

- phpMyAdmin → base `coffa…` → Exporter (format SQL) : garder le fichier.
- Télécharger le dossier `ffaci-platform/public/storage` (photos et images envoyées).
- Garder une copie du fichier `ffaci-platform/.env`.

## 2. Préparer les fichiers (sur l'ordinateur)

```
composer install --no-dev --optimize-autoloader
npm ci
npm run build
```

## 3. Envoyer les fichiers (FTP)

Envoyer le contenu du projet dans `htdocs/ffaci-platform/` **sauf** :
`.env`, `.git`, `node_modules`, `tests`, `storage/` (garder celui du serveur),
`public/storage` (garder celui du serveur).

Le dossier `public/build` (fichiers compilés) **doit** être envoyé.
Supprimer sur le serveur le dossier `ocr-service` s'il existe.

## 4. Compléter le `.env` du serveur

Changer ou ajouter (sans toucher aux mots de passe existants) :

```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://coffaci.com
LOG_LEVEL=error
PUBLIC_DISK_IN_PUBLIC=true
SESSION_SECURE_COOKIE=true
QUEUE_CONNECTION=database
VAPID_PUBLIC_KEY=…     (php artisan notifications:cles)
VAPID_PRIVATE_KEY=…
VAPID_SUBJECT=https://coffaci.com
```

Et configurer l'envoi des e-mails (MAIL_…) avec les identifiants Brevo, sinon les reçus
et les réponses aux messages ne partent pas (aujourd'hui : `MAIL_MAILER=log`).

## 5. Lancer les commandes (SSH LWS, ou « Tâches planifiées » si pas de SSH)

```
php artisan down
php artisan migrate --force
php artisan optimize:clear
php artisan optimize
php artisan up
```

## 6. Tâche planifiée (cron LWS), toutes les minutes

```
php /htdocs/ffaci-platform/artisan schedule:run
```

Elle envoie les reçus, les annonces et les notifications en arrière-plan.

## 7. Vérifier

- Accueil, inscription (faire une inscription test puis la supprimer dans l'admin), contact.
- Admin : tableau de bord, participants, export Excel.
- `https://coffaci.com/ffaci-platform/.env` et `…/composer.json` → « Forbidden ».
