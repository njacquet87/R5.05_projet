<?php

namespace App\Controller;

use App\Entity\Collect;
use App\Entity\Utilisateur;
use App\Enum\StatutJeuEnum;
use App\Form\CollectType;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/collect')]
final class CollectController extends AbstractController
{
    public function __construct(private readonly LoggerInterface $logger)
    {
    }

    #[Route(name: 'app_collect_index', methods: ['GET'])]
    public function index(UtilisateurRepository $utilisateurRepository): Response
    {
        $this->logger->info('Consultation de la liste des collections');

        return $this->render('collect/index.html.twig', [
            'utilisateurs' => $utilisateurRepository->findAll(),
        ]);
    }

    #[Route('/utilisateur/{id}', name: 'app_collect_utilisateur_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function showUtilisateur(Utilisateur $utilisateur): Response
    {
        $this->logger->info('Consultation des collections de l’utilisateur', ['id' => $utilisateur->getId()]);

        return $this->render('collect/utilisateur.html.twig', [
            'utilisateur' => $utilisateur,
            'collects' => $utilisateur->getCollects(),
        ]);
    }

    #[Route('/new', name: 'app_collect_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, UtilisateurRepository $utilisateurRepository): Response
    {
        $this->logger->info('Accès à la création d’une collection');
        $collect = new Collect();
        $collect->setCreatedAt(new \DateTimeImmutable());
        $collect->setUpdatedAt(new \DateTimeImmutable());
        $collect->setStatut(StatutJeuEnum::POSSEDE);
        $collect->setDateModifStatut(new \DateTime());

        $utilisateur = null;
        $utilisateurParam = $request->query->get('utilisateur');
        if ($utilisateurParam !== null && $utilisateurParam !== '') {
            if (!ctype_digit((string) $utilisateurParam) || (int) $utilisateurParam <= 0) {
                throw new BadRequestHttpException('Paramètre utilisateur invalide.');
            }
            $utilisateur = $utilisateurRepository->find((int) $utilisateurParam);
            if (!$utilisateur) {
                throw $this->createNotFoundException('Utilisateur introuvable.');
            }
            $collect->setUtilisateur($utilisateur);
        }

        $form = $this->createForm(CollectType::class, $collect);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $entityManager->persist($collect);
                $entityManager->flush();
                $this->logger->info('Création d’une collection', ['id' => $collect->getId()]);

                $utilisateurId = $collect->getUtilisateur()?->getId();
                if ($utilisateurId !== null) {
                    return $this->redirectToRoute('app_collect_utilisateur_show', [
                        'id' => $utilisateurId,
                    ], Response::HTTP_SEE_OTHER);
                }

                return $this->redirectToRoute('app_collect_index', [], Response::HTTP_SEE_OTHER);
            } catch (\Throwable $e) {
                $this->logger->error('Erreur lors de la création d’une collection', ['exception' => $e]);
                $this->addFlash('danger', 'Erreur lors de l\'ajout à la collection.');
            }
        }

        return $this->render('collect/new.html.twig', [
            'collect' => $collect,
            'utilisateur' => $utilisateur,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_collect_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Collect $collect): Response
    {
        $this->logger->info('Consultation d’une collection', ['id' => $collect->getId()]);

        return $this->render('collect/show.html.twig', [
            'collect' => $collect,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_collect_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(Request $request, Collect $collect, EntityManagerInterface $entityManager): Response
    {
        $collect->setUpdatedAt(new \DateTimeImmutable());
        $this->logger->info('Accès à la modification d’une collection', ['id' => $collect->getId()]);
        $form = $this->createForm(CollectType::class, $collect);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $entityManager->flush();
                $this->logger->info('Modification d’une collection', ['id' => $collect->getId()]);

                $utilisateurId = $collect->getUtilisateur()?->getId();
                if ($utilisateurId !== null) {
                    return $this->redirectToRoute('app_collect_utilisateur_show', [
                        'id' => $utilisateurId,
                    ], Response::HTTP_SEE_OTHER);
                }

                return $this->redirectToRoute('app_collect_index', [], Response::HTTP_SEE_OTHER);
            } catch (\Throwable $e) {
                $this->logger->error('Erreur lors de la modification d’une collection', ['id' => $collect->getId(), 'exception' => $e]);
                $this->addFlash('danger', 'Erreur lors de la modification de la collection.');
            }
        }

        return $this->render('collect/edit.html.twig', [
            'collect' => $collect,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_collect_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(Request $request, Collect $collect, EntityManagerInterface $entityManager): Response
    {
        $utilisateurId = $collect->getUtilisateur()?->getId();
        $collectId = $collect->getId();

        if (!$this->isCsrfTokenValid('delete'.$collectId, $request->getPayload()->getString('_token'))) {
            $this->logger->warning('Échec de suppression d’une collection : jeton CSRF invalide', ['id' => $collectId]);
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        try {
            $entityManager->remove($collect);
            $entityManager->flush();
            $this->logger->info('Suppression d’une collection', ['id' => $collectId]);
        } catch (\Throwable $e) {
            $this->logger->error('Erreur lors de la suppression d’une collection', ['id' => $collectId, 'exception' => $e]);
            $this->addFlash('danger', 'Erreur lors de la suppression de l\'entrée de collection.');
        }

        if ($utilisateurId) {
            return $this->redirectToRoute('app_collect_utilisateur_show', ['id' => $utilisateurId], Response::HTTP_SEE_OTHER);
        }

        return $this->redirectToRoute('app_collect_index', [], Response::HTTP_SEE_OTHER);
    }
}
