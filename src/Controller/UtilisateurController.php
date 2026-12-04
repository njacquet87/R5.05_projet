<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Form\UtilisateurType;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/utilisateur')]
final class UtilisateurController extends AbstractController
{
    public function __construct(private readonly LoggerInterface $logger)
    {
    }

    #[Route(name: 'app_utilisateur_index', methods: ['GET'])]
    public function index(UtilisateurRepository $utilisateurRepository): Response
    {
        $this->logger->info('Consultation de la liste des utilisateurs');

        return $this->render('utilisateur/index.html.twig', [
            'utilisateurs' => $utilisateurRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_utilisateur_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $this->logger->info('Accès à la création d’un utilisateur');
        $utilisateur = new Utilisateur();
        $utilisateur->setCreatedAt(new \DateTimeImmutable());
        $utilisateur->setUpdatedAt(new \DateTimeImmutable());
        $form = $this->createForm(UtilisateurType::class, $utilisateur);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $imageFile = $form->get('imageProfil')->getData();

            if ($imageFile instanceof UploadedFile) {
                try {
                    $utilisateur->setImageProfil($this->uploadProfileImage($imageFile));
                } catch (FileException $exception) {
                    $this->logger->error('Échec de l’upload de l’image de profil', ['exception' => $exception]);
                    $this->addFlash('danger', 'Erreur lors de l\'upload de l\'image : ' . $exception->getMessage());

                    return $this->render('utilisateur/new.html.twig', [
                        'utilisateur' => $utilisateur,
                        'form' => $form,
                    ]);
                }
            }

            try {
                $entityManager->persist($utilisateur);
                $entityManager->flush();
                $this->logger->info('Création d’un utilisateur', ['id' => $utilisateur->getId()]);

                return $this->redirectToRoute('app_utilisateur_index', [], Response::HTTP_SEE_OTHER);
            } catch (\Throwable $exception) {
                $this->logger->error('Erreur lors de la création d’un utilisateur', ['exception' => $exception]);
                $this->addFlash('danger', 'Erreur lors de la création de l\'utilisateur.');
            }
        }

        return $this->render('utilisateur/new.html.twig', [
            'utilisateur' => $utilisateur,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_utilisateur_show', methods: ['GET'])]
    public function show(Utilisateur $utilisateur): Response
    {
        $this->logger->info('Consultation d’un utilisateur', ['id' => $utilisateur->getId()]);

        return $this->render('utilisateur/show.html.twig', [
            'utilisateur' => $utilisateur,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_utilisateur_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Utilisateur $utilisateur, EntityManagerInterface $entityManager): Response
    {
        $this->logger->info('Accès à la modification d’un utilisateur', ['id' => $utilisateur->getId()]);
        $form = $this->createForm(UtilisateurType::class, $utilisateur);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $imageFile = $form->get('imageProfil')->getData();

            if ($imageFile instanceof UploadedFile) {
                try {
                    $utilisateur->setImageProfil($this->uploadProfileImage($imageFile));
                } catch (FileException $exception) {
                    $this->logger->error('Échec de l’upload de l’image de profil', [
                        'id' => $utilisateur->getId(),
                        'exception' => $exception,
                    ]);
                    $this->addFlash('danger', 'Erreur lors de l\'upload de l\'image : ' . $exception->getMessage());

                    return $this->render('utilisateur/edit.html.twig', [
                        'utilisateur' => $utilisateur,
                        'form' => $form,
                    ]);
                }
            }

            try {
                $utilisateur->setUpdatedAt(new \DateTimeImmutable());
                $entityManager->flush();
                $this->logger->info('Modification d’un utilisateur', ['id' => $utilisateur->getId()]);

                return $this->redirectToRoute('app_utilisateur_index', [], Response::HTTP_SEE_OTHER);
            } catch (\Throwable $exception) {
                $this->logger->error('Erreur lors de la modification d’un utilisateur', [
                    'id' => $utilisateur->getId(),
                    'exception' => $exception,
                ]);
                $this->addFlash('danger', 'Erreur lors de la modification de l\'utilisateur.');
            }
        }

        return $this->render('utilisateur/edit.html.twig', [
            'utilisateur' => $utilisateur,
            'form' => $form,
        ]);
    }

    private function uploadProfileImage(UploadedFile $imageFile): string
    {
        $filename = bin2hex(random_bytes(16)) . '.' . ($imageFile->guessExtension() ?? 'bin');
        $imageFile->move($this->getParameter('images_directory'), $filename);

        return $filename;
    }

    #[Route('/{id}', name: 'app_utilisateur_delete', methods: ['POST'])]
    public function delete(Request $request, Utilisateur $utilisateur, EntityManagerInterface $entityManager): Response
    {
        $utilisateurId = $utilisateur->getId();
        if (!$this->isCsrfTokenValid('delete'.$utilisateurId, $request->getPayload()->getString('_token'))) {
            $this->logger->warning('Échec de suppression d’un utilisateur : jeton CSRF invalide', ['id' => $utilisateurId]);
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        try {
            $entityManager->remove($utilisateur);
            $entityManager->flush();
            $this->logger->info('Suppression d’un utilisateur', ['id' => $utilisateurId]);
        } catch (\Throwable $exception) {
            $this->logger->error('Erreur lors de la suppression d’un utilisateur', ['id' => $utilisateurId, 'exception' => $exception]);
            $this->addFlash('danger', 'Impossible de supprimer cet utilisateur (il possède peut-être une collection).');
        }

        return $this->redirectToRoute('app_utilisateur_index', [], Response::HTTP_SEE_OTHER);
    }
}
