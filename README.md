# WP Theme Generator

## Objectif

Sur la base d'un fichier JSON fourni par Figma, par module que contient le JSON (module dev par Matt et exporté en JSON pour l'exporté), générer les carbon fields et les pages/templates. A l'heure actuelle, je n'ai pas ce JSON. Par manque d'infos nécessaire, ce système a été pensé en ignorant le JSON et en partant sur un kitstart de l'agence pour générer un thème exploitable.

### Mon opinion

Je pense qu'il faudra plutôt se concentrer sur un theme par défaut qu'on personnaliserait pour le besoin des clients (évidemment, la personnalisation se fera après la génération d'un thème). Une fois qu'on aurait un thème par défault, je pourrais ensuite générer un thème sur la base des fichiers que j'aurais avec leur style. L'idée que j'ai en tête est de prendre une structure d'un thème WP et d'ajouter (factuellement, écrire) dans ce thème les différents modules qu'on aurait besoin pour le projet. Pour faire simple, se basé sur un JSON pour générer le thème n'est peut être pas une bonne idée et nécessecite un mode de fonctionnement qui serait plutôt volatile. Si d'un projet à un projet les modules seront toujours les mêmes et seul l'organisation des modules et les styles vont différés dans ce cas autant mieux tout centralisé dans un générateur de thème !

#### Process

Mettre à jour disposition un form contenant tous les modules qu'on thème possèderait (évidement, la liste est statique, il faudra donc la mettre à jour manuellement si on en ajoute des nouveaux).
Les modules pourront être présenter sous formes d'options ou de radiobox et dans le backend, récupérer les options sélectionnées et écrire les modules / styles dans le thème en respectant bien la structure du thème et de la méthode de travaille de Creano
Tous les modules a intégrés seront soit physiquement stockés dans le projet soit les codes seront stockés dans des fichiers type Manager que je récupérais dans mon système de génération du thème.

## Installation

Lors de l'installation de symfony, le package `AssetMapper` (c'est l'équivalent de `webpack-encore`) est automatiquement installé. Pour le désinstaller de symfony :
```bash
composer remove symfony/asset-mapper
```

Pour installer le package webpack-encore:
```bash
composer require symfony/webpack-encore-bundle
```

Pour installer les différents package nécessaire à l'utilisation de React:
```bash
npm install sass sass-loader react react-dom react-router-dom axios prop-types @babel/preset-react
```

## Base de données

Si la base de données n'est pas créer
```bash
symfony console doctrine:database:create
```

Ensuite, une fois la BDD créer, il faut maintenant générer les migrations s'il ne sont pas déjà générer. Par défault, les fichiers de migrations sont stockés dans le répertoire migrations à la racine du projet Symfony.
```bash
symfony console m:migration
```

Une fois les fichiers de migration générer, il faut les executer. Pour faire cela, il faut aller à la racine du projet Symfony, puis executer la commande suivante :
```bash
symfony console doctrine:migration:migrate
```

Importer une base de données lourdes
```bash
mysql -u username -p database_name < file.sql
```

## Authentification

Symfony bundle:
```bash
composer require lexik/jwt-authentication-bundle
```

Une fois que la dépendance a été ajouté, il faudra maintenant générer une clé. Cette clé sera ensuite utilisé pour générer les token qui seront envoyer aux utilisateurs de la plateforme. Voici la commande pour générer ces clés :
```bash
php bin/console lexik:jwt:generate-keypair
```

Une fois la commande ci-dessus lancée, elle va créer un sous-dossier jwt dans le dossier config. Dans ce sous-dossier, on aura 2 fichiers, ces 2 fichiers sont les clés privés et publics qui seront utlisé dans les actions de génération du token. A ce niveau, on a rien de plus.

Il faudra maintenant configurer le fichier packages/security.yaml. Je recommande d'utiliser la doc de symfony pour configurer la connexion par token ou de regarder la configuration dans mes autres projets utilisant cette méthode de connexion

## Commandes utiles

Voici ci-joint les commandes qui débloque quand le besoin ce présente

### Github

Dans le cas où une commande a été déjà `commit` par erreur, voici des commandes à utiliser en fonction de la situation rencontrée.

IF you have NOT pushed your changes to remote
```bash
git reset HEAD~1
```
ELSE you have pushed your changes to remote
```bash
git revert HEAD
```

Dans un contexte où un repo GIT aurait été créer mais qu'elle contiendrait déjà des fichiers, voici la commande a éxecuter :
```bash
git pull --allow-unrelated-histories
```

### Générer un mot de passe hashé

```bash
symfony console security:hash-password
```

### Commandes internes

Pour importer les données de vehicle d'une API, veuillez utiliser la commande suivante :
```bash
php -d memory_limit=-1 bin/console app:import-vehicules
```

Étant donnée que l'importer est beaucoup trop lourd, j'ai utiliser l'attribut `memory_limit=-1` pour ne pas limiter la mémoire PHP et continuer l'import jusqu'à la fin.

## Issues

J'ai rencontré des erreurs au niveau de mes requêtes SQL (notamment, avec l'historique des tarifs des carburant) qui incluait un GROUP BY et qui devait prendre la dernière valeur. J'étais l'imité dûe à une configuration interne de SQL. Pour débloquer la situation, il fallait exécuter cette requête suivante pour modifier la configuration global :
```sql
SET GLOBAL sql_mode = 'NO_ENGINE_SUBSTITUTION';
```

Voici la configuration d'origine :
```sql
SET GLOBAL sql_mode = 'ONLY_FULL_GROUP_BY';
```
