<?php

namespace App\Controller;

use App\Repository\ArticleRepository;
use App\Repository\CommentaireRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class IndexController extends AbstractController
{
    #[Route('/', name: 'app_index')]
    public function index(ArticleRepository $articleRepository, CommentaireRepository $commentaireRepository): Response
    {  
        $articles = $articleRepository->findAll();
        return $this->render('index/index.html.twig', [
            'articles'=>$articles
        ]);
    }
}
