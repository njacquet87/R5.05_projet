<?php

namespace App\Controller;

use App\Entity\JeuVideo;
use App\Form\JeuVideoType;
use App\Repository\JeuVideoRepository;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\SluggerInterface;

#[Route('/jeu_video')]
final class JeuVideoController extends AbstractController
{
    public function __construct(private readonly LoggerInterface $logger)
    {
    }

    #[Route(name: 'app_jeu_video_index', methods: ['GET'])]
    public function index(JeuVideoRepository $jeuVideoRepository): Response
    {
        $this->logger->info('Consultation de la liste des jeux vidéo');

        return $this->render('jeu_video/index.html.twig', [
            'jeu_videos' => $jeuVideoRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_jeu_video_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response
    {
        $this->logger->info('Accès à la création d’un jeu vidéo');
        $jeuVideo = new JeuVideo();
        $jeuVideo->setCreatedAt(new \DateTimeImmutable());
        $jeuVideo->setUpdatedAt(new \DateTimeImmutable());
        $form = $this->createForm(JeuVideoType::class, $jeuVideo);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var UploadedFile $imageFile */
            $imageFile = $form->get('image')->getData();

            if ($imageFile instanceof UploadedFile) {
                $originalFilename = pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);

                $newFilename = $safeFilename . '-' . uniqid() . '.' . ($imageFile->guessExtension() ?? 'bin');

                try {
                    $imageFile->move(
                        $this->getParameter('images_directory'),
                        $newFilename
                    );
                    $jeuVideo->setImageUrl($newFilename);
                } catch (FileException $e) {
                    $this->logger->error('Échec de l’upload de l’image du jeu vidéo', ['exception' => $e]);
                    $this->addFlash('danger', 'Erreur lors de l\'upload de l\'image : ' . $e->getMessage());
                }
            }

            try {
                $entityManager->persist($jeuVideo);
                $entityManager->flush();
                $this->logger->info('Création d’un jeu vidéo', ['id' => $jeuVideo->getId()]);

                return $this->redirectToRoute('app_jeu_video_index', [], Response::HTTP_SEE_OTHER);
            } catch (\Throwable $e) {
                $this->logger->error('Erreur lors de la création d’un jeu vidéo', ['exception' => $e]);
                $this->addFlash('danger', 'Erreur lors de la création du jeu vidéo.');
            }
        }

        return $this->render('jeu_video/new.html.twig', [
            'jeu_video' => $jeuVideo,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_jeu_video_show', methods: ['GET'])]
    public function show(JeuVideo $jeuVideo): Response
    {
        $this->logger->info('Consultation d’un jeu vidéo', ['id' => $jeuVideo->getId()]);

        return $this->render('jeu_video/show.html.twig', [
            'jeu_video' => $jeuVideo,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_jeu_video_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, JeuVideo $jeuVideo, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response
    {
        $this->logger->info('Accès à la modification d’un jeu vidéo', ['id' => $jeuVideo->getId()]);
        $form = $this->createForm(JeuVideoType::class, $jeuVideo);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var UploadedFile $imageFile */
            $imageFile = $form->get('image')->getData();

            if ($imageFile instanceof UploadedFile) {
                $originalFilename = pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);

                $newFilename = $safeFilename . '-' . uniqid() . '.' . ($imageFile->guessExtension() ?? 'bin');

                try {
                    $imageFile->move(
                        $this->getParameter('images_directory'),
                        $newFilename
                    );
                    $jeuVideo->setImageUrl($newFilename);
                } catch (FileException $e) {
                    $this->logger->error('Échec de l’upload de l’image du jeu vidéo', [
                        'id' => $jeuVideo->getId(),
                        'exception' => $e,
                    ]);
                    $this->addFlash('danger', 'Erreur lors de l\'upload de l\'image : ' . $e->getMessage());
                }
            }

            try {
                $jeuVideo->setUpdatedAt(new \DateTimeImmutable());
                $entityManager->flush();
                $this->logger->info('Modification d’un jeu vidéo', ['id' => $jeuVideo->getId()]);

                return $this->redirectToRoute('app_jeu_video_index', [], Response::HTTP_SEE_OTHER);
            } catch (\Throwable $e) {
                $this->logger->error('Erreur lors de la modification d’un jeu vidéo', ['id' => $jeuVideo->getId(), 'exception' => $e]);
                $this->addFlash('danger', 'Erreur lors de la modification du jeu vidéo.');
            }
        }

        return $this->render('jeu_video/edit.html.twig', [
            'jeu_video' => $jeuVideo,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_jeu_video_delete', methods: ['POST'])]
    public function delete(Request $request, JeuVideo $jeuVideo, EntityManagerInterface $entityManager): Response
    {
        $jeuVideoId = $jeuVideo->getId();
        if (!$this->isCsrfTokenValid('delete'.$jeuVideoId, $request->getPayload()->getString('_token'))) {
            $this->logger->warning('Échec de suppression d’un jeu vidéo : jeton CSRF invalide', ['id' => $jeuVideoId]);
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        try {
            $entityManager->remove($jeuVideo);
            $entityManager->flush();
            $this->logger->info('Suppression d’un jeu vidéo', ['id' => $jeuVideoId]);
        } catch (\Throwable $e) {
            $this->logger->error('Erreur lors de la suppression d’un jeu vidéo', ['id' => $jeuVideoId, 'exception' => $e]);
            $this->addFlash('danger', 'Erreur lors de la suppression du jeu vidéo.');
        }

        return $this->redirectToRoute('app_jeu_video_index', [], Response::HTTP_SEE_OTHER);
    }
}
