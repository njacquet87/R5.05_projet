<?php

namespace App\Controller;

use App\Entity\Editeur;
use App\Form\EditeurType;
use App\Repository\EditeurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/editeur')]
final class EditeurController extends AbstractController
{
    public function __construct(private readonly LoggerInterface $logger)
    {
    }

    #[Route(name: 'app_editeur_index', methods: ['GET'])]
    public function index(EditeurRepository $editeurRepository): Response
    {
        $this->logger->info('Consultation de la liste des éditeurs');

        return $this->render('editeur/index.html.twig', [
            'editeurs' => $editeurRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_editeur_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $this->logger->info('Accès à la création d’un éditeur');
        $editeur = new Editeur();
        $editeur->setCreatedAt(new \DateTimeImmutable());
        $editeur->setUpdatedAt(new \DateTimeImmutable());
        $form = $this->createForm(EditeurType::class, $editeur);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $entityManager->persist($editeur);
                $entityManager->flush();
                $this->logger->info('Création d’un éditeur', ['id' => $editeur->getId()]);

                return $this->redirectToRoute('app_editeur_index', [], Response::HTTP_SEE_OTHER);
            } catch (\Throwable $e) {
                $this->logger->error('Erreur lors de la création d’un éditeur', ['exception' => $e]);
                $this->addFlash('danger', 'Erreur lors de la création de l\'éditeur.');
            }
        }

        return $this->render('editeur/new.html.twig', [
            'editeur' => $editeur,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_editeur_show', methods: ['GET'])]
    public function show(Editeur $editeur): Response
    {
        $this->logger->info('Consultation d’un éditeur', ['id' => $editeur->getId()]);

        return $this->render('editeur/show.html.twig', [
            'editeur' => $editeur,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_editeur_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Editeur $editeur, EntityManagerInterface $entityManager): Response
    {
        $this->logger->info('Accès à la modification d’un éditeur', ['id' => $editeur->getId()]);
        $form = $this->createForm(EditeurType::class, $editeur);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $entityManager->flush();
                $this->logger->info('Modification d’un éditeur', ['id' => $editeur->getId()]);

                return $this->redirectToRoute('app_editeur_index', [], Response::HTTP_SEE_OTHER);
            } catch (\Throwable $e) {
                $this->logger->error('Erreur lors de la modification d’un éditeur', ['id' => $editeur->getId(), 'exception' => $e]);
                $this->addFlash('danger', 'Erreur lors de la modification de l\'éditeur.');
            }
        }

        return $this->render('editeur/edit.html.twig', [
            'editeur' => $editeur,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_editeur_delete', methods: ['POST'])]
    public function delete(Request $request, Editeur $editeur, EntityManagerInterface $entityManager): Response
    {
        $editeurId = $editeur->getId();
        if (!$this->isCsrfTokenValid('delete'.$editeurId, $request->getPayload()->getString('_token'))) {
            $this->logger->warning('Échec de suppression d’un éditeur : jeton CSRF invalide', ['id' => $editeurId]);
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        try {
            $entityManager->remove($editeur);
            $entityManager->flush();
            $this->logger->info('Suppression d’un éditeur', ['id' => $editeurId]);
        } catch (\Throwable $e) {
            $this->logger->error('Erreur lors de la suppression d’un éditeur', ['id' => $editeurId, 'exception' => $e]);
            $this->addFlash('danger', 'Impossible de supprimer cet éditeur (il est peut-être lié à des jeux vidéo).');
        }

        return $this->redirectToRoute('app_editeur_index', [], Response::HTTP_SEE_OTHER);
    }
}
