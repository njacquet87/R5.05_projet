<?php

namespace App\Controller;

use App\Entity\Developpeur;
use App\Form\DeveloppeurType;
use App\Repository\DeveloppeurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/developpeur')]
final class DeveloppeurController extends AbstractController
{
    public function __construct(private readonly LoggerInterface $logger)
    {
    }

    #[Route(name: 'app_developpeur_index', methods: ['GET'])]
    public function index(DeveloppeurRepository $developpeurRepository): Response
    {
        $this->logger->info('Consultation de la liste des développeurs');

        return $this->render('developpeur/index.html.twig', [
            'developpeurs' => $developpeurRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_developpeur_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $this->logger->info('Accès à la création d’un développeur');
        $developpeur = new Developpeur();
        $developpeur->setCreatedAt(new \DateTimeImmutable());
        $developpeur->setUpdatedAt(new \DateTimeImmutable());
        $form = $this->createForm(DeveloppeurType::class, $developpeur);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $entityManager->persist($developpeur);
                $entityManager->flush();
                $this->logger->info('Création d’un développeur', ['id' => $developpeur->getId()]);

                return $this->redirectToRoute('app_developpeur_index', [], Response::HTTP_SEE_OTHER);
            } catch (\Throwable $e) {
                $this->logger->error('Erreur lors de la création d’un développeur', ['exception' => $e]);
                $this->addFlash('danger', 'Erreur lors de la création du développeur.');
            }
        }

        return $this->render('developpeur/new.html.twig', [
            'developpeur' => $developpeur,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_developpeur_show', methods: ['GET'])]
    public function show(Developpeur $developpeur): Response
    {
        $this->logger->info('Consultation d’un développeur', ['id' => $developpeur->getId()]);

        return $this->render('developpeur/show.html.twig', [
            'developpeur' => $developpeur,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_developpeur_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Developpeur $developpeur, EntityManagerInterface $entityManager): Response
    {
        $this->logger->info('Accès à la modification d’un développeur', ['id' => $developpeur->getId()]);
        $form = $this->createForm(DeveloppeurType::class, $developpeur);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $entityManager->flush();
                $this->logger->info('Modification d’un développeur', ['id' => $developpeur->getId()]);

                return $this->redirectToRoute('app_developpeur_index', [], Response::HTTP_SEE_OTHER);
            } catch (\Throwable $e) {
                $this->logger->error('Erreur lors de la modification d’un développeur', ['id' => $developpeur->getId(), 'exception' => $e]);
                $this->addFlash('danger', 'Erreur lors de la modification du développeur.');
            }
        }

        return $this->render('developpeur/edit.html.twig', [
            'developpeur' => $developpeur,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_developpeur_delete', methods: ['POST'])]
    public function delete(Request $request, Developpeur $developpeur, EntityManagerInterface $entityManager): Response
    {
        $developpeurId = $developpeur->getId();
        if (!$this->isCsrfTokenValid('delete'.$developpeurId, $request->getPayload()->getString('_token'))) {
            $this->logger->warning('Échec de suppression d’un développeur : jeton CSRF invalide', ['id' => $developpeurId]);
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        try {
            $entityManager->remove($developpeur);
            $entityManager->flush();
            $this->logger->info('Suppression d’un développeur', ['id' => $developpeurId]);
        } catch (\Throwable $e) {
            $this->logger->error('Erreur lors de la suppression d’un développeur', ['id' => $developpeurId, 'exception' => $e]);
            $this->addFlash('danger', 'Impossible de supprimer ce développeur (il est peut-être lié à des jeux vidéo).');
        }

        return $this->redirectToRoute('app_developpeur_index', [], Response::HTTP_SEE_OTHER);
    }
}
