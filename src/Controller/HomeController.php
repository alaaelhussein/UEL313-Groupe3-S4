<?php

namespace App\Controller;

use App\Entity\Link;
use App\Entity\Tag;
use App\Repository\LinkRepository;
use App\Repository\TagRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/admin', name: 'app_admin', methods: ['GET'])]
    public function admin(): Response
    {
        return $this->redirectToRoute('app_link_index');
    }

    #[Route('/', name: 'app_home', methods: ['GET'])]
    public function index(LinkRepository $links, TagRepository $tags): Response
    {
        return $this->render('home/index.html.twig', [
            'links' => $links->findBy([], ['id' => 'DESC']),
            'tags' => $tags->findBy([], ['name' => 'ASC']),
        ]);
    }

    #[Route('/lien/{id}', name: 'app_home_link', methods: ['GET'])]
    public function link(Link $link): Response
    {
        return $this->render('home/link.html.twig', ['link' => $link]);
    }

    #[Route('/mot-cle/{id}', name: 'app_home_tag', methods: ['GET'])]
    public function tag(Tag $tag, TagRepository $tags): Response
    {
        return $this->render('home/index.html.twig', [
            'links' => $tag->getLinks(),
            'tags' => $tags->findBy([], ['name' => 'ASC']),
            'currentTag' => $tag,
        ]);
    }
}
