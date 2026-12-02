<?php

namespace App\Controller;

use App\Entity\Collect;
use App\Entity\Genre;
use App\Entity\JeuVideo;
use App\Repository\GenreRepository;
use App\Repository\JeuVideoRepository;
use App\Repository\UtilisateurRepository;
use Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api')]
final class ApiController extends AbstractController
{
    public function __construct(private readonly LoggerInterface $logger)
    {
    }

    #[Route('/jeu_video', name: 'api_jeu_video_index', methods: ['GET'])]
    public function indexJeuVideo(JeuVideoRepository $jeuVideoRepository): JsonResponse
    {
        $jeux = $jeuVideoRepository->findAll();
        $data = array_map(fn (JeuVideo $jeu) => $this->serializeJeuVideo($jeu), $jeux);
        $this->logger->info('Consultation de la liste des jeux vidéo via l’API', ['count' => count($data)]);

        return $this->json([
            'success' => true,
            'count' => count($data),
            'data' => $data,
        ], Response::HTTP_OK);
    }

    #[Route('/jeu_video/{id}', name: 'api_jeu_video_show', methods: ['GET'])]
    public function showJeuVideo(string $id, JeuVideoRepository $jeuVideoRepository): JsonResponse
    {
        if (!ctype_digit($id)) {
            $this->logger->warning('Consultation API refusée : identifiant de jeu vidéo invalide', ['id' => $id]);

            return $this->json([
                'success' => false,
                'message' => 'Identifiant de jeu vidéo invalide.',
            ], Response::HTTP_BAD_REQUEST);
        }

        $jeu = $jeuVideoRepository->find((int) $id);
        if (!$jeu) {
            $this->logger->warning('Jeu vidéo introuvable via l’API', ['id' => $id]);

            return $this->json([
                'success' => false,
                'message' => 'Jeu vidéo introuvable.',
            ], Response::HTTP_NOT_FOUND);
        }

        $this->logger->info('Consultation d’un jeu vidéo via l’API', ['id' => $jeu->getId()]);

        return $this->json([
            'success' => true,
            'data' => $this->serializeJeuVideo($jeu),
        ], Response::HTTP_OK);
    }

    #[Route('/genre', name: 'api_genre_index', methods: ['GET'])]
    public function indexGenre(GenreRepository $genreRepository): JsonResponse
    {
        $genres = $genreRepository->findAll();
        $data = array_map(fn (Genre $genre) => $this->serializeGenre($genre), $genres);
        $this->logger->info('Consultation de la liste des genres via l’API', ['count' => count($data)]);

        return $this->json([
            'success' => true,
            'count' => count($data),
            'data' => $data,
        ], Response::HTTP_OK);
    }

    #[Route('/genre/{id}', name: 'api_genre_show', methods: ['GET'])]
    public function showGenre(string $id, GenreRepository $genreRepository): JsonResponse
    {
        if (!ctype_digit($id)) {
            $this->logger->warning('Consultation API refusée : identifiant de genre invalide', ['id' => $id]);

            return $this->json([
                'success' => false,
                'message' => 'Identifiant de genre invalide.',
            ], Response::HTTP_BAD_REQUEST);
        }

        $genre = $genreRepository->find((int) $id);
        if (!$genre) {
            $this->logger->warning('Genre introuvable via l’API', ['id' => $id]);

            return $this->json([
                'success' => false,
                'message' => 'Genre introuvable.',
            ], Response::HTTP_NOT_FOUND);
        }

        $this->logger->info('Consultation d’un genre via l’API', ['id' => $genre->getId()]);

        return $this->json([
            'success' => true,
            'data' => $this->serializeGenre($genre),
        ], Response::HTTP_OK);
    }

    #[Route('/genre/{id}', name: 'api_genre_delete', methods: ['DELETE'])]
    public function deleteGenre(string $id, GenreRepository $genreRepository, EntityManagerInterface $entityManager): JsonResponse
    {
        if (!ctype_digit($id)) {
            $this->logger->warning('Suppression API refusée : identifiant de genre invalide', ['id' => $id]);

            return $this->json([
                'success' => false,
                'message' => 'Identifiant de genre invalide.',
            ], Response::HTTP_BAD_REQUEST);
        }

        $genre = $genreRepository->find((int) $id);
        if (!$genre) {
            $this->logger->warning('Échec de suppression via l’API : genre introuvable', ['id' => $id]);

            return $this->json([
                'success' => false,
                'message' => 'Genre introuvable.',
            ], Response::HTTP_NOT_FOUND);
        }

        if (!$genre->getJeuVideos()->isEmpty()) {
            $this->logger->warning('Échec de suppression via l’API : genre associé à des jeux vidéo', ['id' => $id]);

            return $this->json([
                'success' => false,
                'message' => 'Impossible de supprimer ce genre car il est associé à un ou plusieurs jeux vidéo.',
            ], Response::HTTP_CONFLICT);
        }

        try {
            $entityManager->remove($genre);
            $entityManager->flush();
        } catch (ForeignKeyConstraintViolationException $exception) {
            $this->logger->error('Échec de suppression du genre en raison d’une contrainte de clé étrangère', [
                'id' => $id,
                'exception' => $exception,
            ]);

            return $this->json([
                'success' => false,
                'message' => 'Impossible de supprimer ce genre en raison d\'une contrainte de clé étrangère.',
            ], Response::HTTP_CONFLICT);
        }

        $this->logger->info('Suppression d’un genre via l’API', ['id' => $genre->getId()]);

        return $this->json([
            'success' => true,
            'message' => 'Genre supprimé avec succès.',
        ], Response::HTTP_OK);
    }

    #[Route('/collect/utilisateur/{id}', name: 'api_collect_utilisateur_show', methods: ['GET'])]
    public function showCollectionUtilisateur(string $id, UtilisateurRepository $utilisateurRepository): JsonResponse
    {
        if (!ctype_digit($id)) {
            $this->logger->warning('Consultation API refusée : identifiant utilisateur invalide', ['id' => $id]);

            return $this->json([
                'success' => false,
                'message' => 'Identifiant utilisateur invalide.',
            ], Response::HTTP_BAD_REQUEST);
        }

        $utilisateur = $utilisateurRepository->find((int) $id);
        if (!$utilisateur) {
            $this->logger->warning('Utilisateur introuvable via l’API', ['id' => $id]);

            return $this->json([
                'success' => false,
                'message' => 'Utilisateur introuvable.',
            ], Response::HTTP_NOT_FOUND);
        }

        $data = [];
        foreach ($utilisateur->getCollects() as $collect) {
            $data[] = $this->serializeCollect($collect);
        }
        $this->logger->info('Consultation des collections d’un utilisateur via l’API', [
            'id' => $utilisateur->getId(),
            'count' => count($data),
        ]);

        return $this->json([
            'success' => true,
            'utilisateur' => [
                'id' => $utilisateur->getId(),
                'pseudo' => $utilisateur->getPseudo(),
                'nom' => $utilisateur->getNom(),
                'prenom' => $utilisateur->getPrenom(),
            ],
            'count' => count($data),
            'data' => $data,
        ], Response::HTTP_OK);
    }

    #[Route('/ping', name: 'api_ping', methods: ['GET'])]
    public function ping(): JsonResponse
    {
        $this->logger->info('Vérification de disponibilité de l’API');

        return $this->json('pong', Response::HTTP_OK);
    }

    #[Route('/healthcheck', name: 'api_healthcheck', methods: ['GET'])]
    public function healthcheck(EntityManagerInterface $entityManager): JsonResponse
    {
        try {
            $entityManager->getConnection()->executeQuery('SELECT 1')->fetchOne();
            $this->logger->info('Vérification de santé réussie', ['database' => 'ok']);

            return $this->json([
                'success' => true,
                'status' => 'ok',
                'checks' => [
                    'api' => 'ok',
                    'database' => 'ok',
                ],
            ], Response::HTTP_OK);
        } catch (\Throwable $e) {
            $this->logger->error('Échec de la vérification de santé de la base de données', ['exception' => $e]);

            return $this->json([
                'success' => false,
                'status' => 'error',
                'checks' => [
                    'api' => 'ok',
                    'database' => 'error',
                ],
                'message' => 'Erreur de connexion à la base de données.',
            ], Response::HTTP_SERVICE_UNAVAILABLE);
        }
    }

    private function serializeJeuVideo(JeuVideo $jeu): array
    {
        $genre = $jeu->getGenre();

        return [
            'id' => $jeu->getId(),
            'titre' => $jeu->getTitre(),
            'dateSortie' => $jeu->getDateSortie()?->format('d/m/Y'),
            'description' => $jeu->getDescription(),
            'prix' => $jeu->getPrix() !== null ? (float) $jeu->getPrix() : null,
            'imageUrl' => $jeu->getImageUrl(),
            'editeur' => $jeu->getEditeur()?->getNom(),
            'genre' => $genre?->getNom(),
            'genreId' => $genre?->getId(),
            'developpeur' => $jeu->getDeveloppeur()?->getNom(),
            'createdAt' => $jeu->getCreatedAt()?->format('d/m/Y'),
            'updatedAt' => $jeu->getUpdatedAt()?->format('d/m/Y'),
        ];
    }

    private function serializeGenre(Genre $genre): array
    {
        return [
            'id' => $genre->getId(),
            'nom' => $genre->getNom(),
            'description' => $genre->getDescription(),
            'actif' => $genre->isActif(),
            'createdAt' => $genre->getCreatedAt()?->format('d/m/Y'),
            'updatedAt' => $genre->getUpdatedAt()?->format('d/m/Y'),
        ];
    }

    private function serializeCollect(Collect $collect): array
    {
        $jeuVideo = $collect->getJeuVideo();

        return [
            'id' => $collect->getId(),
            'statut' => $collect->getStatut()?->value,
            'statutLabel' => $collect->getStatut()?->getLabel(),
            'dateModifStatut' => $collect->getDateModifStatut()?->format('d/m/Y'),
            'prixAchat' => $collect->getPrixAchat() !== null ? (float) $collect->getPrixAchat() : null,
            'dateAchat' => $collect->getDateAchat()?->format('d/m/Y'),
            'commentaire' => $collect->getCommentaire(),
            'jeuVideo' => $jeuVideo !== null ? $this->serializeJeuVideo($jeuVideo) : null,
        ];
    }
}
