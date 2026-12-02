# 🎓 Gestion des étudiants – Application web PHP / MySQL

TP de développement web et de gestion de bases de données.
Application permettant de gérer les **étudiants**, les **filières** et les **niveaux d'études** d'un établissement, avec les quatre opérations **CRUD** (Ajouter, Afficher, Modifier, Supprimer) sur chacune des trois tables.

---

## 📑 Sommaire

1. [Objectif du projet](#1-objectif-du-projet)
2. [Technologies utilisées](#2-technologies-utilisées)
3. [Fonctionnalités](#3-fonctionnalités)
4. [Structure du projet](#4-structure-du-projet)
5. [Base de données](#5-base-de-données)
6. [Installation avec XAMPP](#6-installation-avec-xampp)
7. [Installation avec WampServer](#7-installation-avec-wampserver)
8. [Lancer l'application](#8-lancer-lapplication)
9. [Guide d'utilisation](#9-guide-dutilisation)
10. [Explication du code](#10-explication-du-code)
11. [Sécurité](#11-sécurité)
12. [Dépannage](#12-dépannage)
13. [Améliorations possibles](#13-améliorations-possibles)

---

## 1. Objectif du projet

Mettre en pratique les connaissances en développement web et en bases de données en réalisant une application fonctionnelle qui :

- utilise une base de données MySQL nommée `gestion_etudiants` ;
- contient trois tables liées entre elles : `etudiants`, `filieres`, `niveaux` ;
- permet d'ajouter, d'afficher, de modifier et de supprimer des données pour chaque table ;
- offre une interface simple, claire et facile à utiliser.

## 2. Technologies utilisées

| Technologie | Rôle |
|---|---|
| **PHP** (7.4 ou plus récent) | Logique côté serveur, accès à la base |
| **MySQL / MariaDB** | Stockage des données |
| **PDO** | Connexion sécurisée à MySQL (requêtes préparées) |
| **HTML5** | Structure des pages |
| **CSS3** | Mise en forme (design responsive, sans framework) |
| **XAMPP** ou **WampServer** | Serveur local (Apache + PHP + MySQL) |
| **phpMyAdmin** | Administration visuelle de la base |

## 3. Fonctionnalités

- ✅ **Tableau de bord** avec le nombre d'étudiants, de filières et de niveaux.
- ✅ **Étudiants** : ajouter, lister, modifier, supprimer, **rechercher** (matricule, nom, prénom, email).
- ✅ **Filières** : ajouter, lister, modifier, supprimer (avec le nombre d'étudiants par filière).
- ✅ **Niveaux** : ajouter, lister, modifier, supprimer (avec le nombre d'étudiants par niveau).
- ✅ **Validation des formulaires** (champs obligatoires, email valide, date valide).
- ✅ **Unicité** : un matricule, un email, un code de filière ou de niveau ne peuvent pas être dupliqués.
- ✅ **Intégrité des données** : impossible de supprimer une filière ou un niveau encore utilisé par des étudiants.
- ✅ **Confirmation** avant toute suppression.
- ✅ **Messages clairs** de succès et d'erreur.
- ✅ **Interface responsive** (ordinateur, tablette, téléphone).

## 4. Structure du projet

```
gestion_etudiants/
│
├── index.php               ← Page d'accueil (tableau de bord)
├── config.php              ← Connexion à la base + fonctions utilitaires
├── database.sql            ← Script de création de la base, des tables et des données de test
├── README.md               ← Ce fichier
│
├── css/
│   └── style.css           ← Feuille de style de toute l'application
│
├── includes/
│   ├── header.php          ← En-tête commun (menu de navigation, messages)
│   └── footer.php          ← Pied de page commun
│
├── etudiants/
│   ├── liste.php           ← AFFICHER (avec recherche)
│   ├── form.php            ← AJOUTER et MODIFIER
│   └── supprimer.php       ← SUPPRIMER
│
├── filieres/
│   ├── liste.php           ← AFFICHER
│   ├── form.php            ← AJOUTER et MODIFIER
│   └── supprimer.php       ← SUPPRIMER
│
└── niveaux/
    ├── liste.php           ← AFFICHER
    ├── form.php            ← AJOUTER et MODIFIER
    └── supprimer.php       ← SUPPRIMER
```

> **Pourquoi `form.php` sert à la fois à ajouter et à modifier ?**
> Sans paramètre dans l'URL (`form.php`), le formulaire est vide et enregistre un **nouvel** élément (INSERT).
> Avec un identifiant (`form.php?id=3`), le formulaire est pré-rempli et **met à jour** l'élément existant (UPDATE). Cela évite de dupliquer le code.

## 5. Base de données

**Nom de la base :** `gestion_etudiants`

### Schéma des relations

```
┌──────────────┐        ┌────────────────────────┐        ┌──────────────┐
│   filieres   │ 1    N │       etudiants        │ N    1 │   niveaux    │
├──────────────┤◄───────┤────────────────────────├───────►├──────────────┤
│ id (PK)      │        │ id (PK)                │        │ id (PK)      │
│ code (unique)│        │ matricule (unique)     │        │ code (unique)│
│ nom          │        │ nom                    │        │ libelle      │
│ description  │        │ prenom                 │        └──────────────┘
└──────────────┘        │ date_naissance         │
                        │ email (unique)         │
                        │ filiere_id (FK)        │
                        │ niveau_id (FK)         │
                        └────────────────────────┘
```

**Relations :**
- Une **filière** contient **plusieurs** étudiants ; un étudiant appartient à **une seule** filière (`etudiants.filiere_id → filieres.id`).
- Un **niveau** contient **plusieurs** étudiants ; un étudiant a **un seul** niveau (`etudiants.niveau_id → niveaux.id`).

### Description des tables

**Table `niveaux`**

| Colonne | Type | Contrainte |
|---|---|---|
| id | INT | Clé primaire, auto-incrément |
| code | VARCHAR(10) | Obligatoire, **unique** (L1, L2, L3) |
| libelle | VARCHAR(100) | Facultatif (Licence 1, ...) |

**Table `filieres`**

| Colonne | Type | Contrainte |
|---|---|---|
| id | INT | Clé primaire, auto-incrément |
| code | VARCHAR(20) | Obligatoire, **unique** |
| nom | VARCHAR(100) | Obligatoire |
| description | TEXT | Facultatif |

**Table `etudiants`**

| Colonne | Type | Contrainte |
|---|---|---|
| id | INT | Clé primaire, auto-incrément |
| matricule | VARCHAR(20) | Obligatoire, **unique** |
| nom | VARCHAR(50) | Obligatoire |
| prenom | VARCHAR(80) | Obligatoire |
| date_naissance | DATE | Obligatoire |
| email | VARCHAR(120) | Obligatoire, **unique** |
| filiere_id | INT | **Clé étrangère** → `filieres.id` |
| niveau_id | INT | **Clé étrangère** → `niveaux.id` |

Les clés étrangères utilisent `ON DELETE RESTRICT` : on ne peut pas supprimer une filière ou un niveau tant qu'un étudiant y est rattaché.

---

## 6. Installation avec XAMPP

### Étape 1 – Démarrer les services
Ouvre le **XAMPP Control Panel** et clique sur **Start** pour **Apache** et **MySQL**. Les deux doivent devenir **verts**.

### Étape 2 – Copier le projet
Copie le dossier `gestion_etudiants` dans :
```
C:\xampp\htdocs\
```
Tu dois obtenir `C:\xampp\htdocs\gestion_etudiants\index.php`.

### Étape 3 – Importer la base de données

**Option A : avec le shell XAMPP** (bouton **Shell** du Control Panel)
```
cd C:\xampp\htdocs\gestion_etudiants
mysql -u root < database.sql
```
Si `root` a un mot de passe : `mysql -u root -p < database.sql`.

Vérification :
```
mysql -u root -e "USE gestion_etudiants; SHOW TABLES; SELECT * FROM etudiants;"
```

**Option B : avec phpMyAdmin**
1. Ouvre `http://localhost/phpmyadmin`.
2. Clique sur l'onglet **Importer**.
3. Choisis le fichier `database.sql`.
4. Clique sur **Importer** en bas de la page.

### Étape 4 – Vérifier `config.php`
Par défaut :
```php
$host = 'localhost';
$base = 'gestion_etudiants';
$user = 'root';
$pass = '';
```
Ne modifie ces valeurs que si ton MySQL utilise un mot de passe ou un autre port (ex. `$host = 'localhost:3307';`).

## 7. Installation avec WampServer

1. Lance WampServer et attends que l'icône devienne **verte**.
2. Copie le dossier `gestion_etudiants` dans `C:\wamp64\www\`.
3. Ouvre `http://localhost/phpmyadmin` (utilisateur `root`, mot de passe vide).
4. Onglet **Importer** → choisis `database.sql` → **Importer**.
5. Ouvre `http://localhost/gestion_etudiants/`.

## 8. Lancer l'application

Dans ton navigateur, ouvre :
```
http://localhost/gestion_etudiants/
```
Tu dois voir le tableau de bord avec les compteurs. Les données de test fournies :

| Étudiant | Filière | Niveau |
|---|---|---|
| Mouhamed Diagne (UADB001) | D2A | L2 |
| Awa Ndiaye (UADB002) | RT | L1 |

## 9. Guide d'utilisation

### Ajouter
1. Ouvre la page de la table voulue (menu en haut : Étudiants, Filières ou Niveaux).
2. Clique sur **+ Ajouter**.
3. Remplis le formulaire (les champs avec `*` sont obligatoires) puis clique sur **Ajouter**.
4. Un message vert confirme l'enregistrement.

### Afficher
Les listes s'affichent dans un tableau. Pour les étudiants, utilise la **barre de recherche** pour filtrer par matricule, nom, prénom ou email, puis **Réinitialiser** pour tout revoir.

### Modifier
1. Clique sur **Modifier** sur la ligne concernée.
2. Change les valeurs dans le formulaire pré-rempli.
3. Clique sur **Enregistrer les modifications**.

### Supprimer
1. Clique sur **Supprimer** sur la ligne concernée.
2. Confirme dans la fenêtre qui s'ouvre.
3. Si la filière ou le niveau contient encore des étudiants, un message d'erreur explique pourquoi la suppression est refusée. Supprime ou réaffecte d'abord ces étudiants.

### Ordre conseillé pour une nouvelle installation vierge
Crée d'abord les **niveaux** et les **filières**, puis seulement les **étudiants** (un étudiant a besoin d'une filière et d'un niveau).

## 10. Explication du code

### `config.php`
- Crée la connexion `$pdo` à MySQL avec **PDO**.
- Active les exceptions (`ERRMODE_EXCEPTION`) pour intercepter les erreurs SQL.
- Démarre la session (utilisée pour les messages temporaires).
- Fournit deux fonctions :
  - `e($texte)` : échappe le texte avant affichage (protection XSS).
  - `flash($type, $message)` : mémorise un message affiché sur la page suivante.

### `includes/header.php` et `footer.php`
Inclus dans chaque page pour avoir le même menu et le même pied de page partout. La variable `$root` (`''` ou `'../'`) permet d'écrire des liens corrects depuis n'importe quel dossier.

### `liste.php` (Afficher)
Exécute un `SELECT` (avec `JOIN` pour les étudiants afin d'afficher le nom de la filière et le code du niveau), puis affiche les lignes dans un tableau HTML.

### `form.php` (Ajouter / Modifier)
1. Si `?id=` est présent, charge l'enregistrement existant.
2. Si le formulaire est soumis (POST), valide les champs.
3. Exécute `INSERT` (ajout) ou `UPDATE` (modification) avec une requête préparée.
4. Redirige vers la liste avec un message de succès.
5. En cas d'erreur (doublon, champ invalide), réaffiche le formulaire avec le message.

### `supprimer.php` (Supprimer)
Reçoit l'identifiant par **POST**, exécute un `DELETE`, puis redirige vers la liste. Intercepte l'erreur MySQL **1451** (contrainte de clé étrangère) pour afficher un message compréhensible.

## 11. Sécurité

| Risque | Protection mise en place |
|---|---|
| **Injection SQL** | Requêtes préparées PDO (`prepare` + `execute`) partout |
| **XSS** (injection de script) | Fonction `e()` (`htmlspecialchars`) sur tous les affichages |
| **Suppression accidentelle par lien** | La suppression se fait uniquement en **POST** avec confirmation |
| **Données invalides** | Validation côté serveur (en plus des attributs HTML `required`) |
| **Doublons** | Contraintes `UNIQUE` en base + messages d'erreur dédiés |
| **Incohérence des données** | Clés étrangères `ON DELETE RESTRICT` |

> ⚠️ Ce projet est un **TP en local** : il n'y a pas d'authentification. Avant toute mise en ligne, il faudrait ajouter un système de connexion, un jeton CSRF et un mot de passe MySQL robuste (pas de `root` sans mot de passe).

## 12. Dépannage

| Symptôme | Cause probable | Solution |
|---|---|---|
| `ERROR 2002 (HY000): Can't connect to MySQL server` | MySQL n'est pas démarré | Clique sur **Start** pour MySQL dans le Control Panel |
| MySQL reste rouge ou s'arrête | Port 3306 déjà utilisé (autre MySQL, Docker, WampServer) | `netstat -ano \| findstr :3306`, arrête l'autre service ou change le port dans `my.ini` |
| « Erreur de connexion à la base » dans le navigateur | Base non importée ou identifiants faux | Réimporte `database.sql`, vérifie `config.php` |
| Erreur 404 | Mauvais emplacement du dossier | Le dossier doit être dans `htdocs` (XAMPP) ou `www` (Wamp) |
| Le code PHP s'affiche au lieu de la page | Apache non démarré, ou fichier ouvert directement | Démarre Apache et passe par `http://localhost/...` |
| Pas de style (page blanche et brute) | Dossier `css` manquant ou mal placé | Vérifie `gestion_etudiants/css/style.css` |
| Dossier en double (`gestion_etudiants/gestion_etudiants`) | Décompression dans un sous-dossier | Déplace le contenu un niveau plus haut |
| « Ce matricule existe déjà » | Matricule déjà utilisé | Choisis un matricule unique |
| « Suppression impossible » | Des étudiants sont liés à la filière ou au niveau | Supprime ou réaffecte d'abord ces étudiants |
| Caractères accentués illisibles | Mauvais encodage | Les fichiers sont en UTF-8 et la connexion en `utf8mb4` : réimporte `database.sql` |

## 13. Améliorations possibles

- Système d'authentification (administrateur / utilisateur).
- Pagination des listes.
- Export des étudiants en PDF ou Excel.
- Ajout de photos d'étudiants.
- Protection CSRF sur les formulaires.
- Tri des colonnes en cliquant sur les en-têtes.

---

**Réalisé dans le cadre du TP : Développement d'une application web de gestion des étudiants.**
