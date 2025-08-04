<?php

namespace App\Controller;

use App\Entity\Reaction;
use App\Form\ReactionType;
use App\Repository\ArticleRepository;
use App\Repository\ReactionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/reaction')]
final class ReactionController extends AbstractController
{
    #[Route(name: 'app_reaction_index', methods: ['GET'])]
    public function index(ReactionRepository $reactionRepository): Response
    {
        return $this->render('reaction/index.html.twig', [
            'reactions' => $reactionRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_reaction_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $reaction = new Reaction();
        $form = $this->createForm(ReactionType::class, $reaction);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($reaction);
            $entityManager->flush();

            return $this->redirectToRoute('app_reaction_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('reaction/new.html.twig', [
            'reaction' => $reaction,
            'form' => $form,
        ]);
    }
    #[Route('/{id}/like', name:'app_reaction_like', methods: ['GET'])]
    public function like(ReactionRepository $reactionRepository, int $id, EntityManagerInterface $entityManager, ArticleRepository $articleRepository): Response{
        $article = $articleRepository->find($id);
        $reaction = $reactionRepository->findBy(['article' => $article, 'auteur' => $this->getUser()]);
        if (count($reaction) === 0) {
            $react = new Reaction();
            $react->setReaction(true);
            $react->setArticle($article);
            $react->setAuteur($this->getUser());
            $entityManager->persist($react);
            $entityManager->flush();
        } else {
            $react = $reaction[0];
            if ($react->isReaction() === false) {
                $react->setReaction(true);
                $entityManager->persist($react);
                $entityManager->flush();
            } else {
                return $this->render('index/index.html.twig', [
                    'message' => 'You have already liked this reaction.',
                ]);
            }
        }
        // return $this->render('index/index.html.twig', [
        //     'message' => 'Reaction liked successfully!',
        //     'articles'=>$articleRepository->findAll()
        // ]);
        return $this->redirectToRoute('app_index', [
        ], Response::HTTP_SEE_OTHER);
    }
    #[Route('/{id}/dislike', name:'app_reaction_dislike', methods: ['GET'])]
    public function dislike(ReactionRepository $reactionRepository, int $id, EntityManagerInterface $entityManager, ArticleRepository $articleRepository): Response{
        $article = $articleRepository->find($id);
        $reaction = $reactionRepository->findBy(['article' => $article, 'auteur' => $this->getUser()]);
        if (count($reaction) === 0) {
            $react = new Reaction();
            $react->setReaction(false);
            $react->setArticle($article);
            $react->setAuteur($this->getUser());
            $entityManager->persist($react);
            $entityManager->flush();
        } else {
            $react = $reaction[0];
            if ($react->isReaction() === true) {
                $react->setReaction(false);
                $entityManager->persist($react);
                $entityManager->flush();
            } else {
                return $this->render('index/index.html.twig', [
                    'message' => 'You have already liked this reaction.',
                ]);
            }
        }
        return $this->redirectToRoute('app_index', [
        ], Response::HTTP_SEE_OTHER);
    }


    #[Route('/{id}/remove-reaction', name: 'app_reaction_remove', methods: ['GET'])]
    public function removeReaction(ReactionRepository $reactionRepository, int $id, EntityManagerInterface $entityManager, ArticleRepository $articleRepository): Response
    {
        $reaction = $reactionRepository->find($id);
        if ($reaction) {
            $entityManager->remove($reaction);
            $entityManager->flush();
            // return $this->redirectToRoute('app_reaction_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->redirectToRoute('app_index', [
        ], Response::HTTP_SEE_OTHER);
    }


    #[Route('/{id}', name: 'app_reaction_show', methods: ['GET'])]
    public function show(Reaction $reaction): Response
    {
        return $this->render('reaction/show.html.twig', [
            'reaction' => $reaction,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_reaction_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Reaction $reaction, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ReactionType::class, $reaction);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_reaction_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('reaction/edit.html.twig', [
            'reaction' => $reaction,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_reaction_delete', methods: ['POST'])]
    public function delete(Request $request, Reaction $reaction, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$reaction->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($reaction);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_reaction_index', [], Response::HTTP_SEE_OTHER);
    }
}
