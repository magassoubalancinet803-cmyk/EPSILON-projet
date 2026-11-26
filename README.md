# EPSILON-projet

Site web d'upload de fichier développé en **HTML** et **PHP**.

## 📋 Description

Application web MVP permettant d'envoyer des fichiers sur un serveur avec validation côté back-end.

## 🚀 Fonctionnalités

- Formulaire HTML d'upload de fichier (bouton parcourir + bouton envoyer)
- Validation PHP côté serveur :
  - Restriction de format : **PDF, JPG, PNG, GIF, TXT**
  - Taille maximale : **2 Mo**
  - Double vérification MIME (sécurité)
- Dépôt du fichier dans le dossier `uploads/`
- Messages de succès / erreur après l'envoi

## 📁 Structure du projet

```
EPSILON-projet/
├── index.html      → Page d'accueil avec le formulaire d'upload
├── upload.php       → Traitement PHP (validation + dépôt)
├── uploads/         → Dossier de stockage des fichiers envoyés
└── README.md
```

## ⚙️ Installation et lancement

### Prérequis
- PHP 7+ installé sur la machine

### Lancer le serveur local

```bash
cd EPSILON-projet
php -S localhost:8000
```

Puis ouvrir [http://localhost:8000](http://localhost:8000) dans le navigateur.

## 🛠️ Technologies

- **HTML5** — Front-end (formulaire)
- **CSS3** — Mise en forme
- **PHP** — Back-end (validation et upload)

## 📌 Améliorations possibles

- [ ] Drag & drop pour l'upload
- [ ] Barre de progression
- [ ] Liste des fichiers déjà uploadés
- [ ] Authentification utilisateur
- [ ] Stockage en base de données

## 👥 Contributeurs

- **magassoubalancinet803-cmyk** — Développeur initial

---

> Projet orienté MVP — prioriser les fonctionnalités, faire simple au début.
