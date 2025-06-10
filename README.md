# Développement d'une application Web de consultation des catégories et genres de jeux

## Auteurs
Seghir Ayoub (segh0010)  
Deutsche Sacha (deut0005)

## Serveur Web Local

Entrer la commande pour lancer le serveur :
```shell
composer start:linux
```
ou pour le lancer sur windows :
```shell
composer start:windows
```
## Style de Codage

Pour vérifier la validité d'un fichier, PHP CS Fixer est utilisé.

La commande suivante affiche les fichiers réparables :
```shell
composer run-script test:cs
```

Celle-ci permet de constater les différences entre l'original et la correction :
```shell
php vendor/bin/php-cs-fixer fix --dry-run
```

Enfin la modification se fait avec la commande :
```shell
composer run-script fix:cs
```