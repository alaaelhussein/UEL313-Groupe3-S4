<?php

namespace App\DataFixtures;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use App\Entity\Link;
use App\Entity\Tag;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $hasher,
        #[Autowire('%env(WATSON_ADMIN_PASSWORD)%')] private string $password
    )
    {
    }

    public function load(ObjectManager $manager): void
    {
        $tags = [];
        foreach (['php', 'symfony', 'silex', 'twig', 'doctrine', 'bootstrap', 'git', 'docker', 'sql', 'documentation'] as $name) {
            $tag = (new Tag())->setName($name);
            $manager->persist($tag);
            $tags[$name] = $tag;
        }

        $links = [
            ['Documentation Symfony 7.4', 'https://symfony.com/doc/7.4/index.html', 'La documentation officielle de la version LTS de Symfony.', ['symfony', 'documentation']],
            ['Installer Symfony', 'https://symfony.com/doc/7.4/setup.html', 'Prérequis, Symfony CLI et création d\'un projet avec --webapp.', ['symfony', 'php']],
            ['Doctrine ORM et Symfony', 'https://symfony.com/doc/7.4/doctrine.html', 'Entités, migrations et dépôts (repositories) avec Doctrine.', ['symfony', 'doctrine', 'sql']],
            ['Formulaires Symfony', 'https://symfony.com/doc/7.4/forms.html', 'Créer, afficher et valider des formulaires.', ['symfony']],
            ['Sécurité Symfony', 'https://symfony.com/doc/7.4/security.html', 'Utilisateurs, authentification, pare-feu et rôles.', ['symfony']],
            ['Documentation Twig', 'https://twig.symfony.com/doc/3.x/', 'Le moteur de templates utilisé par Silex et Symfony.', ['twig', 'documentation']],
            ['Silex (archive)', 'https://github.com/silexphp/Silex', 'Le micro-framework utilisé par Watson, abandonné en 2018.', ['silex', 'php']],
            ['Bootstrap 5', 'https://getbootstrap.com/docs/5.3/getting-started/introduction/', 'Framework CSS pour une mise en page rapide et responsive.', ['bootstrap']],
            ['Pro Git (livre)', 'https://git-scm.com/book/fr/v2', 'Le livre de référence sur Git, en français.', ['git', 'documentation']],
            ['Docker Desktop', 'https://docs.docker.com/desktop/', 'Installer et utiliser Docker sur Windows et macOS.', ['docker']],
            ['PHP : le manuel', 'https://www.php.net/manual/fr/', 'Le manuel officiel de PHP.', ['php', 'documentation']],
            ['SQLite', 'https://www.sqlite.org/docs.html', 'Base de données légère stockée dans un simple fichier.', ['sql']],
        ];

        foreach ($links as [$title, $url, $description, $tagNames]) {
            $link = (new Link())->setTitle($title)->setUrl($url)->setDescription($description);
            foreach ($tagNames as $name) {
                $link->addTag($tags[$name]);
            }
            $manager->persist($link);
        }

        $admin = (new User())->setEmail('admin@watson.local')->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->hasher->hashPassword($admin, $this->password));
        $manager->persist($admin);

        $manager->flush();
    }
}
