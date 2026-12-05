<?php

namespace App\Controller;

use App\Entity\Genre;
use App\Form\GenreType;
use App\Repository\GenreRepository;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/genre')]
final class GenreController extends AbstractController
{
    public function __construct(private readonly LoggerInterface $logger)
    {
    }

    #[Route(name: 'app_genre_index', methods: ['GET'])]
    public function index(GenreRepository $genreRepository): Response
    {
        $this->logger->info('Consultation de la liste des genres');

        return $this->render('genre/index.html.twig', [
            'genres' => $genreRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_genre_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $this->logger->info('Accès à la création d’un genre');
        $genre = new Genre();
        $genre->setCreatedAt(new \DateTimeImmutable());
        $genre->setUpdatedAt(new \DateTimeImmutable());
        $form = $this->createForm(GenreType::class, $genre);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $entityManager->persist($genre);
                $entityManager->flush();
                $this->logger->info('Création d’un genre', ['id' => $genre->getId()]);

                return $this->redirectToRoute('app_genre_index', [], Response::HTTP_SEE_OTHER);
            } catch (\Throwable $e) {
                $this->logger->error('Erreur lors de la création d’un genre', ['exception' => $e]);
                $this->addFlash('danger', 'Erreur lors de la création du genre.');
            }
        }

        return $this->render('genre/new.html.twig', [
            'genre' => $genre,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_genre_show', methods: ['GET'])]
    public function show(Genre $genre): Response
    {
        $this->logger->info('Consultation d’un genre', ['id' => $genre->getId()]);

        return $this->render('genre/show.html.twig', [
            'genre' => $genre,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_genre_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Genre $genre, EntityManagerInterface $entityManager): Response
    {
        $this->logger->info('Accès à la modification d’un genre', ['id' => $genre->getId()]);
        $form = $this->createForm(GenreType::class, $genre);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $entityManager->flush();
                $this->logger->info('Modification d’un genre', ['id' => $genre->getId()]);

                return $this->redirectToRoute('app_genre_index', [], Response::HTTP_SEE_OTHER);
            } catch (\Throwable $e) {
                $this->logger->error('Erreur lors de la modification d’un genre', ['id' => $genre->getId(), 'exception' => $e]);
                $this->addFlash('danger', 'Erreur lors de la modification du genre.');
            }
        }

        return $this->render('genre/edit.html.twig', [
            'genre' => $genre,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_genre_delete', methods: ['POST'])]
    public function delete(Request $request, Genre $genre, EntityManagerInterface $entityManager): Response
    {
        $genreId = $genre->getId();
        if (!$this->isCsrfTokenValid('delete'.$genreId, $request->getPayload()->getString('_token'))) {
            $this->logger->warning('Échec de suppression d’un genre : jeton CSRF invalide', ['id' => $genreId]);
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        try {
            $entityManager->remove($genre);
            $entityManager->flush();
            $this->logger->info('Suppression d’un genre', ['id' => $genreId]);
        } catch (\Throwable $e) {
            $this->logger->error('Erreur lors de la suppression d’un genre', ['id' => $genreId, 'exception' => $e]);
            $this->addFlash('danger', 'Impossible de supprimer ce genre (il est peut-être lié à des jeux vidéo).');
        }

        return $this->redirectToRoute('app_genre_index', [], Response::HTTP_SEE_OTHER);
    }
}
