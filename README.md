# Développement d'une application Web de consultation des catégories et genres de jeux

## Auteurs

* **Seghir Ayoub** (segh0010)
* **Deutsche Sacha** (deut0005)

## Professeur
* **MR ARGANINI** (argani01)

---

## Sommaire

1. [Présentation du projet](#1-présentation-du-projet)
2. [Lancement du projet](#2-lancement-du-projet)
3. [Fonctionnalités principales](#3-fonctionnalités-principales)
4. [Interface et design](#4-interface-et-design)
5. [Structure du code](#5-structure-du-code)
6. [Style de codage et tests](#6-style-de-codage-et-tests)
7. [Difficultés rencontrées](#7-difficultés-rencontrées)

---

## 1. Présentation du projet

Ce projet avait pour objectif de développer une **application web** permettant de consulter des jeux vidéo selon leurs **genres** et **catégories**.
L'application se connecte à une base de données et affiche les différentes informations concernant les jeux.
Chaque catégorie ou genre permet d'accéder à la liste de jeux qui lui correspond.
On peut ensuite consulter la fiche complète d’un jeu.

---

## 2. Lancement du projet

### Cloner le dépôt

```shell
git clone https://iut-info.univ-reims.fr/gitlab/deut0005/sae2-01.git
```

### Installer les dépendances

Installer Composer (si ce n’est pas déjà fait), puis :

```shell
composer init
```

### Créer les scripts de lancement

Créer un dossier `bin/` à la racine, puis :

#### Sous **Linux**, créer le fichier `run-server.sh` :

```shell
APP_DIR="$PWD" php -d display_errors -d auto_prepend_file="$PWD/vendor/autoload.php" -S localhost:8080 -t public/
```

#### Sous **Windows**, créer `run-server.bat` :

```shell
set APP_DIR=%cd%
php -d display_errors -d auto_prepend_file="%cd%\vendor\autoload.php" -S localhost:8000 -t public/
```

### Lancer le projet

* Sous **Linux** :

```shell
composer start:linux
```

* Sous **Windows** :

```shell
composer start:windows
```

---

## 3. Fonctionnalités principales

* **Page d’accueil** : liste tous les genres et catégories présents dans la base.

* **Navigation** : chaque genre ou catégorie est cliquable et renvoie à une liste de jeux.

* **Tri des jeux** : par **nom** ou **année de sortie**.

* **Fiche jeu complète** : affiche :

    * nom
    * description
    * prix
    * date de sortie
    * développeur
    * genres et catégories (cliquables)
    * note Metacritic
    * systèmes d'exploitation disponibles

* **Ajout, édition et suppression de jeux** :

    * Les boutons sont visibles via des icônes (fournies par le site fourni lui même par Mr. Cutrona).
    * Bouton **ajout** (formulaire vide).
    * Bouton **édition** (formulaire pré-rempli).
    * Bouton **suppression** avec **confirmation** avant action.

---

## 4. Interface et design

* Le style visuel s’inspire de **Steam** (fond sombre, couleurs bleutées).
* **CSS** pensé **mobile first** avec **Flexbox** et **media queries**.
* Les boutons sont animés pour améliorer l’ergonomie.
* L’interface s’adapte correctement aux écrans de différentes tailles.
* Icônes présentes sur toutes les pages : **Accueil** et **Ajouter un jeu** (accessibles à tout moment).

---

## 5. Structure du code

* Utilisation des classes :

    * **Entity** pour représenter une ligne d’une table.
    * **Collection** pour les ensembles d’entités.
    * **Form** pour gérer les formulaires.
* Utilisation des classes fournies :

    * `MyPDO`
    * `WebPage` / `AppWebPage`
* Tous les noms de fichiers, classes, variables, etc. sont en anglais/francais.
* L’architecture suit celle des TP.

---

## 6. Style de codage et tests

Nous avons respecté les normes **PSR-12** en utilisant **PHP CS Fixer**.

### Vérifier les erreurs :

```shell
composer run-script test:cs
```

### Voir les différences :

```shell
php vendor/bin/php-cs-fixer fix --dry-run
```

### Corriger automatiquement :

```shell
composer run-script fix:cs
```

---

## 7. Difficultés rencontrées

* Le **temps** a été notre principal ennemi : seulement **3,5 jours** de développement, avec des examens et soutenances en parallèle.
* Nous avons travaillé **ensemble en continu**, ce qui nous a permis d’éviter les conflits Git.
* Le plus gros défi technique a été de rendre toutes les pages **réactives** et bien organisées tout en respectant la structure demandée.
* L’ajout de la **confirmation de suppression** et la gestion des boutons ont nécessité du soin.

---

    Nous avons fait de notre mieux pour rendre le projet propre, cohérent, fonctionnel, et agréable à utiliser, tout en respectant les consignes données.


Ayoub SEGHIR
Sacha DEUTSCHE