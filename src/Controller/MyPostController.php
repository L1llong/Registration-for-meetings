<?php

namespace App\Controller;

use App\Entity\MyPost;
use App\Form\MyPostType;
use App\Repository\MyPostRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/my/post')]
class MyPostController extends AbstractController
{
    #[Route('/', name: 'app_my_post_index', methods: ['GET'])]
    public function index(MyPostRepository $myPostRepository): Response
    {
        return $this->render('my_post/index.html.twig', [
            'my_posts' => $myPostRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_my_post_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $myPost = new MyPost();
        $form = $this->createForm(MyPostType::class, $myPost);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($myPost);
            $entityManager->flush();

            return $this->redirectToRoute('app_my_post_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('my_post/new.html.twig', [
            'my_post' => $myPost,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_my_post_show', methods: ['GET'])]
    public function show(MyPost $myPost): Response
    {
        return $this->render('my_post/show.html.twig', [
            'my_post' => $myPost,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_my_post_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, MyPost $myPost, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(MyPostType::class, $myPost);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_my_post_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('my_post/edit.html.twig', [
            'my_post' => $myPost,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_my_post_delete', methods: ['POST'])]
    public function delete(Request $request, MyPost $myPost, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$myPost->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($myPost);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_my_post_index', [], Response::HTTP_SEE_OTHER);
    }
}
