<?php

namespace App\Controller;

use App\Entity\Collect;
use App\Entity\Utilisateur;
use App\Enum\StatutJeuEnum;
use App\Form\CollectType;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/collect')]
final class CollectController extends AbstractController
{
    #[Route(name: 'app_collect_index', methods: ['GET'])]
    public function index(UtilisateurRepository $utilisateurRepository): Response
    {
        return $this->render('collect/index.html.twig', [
            'utilisateurs' => $utilisateurRepository->findAll(),
        ]);
    }

    #[Route('/utilisateur/{id}', name: 'app_collect_utilisateur_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function showUtilisateur(Utilisateur $utilisateur): Response
    {
        return $this->render('collect/utilisateur.html.twig', [
            'utilisateur' => $utilisateur,
            'collects' => $utilisateur->getCollects(),
        ]);
    }

    #[Route('/new', name: 'app_collect_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, UtilisateurRepository $utilisateurRepository): Response
    {
        $collect = new Collect();
        $collect->setStatut(StatutJeuEnum::POSSEDE);
        $collect->setDateModifStatut(new \DateTime());

        $utilisateurId = $request->query->getInt('utilisateur');
        $utilisateur = $utilisateurId > 0 ? $utilisateurRepository->find($utilisateurId) : null;
        if ($utilisateur) {
            $collect->setUtilisateur($utilisateur);
        }

        $form = $this->createForm(CollectType::class, $collect);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($collect);
            $entityManager->flush();

            return $this->redirectToRoute('app_collect_utilisateur_show', [
                'id' => $collect->getUtilisateur()->getId(),
            ], Response::HTTP_SEE_OTHER);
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
        return $this->render('collect/show.html.twig', [
            'collect' => $collect,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_collect_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(Request $request, Collect $collect, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(CollectType::class, $collect);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_collect_utilisateur_show', [
                'id' => $collect->getUtilisateur()->getId(),
            ], Response::HTTP_SEE_OTHER);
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

        if ($this->isCsrfTokenValid('delete'.$collect->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($collect);
            $entityManager->flush();
        }

        if ($utilisateurId) {
            return $this->redirectToRoute('app_collect_utilisateur_show', ['id' => $utilisateurId], Response::HTTP_SEE_OTHER);
        }

        return $this->redirectToRoute('app_collect_index', [], Response::HTTP_SEE_OTHER);
    }
}
