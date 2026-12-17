# Watson avec Symfony 7.4

Groupe 3, UE L313. Alaa Elhussein, Joshua Nogueira De Barros et Anistratenco Serghei.

## Installation locale

PHP 8.3 ou 8.4 avec pdo_sqlite, Composer et Symfony CLI. Les outils de test du projet demandent PHP 8.3 au minimum.

```sh
git clone https://github.com/alaaelhussein/UEL313-Groupe3-S4.git
cd UEL313-Groupe3-S4
symfony composer install
symfony console doctrine:migrations:migrate
```

Dans le fichier local `.env.local`, définir `WATSON_ADMIN_PASSWORD` avec un mot de passe de votre choix. Ce fichier reste hors de Git.

Sur une **base de démonstration vide** uniquement, charger les exemples. La commande efface les données existantes.

```sh
symfony console doctrine:fixtures:load
symfony server:start
```

## Vérification

- Ouvrir l’adresse indiquée par Symfony. La liste présente 12 liens et 10 mots-clés.
- Ouvrir `/admin/link` et se connecter avec `admin@watson.local` et le mot de passe local.
- Ajouter un lien, cocher deux mots-clés et vérifier sa fiche publique. Modifier puis supprimer le lien.
- Dans `/admin/user`, créer un compte sans rôle administrateur. Après reconnexion avec ce compte, `/admin` doit répondre 403.

Le groupe a adapté les exemples du guide NS4 pour la gestion des comptes et les vues Bootstrap. [Sécurité Symfony](https://symfony.com/doc/7.4/security.html) et [fixtures Doctrine](https://symfony.com/bundles/DoctrineFixturesBundle/current/index.html).

