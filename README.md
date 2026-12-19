# Omby-Gest

**Omby-Gest** est une application web de gestion d'exploitation bovine conçue pour centraliser et faciliter le suivi des activités d'une exploitation agricole.

Le projet adopte une architecture basée sur **Laravel**, **Django** et **MySQL**, avec une communication entre les deux frameworks via une API REST.

---

## Présentation du projet

Omby-Gest a pour objectif de proposer une solution centralisée pour gérer les différentes activités d'une exploitation bovine :

- Gestion des exploitations et des unités de production.
- Gestion des bovins et de leurs informations.
- Suivi de la production laitière.
- Gestion de la reproduction, des gestations et des vêlages.
- Suivi des vaccinations et des dossiers sanitaires.
- Gestion des stocks et des intrants.
- Gestion des campagnes et des cycles de production.
- Suivi financier.
- Gestion des utilisateurs et des accès.
- Services de cryptographie pour la protection des données.

## Architecture technique

Le projet repose sur une architecture à plusieurs couches :

| Technologie | Rôle |
|---|---|
| Laravel (PHP) | Interface web, routes, contrôleurs, validation et authentification |
| Django (Python) | API REST, modèles de données et services métier |
| Django REST Framework | Exposition des ressources via API |
| MySQL | Gestion et persistance des données |
| Blade | Création des interfaces web |
| Vite | Gestion des ressources frontend |

### Communication entre les composants

Laravel communique avec Django à travers des requêtes HTTP et des échanges de données au format JSON.

```text
Utilisateur
    |
    v
Interface Web (Blade)
    |
    v
Laravel
(Routes, Contrôleurs, Validation, Authentification)
    |
    | HTTP / JSON
    v
Django REST Framework
(API, Modèles, Services métier)
    |
    v
MySQL
```

## Cryptographie

Le projet intègre des services cryptographiques développés en Python :

- XOR
- XOR avancé
- César étendu
- AES-128
- AES-256

Ces mécanismes sont destinés à répondre aux besoins de protection et de traitement des données de l'application.

## Technologies et outils

- PHP
- Python
- Laravel
- Django
- Django REST Framework
- MySQL
- HTML / CSS
- JavaScript
- Blade
- Vite
- Git et GitHub

## Prérequis

Avant l'installation, assurez-vous de disposer des outils suivants :

- PHP et Composer
- Python 3
- MySQL Server
- Node.js et npm
- Git

## Installation

### 1. Cloner le dépôt

```bash
git clone https://github.com/rahanavalona/Omby-Gest.git
cd Omby-Gest
```

### 2. Installer et configurer Laravel

Installer les dépendances PHP :

```bash
composer install
```

Créer le fichier d'environnement :

```bash
cp .env.example .env
```

Générer la clé de l'application :

```bash
php artisan key:generate
```

Configurer dans `.env` les paramètres de connexion à MySQL ainsi que l'adresse de l'API Django :

```env
DJANGO_API_URL=http://127.0.0.1:8001/api
```

Installer les dépendances frontend :

```bash
npm install
```

Compiler les ressources :

```bash
npm run build
```

### 3. Installer et configurer Django

Accéder au backend :

```bash
cd backend-django
```

Créer un environnement virtuel :

```bash
python3 -m venv .venv
source .venv/bin/activate
```

Installer les dépendances :

```bash
pip install -r requirements.txt
```

Créer le fichier d'environnement :

```bash
cp .env.example .env
```

Configurer les variables d'environnement nécessaires, notamment :

- `DB_NAME`
- `DB_USER`
- `DB_PASSWORD`
- `DB_HOST`
- `DB_PORT`
- `DJANGO_SECRET_KEY`
- `DJANGO_INTERNAL_API_TOKEN`
- `OMBY_AES256_KEY`

Vérifier la configuration Django :

```bash
python manage.py check
```

## Démarrage de l'application

Les deux serveurs doivent fonctionner simultanément.

**Terminal 1 — Backend Django**

```bash
cd backend-django
source .venv/bin/activate
python manage.py runserver 127.0.0.1:8001
```

**Terminal 2 — Application Laravel**

Depuis la racine du projet :

```bash
php artisan serve
```

L'application Laravel sera accessible à l'adresse :

[http://127.0.0.1:8000](http://127.0.0.1:8000)

L'API Django sera accessible à l'adresse :

[http://127.0.0.1:8001/api](http://127.0.0.1:8001/api)

## Structure du projet

```text
Omby-Gest/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Requests/
│   ├── Models/
│   └── Services/
│
├── backend-django/
│   ├── config/
│   ├── bovins/
│   ├── exploitations/
│   ├── productions/
│   ├── reproduction/
│   ├── vaccinations/
│   ├── stocks/
│   ├── cryptographie/
│   ├── finances/
│   └── manage.py
│
├── database/
│   └── migrations/
│
├── resources/
│   └── views/
│
├── routes/
│   └── web.php
│
├── .env.example
└── README.md
```

## Sécurité

Les fichiers `.env` contiennent des informations sensibles et ne doivent jamais être publiés sur GitHub.

Utilisez les fichiers `.env.example` comme modèles de configuration et renseignez vos propres paramètres localement.

Les clés cryptographiques et les jetons d'accès doivent rester confidentiels.

## Développement

Projet développé dans le cadre d'un projet académique en informatique.

**Dépôt GitHub :**  
[https://github.com/rahanavalona/Omby-Gest](https://github.com/rahanavalona/Omby-Gest)

