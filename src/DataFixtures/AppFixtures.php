<?php

namespace App\DataFixtures;

use App\Entity\Collect;
use App\Entity\Developpeur;
use App\Entity\Editeur;
use App\Entity\Genre;
use App\Entity\JeuVideo;
use App\Entity\Utilisateur;
use App\Enum\StatutJeuEnum;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $now = new \DateTimeImmutable();

        $genreAction = new Genre();
        $genreAction->setNom('Action');
        $genreAction->setDescription('Jeux d\'action, combat et plateforme');
        $genreAction->setActif(true);
        $genreAction->setCreatedAt($now);
        $genreAction->setUpdatedAt($now);
        $manager->persist($genreAction);

        $genreAventure = new Genre();
        $genreAventure->setNom('Aventure');
        $genreAventure->setDescription('Jeux d\'aventure narrative et point-and-click');
        $genreAventure->setActif(true);
        $genreAventure->setCreatedAt($now);
        $genreAventure->setUpdatedAt($now);
        $manager->persist($genreAventure);

        $genreActionAventure = new Genre();
        $genreActionAventure->setNom('Action-Aventure');
        $genreActionAventure->setDescription('Jeux d\'infiltration, survival et exploration');
        $genreActionAventure->setActif(true);
        $genreActionAventure->setCreatedAt($now);
        $genreActionAventure->setUpdatedAt($now);
        $manager->persist($genreActionAventure);

        $genreRpg = new Genre();
        $genreRpg->setNom('RPG');
        $genreRpg->setDescription('Jeux de rôle, MMORPG et progression');
        $genreRpg->setActif(true);
        $genreRpg->setCreatedAt($now);
        $genreRpg->setUpdatedAt($now);
        $manager->persist($genreRpg);

        $genreStrategie = new Genre();
        $genreStrategie->setNom('Stratégie');
        $genreStrategie->setDescription('Jeux de stratégie en temps réel et au tour par tour');
        $genreStrategie->setActif(true);
        $genreStrategie->setCreatedAt($now);
        $genreStrategie->setUpdatedAt($now);
        $manager->persist($genreStrategie);

        $genreSimulation = new Genre();
        $genreSimulation->setNom('Simulation');
        $genreSimulation->setDescription('Jeux de gestion et de simulation');
        $genreSimulation->setActif(true);
        $genreSimulation->setCreatedAt($now);
        $genreSimulation->setUpdatedAt($now);
        $manager->persist($genreSimulation);

        $genreSport = new Genre();
        $genreSport->setNom('Sport');
        $genreSport->setDescription('Jeux de sport et de compétition');
        $genreSport->setActif(true);
        $genreSport->setCreatedAt($now);
        $genreSport->setUpdatedAt($now);
        $manager->persist($genreSport);

        $genreCourse = new Genre();
        $genreCourse->setNom('Course');
        $genreCourse->setDescription('Jeux de course automobile');
        $genreCourse->setActif(true);
        $genreCourse->setCreatedAt($now);
        $genreCourse->setUpdatedAt($now);
        $manager->persist($genreCourse);

        $genreReflexion = new Genre();
        $genreReflexion->setNom('Réflexion');
        $genreReflexion->setDescription('Jeux de réflexion, puzzles et casse-têtes');
        $genreReflexion->setActif(true);
        $genreReflexion->setCreatedAt($now);
        $genreReflexion->setUpdatedAt($now);
        $manager->persist($genreReflexion);

        $editeurRockstar = new Editeur();
        $editeurRockstar->setNom('Rockstar Games');
        $editeurRockstar->setPays('États-Unis');
        $editeurRockstar->setSiteWeb('https://www.rockstargames.com');
        $editeurRockstar->setDescription('Éditeur américain spécialisé dans les jeux ouverts et narratifs.');
        $editeurRockstar->setCreatedAt($now);
        $editeurRockstar->setUpdatedAt($now);
        $manager->persist($editeurRockstar);

        $editeurBethesda = new Editeur();
        $editeurBethesda->setNom('Bethesda Softworks');
        $editeurBethesda->setPays('États-Unis');
        $editeurBethesda->setSiteWeb('https://bethesdagamestudios.com');
        $editeurBethesda->setDescription('Éditeur connu pour ses RPG et ses univers immersifs.');
        $editeurBethesda->setCreatedAt($now);
        $editeurBethesda->setUpdatedAt($now);
        $manager->persist($editeurBethesda);

        $editeurBlizzard = new Editeur();
        $editeurBlizzard->setNom('Blizzard Entertainment');
        $editeurBlizzard->setPays('États-Unis');
        $editeurBlizzard->setSiteWeb('https://www.blizzard.com');
        $editeurBlizzard->setDescription('Studio de jeux vidéo très influent dans les genres RPG et RTS.');
        $editeurBlizzard->setCreatedAt($now);
        $editeurBlizzard->setUpdatedAt($now);
        $manager->persist($editeurBlizzard);

        $editeurCapcom = new Editeur();
        $editeurCapcom->setNom('Capcom');
        $editeurCapcom->setPays('Japon');
        $editeurCapcom->setSiteWeb('https://www.capcom.com');
        $editeurCapcom->setDescription('Éditeur japonais réputé pour les jeux d\'action et de combat.');
        $editeurCapcom->setCreatedAt($now);
        $editeurCapcom->setUpdatedAt($now);
        $manager->persist($editeurCapcom);

        $editeurSquareEnix = new Editeur();
        $editeurSquareEnix->setNom('Square Enix');
        $editeurSquareEnix->setPays('Japon');
        $editeurSquareEnix->setSiteWeb('https://square-enix-games.com');
        $editeurSquareEnix->setDescription('Éditeur de jeux vidéo à forte dimension narrative.');
        $editeurSquareEnix->setCreatedAt($now);
        $editeurSquareEnix->setUpdatedAt($now);
        $manager->persist($editeurSquareEnix);

        $editeurSony = new Editeur();
        $editeurSony->setNom('Sony Interactive Entertainment');
        $editeurSony->setPays('Japon');
        $editeurSony->setSiteWeb('https://www.sie.com');
        $editeurSony->setDescription('Éditeur et platformeur historique du marché PlayStation.');
        $editeurSony->setCreatedAt($now);
        $editeurSony->setUpdatedAt($now);
        $manager->persist($editeurSony);

        $editeurUbisoft = new Editeur();
        $editeurUbisoft->setNom('Ubisoft');
        $editeurUbisoft->setPays('France');
        $editeurUbisoft->setSiteWeb('https://www.ubisoft.com');
        $editeurUbisoft->setDescription('Grand éditeur français, spécialisé dans les jeux d\'aventure et monde ouvert.');
        $editeurUbisoft->setCreatedAt($now);
        $editeurUbisoft->setUpdatedAt($now);
        $manager->persist($editeurUbisoft);

        $editeurLarian = new Editeur();
        $editeurLarian->setNom('Larian Studios');
        $editeurLarian->setPays('Belgique');
        $editeurLarian->setSiteWeb('https://larian.com');
        $editeurLarian->setDescription('Studio belge connu pour ses RPG narratifs.');
        $editeurLarian->setCreatedAt($now);
        $editeurLarian->setUpdatedAt($now);
        $manager->persist($editeurLarian);

        $editeurCdProjekt = new Editeur();
        $editeurCdProjekt->setNom('CD Projekt');
        $editeurCdProjekt->setPays('Pologne');
        $editeurCdProjekt->setSiteWeb('https://www.cdprojekt.com');
        $editeurCdProjekt->setDescription('Éditeur polonais connu pour les RPG ambitieux.');
        $editeurCdProjekt->setCreatedAt($now);
        $editeurCdProjekt->setUpdatedAt($now);
        $manager->persist($editeurCdProjekt);

        $editeur2K = new Editeur();
        $editeur2K->setNom('2K');
        $editeur2K->setPays('États-Unis');
        $editeur2K->setSiteWeb('https://2k.com');
        $editeur2K->setDescription('Éditeur spécialisé dans les jeux de sport et de stratégie.');
        $editeur2K->setCreatedAt($now);
        $editeur2K->setUpdatedAt($now);
        $manager->persist($editeur2K);

        $editeurEA = new Editeur();
        $editeurEA->setNom('Electronic Arts');
        $editeurEA->setPays('États-Unis');
        $editeurEA->setSiteWeb('https://www.ea.com');
        $editeurEA->setDescription('Très grand éditeur de jeux de sport, course et simulation.');
        $editeurEA->setCreatedAt($now);
        $editeurEA->setUpdatedAt($now);
        $manager->persist($editeurEA);

        $editeurValve = new Editeur();
        $editeurValve->setNom('Valve');
        $editeurValve->setPays('États-Unis');
        $editeurValve->setSiteWeb('https://www.valvesoftware.com');
        $editeurValve->setDescription('Éditeur et développeur connu pour les puzzles et les jeux de réflexion.');
        $editeurValve->setCreatedAt($now);
        $editeurValve->setUpdatedAt($now);
        $manager->persist($editeurValve);

        $developpeurNaughtyDog = new Developpeur();
        $developpeurNaughtyDog->setNom('Naughty Dog');
        $developpeurNaughtyDog->setPays('États-Unis');
        $developpeurNaughtyDog->setSiteWeb('https://www.naughtydog.com');
        $developpeurNaughtyDog->setDescription('Studio célèbre pour les jeux narratifs et d\'action-aventure.');
        $developpeurNaughtyDog->setCreatedAt($now);
        $developpeurNaughtyDog->setUpdatedAt($now);
        $manager->persist($developpeurNaughtyDog);

        $developpeurRockstar = new Developpeur();
        $developpeurRockstar->setNom('Rockstar North');
        $developpeurRockstar->setPays('Royaume-Uni');
        $developpeurRockstar->setSiteWeb('https://www.rockstargames.com');
        $developpeurRockstar->setDescription('Studio de développement connu pour les mondes ouverts.');
        $developpeurRockstar->setCreatedAt($now);
        $developpeurRockstar->setUpdatedAt($now);
        $manager->persist($developpeurRockstar);

        $developpeurId = new Developpeur();
        $developpeurId->setNom('id Software');
        $developpeurId->setPays('États-Unis');
        $developpeurId->setSiteWeb('https://www.idsoftware.com');
        $developpeurId->setDescription('Studio légendaire de FPS et d\'action frénétique.');
        $developpeurId->setCreatedAt($now);
        $developpeurId->setUpdatedAt($now);
        $manager->persist($developpeurId);

        $developpeurBlizzard = new Developpeur();
        $developpeurBlizzard->setNom('Blizzard Entertainment');
        $developpeurBlizzard->setPays('États-Unis');
        $developpeurBlizzard->setSiteWeb('https://www.blizzard.com');
        $developpeurBlizzard->setDescription('Studio majeur des RTS, RPG et shooters.');
        $developpeurBlizzard->setCreatedAt($now);
        $developpeurBlizzard->setUpdatedAt($now);
        $manager->persist($developpeurBlizzard);

        $developpeurCapcom = new Developpeur();
        $developpeurCapcom->setNom('Capcom');
        $developpeurCapcom->setPays('Japon');
        $developpeurCapcom->setSiteWeb('https://www.capcom.com');
        $developpeurCapcom->setDescription('Studio reconnu pour les jeux de combat et d\'action.');
        $developpeurCapcom->setCreatedAt($now);
        $developpeurCapcom->setUpdatedAt($now);
        $manager->persist($developpeurCapcom);

        $developpeurDontnod = new Developpeur();
        $developpeurDontnod->setNom('Dontnod Entertainment');
        $developpeurDontnod->setPays('France');
        $developpeurDontnod->setSiteWeb('https://www.dontnod-entertainment.com');
        $developpeurDontnod->setDescription('Studio français à l\'origine d\'aventures narratives fortes.');
        $developpeurDontnod->setCreatedAt($now);
        $developpeurDontnod->setUpdatedAt($now);
        $manager->persist($developpeurDontnod);

        $developpeurTelltale = new Developpeur();
        $developpeurTelltale->setNom('Telltale Games');
        $developpeurTelltale->setPays('États-Unis');
        $developpeurTelltale->setSiteWeb('https://www.telltale.com');
        $developpeurTelltale->setDescription('Studio spécialisé dans les aventures à choix.');
        $developpeurTelltale->setCreatedAt($now);
        $developpeurTelltale->setUpdatedAt($now);
        $manager->persist($developpeurTelltale);

        $developpeurThekla = new Developpeur();
        $developpeurThekla->setNom('Thekla');
        $developpeurThekla->setPays('Suède');
        $developpeurThekla->setSiteWeb('https://www.theklab.com');
        $developpeurThekla->setDescription('Studio suédois axé sur les expériences contemplatives.');
        $developpeurThekla->setCreatedAt($now);
        $developpeurThekla->setUpdatedAt($now);
        $manager->persist($developpeurThekla);

        $developpeurUbisoft = new Developpeur();
        $developpeurUbisoft->setNom('Ubisoft Montreal');
        $developpeurUbisoft->setPays('Canada');
        $developpeurUbisoft->setSiteWeb('https://www.ubisoft.com');
        $developpeurUbisoft->setDescription('Studio canadien derrière plusieurs grands mondes ouverts.');
        $developpeurUbisoft->setCreatedAt($now);
        $developpeurUbisoft->setUpdatedAt($now);
        $manager->persist($developpeurUbisoft);

        $developpeurSuckerPunch = new Developpeur();
        $developpeurSuckerPunch->setNom('Sucker Punch Productions');
        $developpeurSuckerPunch->setPays('États-Unis');
        $developpeurSuckerPunch->setSiteWeb('https://www.suckerpunch.com');
        $developpeurSuckerPunch->setDescription('Studio spécialisé dans les aventures d\'action et samouraï.');
        $developpeurSuckerPunch->setCreatedAt($now);
        $developpeurSuckerPunch->setUpdatedAt($now);
        $manager->persist($developpeurSuckerPunch);

        $developpeurLarian = new Developpeur();
        $developpeurLarian->setNom('Larian Studios');
        $developpeurLarian->setPays('Belgique');
        $developpeurLarian->setSiteWeb('https://larian.com');
        $developpeurLarian->setDescription('Studio de RPG narratifs très renommé.');
        $developpeurLarian->setCreatedAt($now);
        $developpeurLarian->setUpdatedAt($now);
        $manager->persist($developpeurLarian);

        $developpeurCDPR = new Developpeur();
        $developpeurCDPR->setNom('CD Projekt Red');
        $developpeurCDPR->setPays('Pologne');
        $developpeurCDPR->setSiteWeb('https://en.cdprojektred.com');
        $developpeurCDPR->setDescription('Studio de RPG ambitieux et très immersifs.');
        $developpeurCDPR->setCreatedAt($now);
        $developpeurCDPR->setUpdatedAt($now);
        $manager->persist($developpeurCDPR);

        $developpeurBethesda = new Developpeur();
        $developpeurBethesda->setNom('Bethesda Game Studios');
        $developpeurBethesda->setPays('États-Unis');
        $developpeurBethesda->setSiteWeb('https://bethesdagamestudios.com');
        $developpeurBethesda->setDescription('Studio connu pour les vastes mondes fantastiques.');
        $developpeurBethesda->setCreatedAt($now);
        $developpeurBethesda->setUpdatedAt($now);
        $manager->persist($developpeurBethesda);

        $developpeurFiraxis = new Developpeur();
        $developpeurFiraxis->setNom('Firaxis Games');
        $developpeurFiraxis->setPays('États-Unis');
        $developpeurFiraxis->setSiteWeb('https://firaxis.com');
        $developpeurFiraxis->setDescription('Studio spécialiste de la stratégie au tour par tour.');
        $developpeurFiraxis->setCreatedAt($now);
        $developpeurFiraxis->setUpdatedAt($now);
        $manager->persist($developpeurFiraxis);

        $developpeurMaxis = new Developpeur();
        $developpeurMaxis->setNom('Maxis');
        $developpeurMaxis->setPays('États-Unis');
        $developpeurMaxis->setSiteWeb('https://www.ea.com');
        $developpeurMaxis->setDescription('Studio historique des simulations de vie.');
        $developpeurMaxis->setCreatedAt($now);
        $developpeurMaxis->setUpdatedAt($now);
        $manager->persist($developpeurMaxis);

        $developpeurEA = new Developpeur();
        $developpeurEA->setNom('EA Vancouver');
        $developpeurEA->setPays('Canada');
        $developpeurEA->setSiteWeb('https://www.ea.com');
        $developpeurEA->setDescription('Studio canadien spécialisé dans les sports et simulations.');
        $developpeurEA->setCreatedAt($now);
        $developpeurEA->setUpdatedAt($now);
        $manager->persist($developpeurEA);

        $developpeurPlayground = new Developpeur();
        $developpeurPlayground->setNom('Playground Games');
        $developpeurPlayground->setPays('Royaume-Uni');
        $developpeurPlayground->setSiteWeb('https://www.playground-games.com');
        $developpeurPlayground->setDescription('Studio anglais réputé pour les jeux de course arcadique.');
        $developpeurPlayground->setCreatedAt($now);
        $developpeurPlayground->setUpdatedAt($now);
        $manager->persist($developpeurPlayground);

        $developpeurPolyphony = new Developpeur();
        $developpeurPolyphony->setNom('Polyphony Digital');
        $developpeurPolyphony->setPays('Japon');
        $developpeurPolyphony->setSiteWeb('https://www.polyphony.co.jp');
        $developpeurPolyphony->setDescription('Studio japonais de simulation automobile de premier plan.');
        $developpeurPolyphony->setCreatedAt($now);
        $developpeurPolyphony->setUpdatedAt($now);
        $manager->persist($developpeurPolyphony);

        $developpeurMonstars = new Developpeur();
        $developpeurMonstars->setNom('Monstars');
        $developpeurMonstars->setPays('Japon');
        $developpeurMonstars->setSiteWeb('https://www.monstars.com');
        $developpeurMonstars->setDescription('Studio qui a revisité le puzzle avec une approche visuelle.');
        $developpeurMonstars->setCreatedAt($now);
        $developpeurMonstars->setUpdatedAt($now);
        $manager->persist($developpeurMonstars);

        $jeu1 = new JeuVideo();
        $jeu1->setTitre('Grand Theft Auto V');
        $jeu1->setEditeur($editeurRockstar);
        $jeu1->setGenre($genreAction);
        $jeu1->setDeveloppeur($developpeurRockstar);
        $jeu1->setDateSortie(new \DateTime('2013-09-17'));
        $jeu1->setPrix('19.99');
        $jeu1->setDescription('Un monde ouvert ultra complet, où le chaos n\'a pas de limite.');
        $jeu1->setCreatedAt($now);
        $jeu1->setUpdatedAt($now);
        $manager->persist($jeu1);

        $jeu2 = new JeuVideo();
        $jeu2->setTitre('Doom Eternal');
        $jeu2->setEditeur($editeurBethesda);
        $jeu2->setGenre($genreAction);
        $jeu2->setDeveloppeur($developpeurId);
        $jeu2->setDateSortie(new \DateTime('2020-03-20'));
        $jeu2->setPrix('29.99');
        $jeu2->setDescription('Un FPS brutal et rapide, conçu pour des affrontements intenses.');
        $jeu2->setCreatedAt($now);
        $jeu2->setUpdatedAt($now);
        $manager->persist($jeu2);

        $jeu3 = new JeuVideo();
        $jeu3->setTitre('Overwatch 2');
        $jeu3->setEditeur($editeurBlizzard);
        $jeu3->setGenre($genreAction);
        $jeu3->setDeveloppeur($developpeurBlizzard);
        $jeu3->setDateSortie(new \DateTime('2022-10-04'));
        $jeu3->setPrix('0.00');
        $jeu3->setDescription('Un shooter coopératif et compétitif aux personnages emblématiques.');
        $jeu3->setCreatedAt($now);
        $jeu3->setUpdatedAt($now);
        $manager->persist($jeu3);

        $jeu4 = new JeuVideo();
        $jeu4->setTitre('Devil May Cry 5');
        $jeu4->setEditeur($editeurCapcom);
        $jeu4->setGenre($genreAction);
        $jeu4->setDeveloppeur($developpeurCapcom);
        $jeu4->setDateSortie(new \DateTime('2019-03-08'));
        $jeu4->setPrix('39.99');
        $jeu4->setDescription('Un jeu de combat au rythme effréné et aux combos spectaculaires.');
        $jeu4->setCreatedAt($now);
        $jeu4->setUpdatedAt($now);
        $manager->persist($jeu4);

        $jeu5 = new JeuVideo();
        $jeu5->setTitre('Life is Strange');
        $jeu5->setEditeur($editeurSquareEnix);
        $jeu5->setGenre($genreAventure);
        $jeu5->setDeveloppeur($developpeurDontnod);
        $jeu5->setDateSortie(new \DateTime('2015-01-30'));
        $jeu5->setPrix('14.99');
        $jeu5->setDescription('Une aventure narrative émotionnelle où les choix redéfinissent le récit.');
        $jeu5->setCreatedAt($now);
        $jeu5->setUpdatedAt($now);
        $manager->persist($jeu5);

        $jeu6 = new JeuVideo();
        $jeu6->setTitre('The Walking Dead');
        $jeu6->setEditeur($editeurRockstar);
        $jeu6->setGenre($genreAventure);
        $jeu6->setDeveloppeur($developpeurTelltale);
        $jeu6->setDateSortie(new \DateTime('2012-04-24'));
        $jeu6->setPrix('12.99');
        $jeu6->setDescription('Une aventure à suspense où les décisions façonnent l\'histoire.');
        $jeu6->setCreatedAt($now);
        $jeu6->setUpdatedAt($now);
        $manager->persist($jeu6);

        $jeu7 = new JeuVideo();
        $jeu7->setTitre('The Witness');
        $jeu7->setEditeur($editeurRockstar);
        $jeu7->setGenre($genreAventure);
        $jeu7->setDeveloppeur($developpeurThekla);
        $jeu7->setDateSortie(new \DateTime('2016-01-27'));
        $jeu7->setPrix('24.99');
        $jeu7->setDescription('Un voyage contemplatif et logique dans une île mystérieuse.');
        $jeu7->setCreatedAt($now);
        $jeu7->setUpdatedAt($now);
        $manager->persist($jeu7);

        $jeu8 = new JeuVideo();
        $jeu8->setTitre('The Last of Us Part II');
        $jeu8->setEditeur($editeurSony);
        $jeu8->setGenre($genreActionAventure);
        $jeu8->setDeveloppeur($developpeurNaughtyDog);
        $jeu8->setDateSortie(new \DateTime('2020-06-19'));
        $jeu8->setPrix('59.99');
        $jeu8->setDescription('Un récit intense et une aventure de survie émotionnellement chargée.');
        $jeu8->setCreatedAt($now);
        $jeu8->setUpdatedAt($now);
        $manager->persist($jeu8);

        $jeu9 = new JeuVideo();
        $jeu9->setTitre('Assassin\'s Creed Valhalla');
        $jeu9->setEditeur($editeurUbisoft);
        $jeu9->setGenre($genreActionAventure);
        $jeu9->setDeveloppeur($developpeurUbisoft);
        $jeu9->setDateSortie(new \DateTime('2020-11-10'));
        $jeu9->setPrix('49.99');
        $jeu9->setDescription('Une aventure Viking dans un monde ouvert riche et immersif.');
        $jeu9->setCreatedAt($now);
        $jeu9->setUpdatedAt($now);
        $manager->persist($jeu9);

        $jeu10 = new JeuVideo();
        $jeu10->setTitre('Red Dead Redemption 2');
        $jeu10->setEditeur($editeurRockstar);
        $jeu10->setGenre($genreActionAventure);
        $jeu10->setDeveloppeur($developpeurRockstar);
        $jeu10->setDateSortie(new \DateTime('2018-10-26'));
        $jeu10->setPrix('39.99');
        $jeu10->setDescription('Un western épique où le monde et les personnages prennent vie.');
        $jeu10->setCreatedAt($now);
        $jeu10->setUpdatedAt($now);
        $manager->persist($jeu10);

        $jeu11 = new JeuVideo();
        $jeu11->setTitre('Ghost of Tsushima');
        $jeu11->setEditeur($editeurSony);
        $jeu11->setGenre($genreActionAventure);
        $jeu11->setDeveloppeur($developpeurSuckerPunch);
        $jeu11->setDateSortie(new \DateTime('2020-07-17'));
        $jeu11->setPrix('39.99');
        $jeu11->setDescription('Un samouraï dans un monde ouvert inspiré de la mythologie japonaise.');
        $jeu11->setCreatedAt($now);
        $jeu11->setUpdatedAt($now);
        $manager->persist($jeu11);

        $jeu12 = new JeuVideo();
        $jeu12->setTitre('Baldur\'s Gate 3');
        $jeu12->setEditeur($editeurLarian);
        $jeu12->setGenre($genreRpg);
        $jeu12->setDeveloppeur($developpeurLarian);
        $jeu12->setDateSortie(new \DateTime('2023-08-03'));
        $jeu12->setPrix('59.99');
        $jeu12->setDescription('Un RPG narratif aux choix puissants et au monde très dense.');
        $jeu12->setCreatedAt($now);
        $jeu12->setUpdatedAt($now);
        $manager->persist($jeu12);

        $jeu13 = new JeuVideo();
        $jeu13->setTitre('Cyberpunk 2077');
        $jeu13->setEditeur($editeurCdProjekt);
        $jeu13->setGenre($genreRpg);
        $jeu13->setDeveloppeur($developpeurCDPR);
        $jeu13->setDateSortie(new \DateTime('2020-12-10'));
        $jeu13->setPrix('29.99');
        $jeu13->setDescription('Un RPG futuriste dense, avec missions, personnages et ambiance néon.');
        $jeu13->setCreatedAt($now);
        $jeu13->setUpdatedAt($now);
        $manager->persist($jeu13);

        $jeu14 = new JeuVideo();
        $jeu14->setTitre('The Elder Scrolls V: Skyrim');
        $jeu14->setEditeur($editeurBethesda);
        $jeu14->setGenre($genreRpg);
        $jeu14->setDeveloppeur($developpeurBethesda);
        $jeu14->setDateSortie(new \DateTime('2011-11-11'));
        $jeu14->setPrix('19.99');
        $jeu14->setDescription('Un RPG fantastique qui laisse libre cours à l\'exploration et à la créativité.');
        $jeu14->setCreatedAt($now);
        $jeu14->setUpdatedAt($now);
        $manager->persist($jeu14);

        $jeu15 = new JeuVideo();
        $jeu15->setTitre('Diablo IV');
        $jeu15->setEditeur($editeurBlizzard);
        $jeu15->setGenre($genreRpg);
        $jeu15->setDeveloppeur($developpeurBlizzard);
        $jeu15->setDateSortie(new \DateTime('2023-06-05'));
        $jeu15->setPrix('69.99');
        $jeu15->setDescription('Un RPG d\'action où les combats et la progression sont au cœur du jeu.');
        $jeu15->setCreatedAt($now);
        $jeu15->setUpdatedAt($now);
        $manager->persist($jeu15);

        $jeu16 = new JeuVideo();
        $jeu16->setTitre('Civilization VI');
        $jeu16->setEditeur($editeur2K);
        $jeu16->setGenre($genreStrategie);
        $jeu16->setDeveloppeur($developpeurFiraxis);
        $jeu16->setDateSortie(new \DateTime('2016-10-21'));
        $jeu16->setPrix('29.99');
        $jeu16->setDescription('Un jeu de stratégie au tour par tour où le monde est à construire.');
        $jeu16->setCreatedAt($now);
        $jeu16->setUpdatedAt($now);
        $manager->persist($jeu16);

        $jeu17 = new JeuVideo();
        $jeu17->setTitre('StarCraft II');
        $jeu17->setEditeur($editeurBlizzard);
        $jeu17->setGenre($genreStrategie);
        $jeu17->setDeveloppeur($developpeurBlizzard);
        $jeu17->setDateSortie(new \DateTime('2010-07-27'));
        $jeu17->setPrix('19.99');
        $jeu17->setDescription('Un RTS mythique sur fond de guerre interstellaire et de micro-gestion.');
        $jeu17->setCreatedAt($now);
        $jeu17->setUpdatedAt($now);
        $manager->persist($jeu17);

        $jeu18 = new JeuVideo();
        $jeu18->setTitre('Company of Heroes 3');
        $jeu18->setEditeur($editeurBlizzard);
        $jeu18->setGenre($genreStrategie);
        $jeu18->setDeveloppeur($developpeurFiraxis);
        $jeu18->setDateSortie(new \DateTime('2022-02-23'));
        $jeu18->setPrix('49.99');
        $jeu18->setDescription('Un RTS tactique immersif avec une forte dimension historique.');
        $jeu18->setCreatedAt($now);
        $jeu18->setUpdatedAt($now);
        $manager->persist($jeu18);

        $jeu19 = new JeuVideo();
        $jeu19->setTitre('Total War: Warhammer III');
        $jeu19->setEditeur($editeurBlizzard);
        $jeu19->setGenre($genreStrategie);
        $jeu19->setDeveloppeur($developpeurFiraxis);
        $jeu19->setDateSortie(new \DateTime('2022-02-17'));
        $jeu19->setPrix('59.99');
        $jeu19->setDescription('Un mélange de gestion, de combat et de stratégie à grande échelle.');
        $jeu19->setCreatedAt($now);
        $jeu19->setUpdatedAt($now);
        $manager->persist($jeu19);

        $jeu20 = new JeuVideo();
        $jeu20->setTitre('The Sims 4');
        $jeu20->setEditeur($editeurEA);
        $jeu20->setGenre($genreSimulation);
        $jeu20->setDeveloppeur($developpeurMaxis);
        $jeu20->setDateSortie(new \DateTime('2014-09-02'));
        $jeu20->setPrix('39.99');
        $jeu20->setDescription('Un jeu de vie où chaque détail compte et chaque maison raconte une histoire.');
        $jeu20->setCreatedAt($now);
        $jeu20->setUpdatedAt($now);
        $manager->persist($jeu20);

        $jeu21 = new JeuVideo();
        $jeu21->setTitre('Cities: Skylines');
        $jeu21->setEditeur($editeurEA);
        $jeu21->setGenre($genreSimulation);
        $jeu21->setDeveloppeur($developpeurMaxis);
        $jeu21->setDateSortie(new \DateTime('2015-03-10'));
        $jeu21->setPrix('29.99');
        $jeu21->setDescription('Une simulation de ville profonde où la gestion urbaine est clé.');
        $jeu21->setCreatedAt($now);
        $jeu21->setUpdatedAt($now);
        $manager->persist($jeu21);

        $jeu22 = new JeuVideo();
        $jeu22->setTitre('Farming Simulator 22');
        $jeu22->setEditeur($editeurEA);
        $jeu22->setGenre($genreSimulation);
        $jeu22->setDeveloppeur($developpeurMaxis);
        $jeu22->setDateSortie(new \DateTime('2021-11-22'));
        $jeu22->setPrix('34.99');
        $jeu22->setDescription('Une gestion agricole détaillée, calme et très satisfaisante.');
        $jeu22->setCreatedAt($now);
        $jeu22->setUpdatedAt($now);
        $manager->persist($jeu22);

        $jeu23 = new JeuVideo();
        $jeu23->setTitre('FIFA 24');
        $jeu23->setEditeur($editeurEA);
        $jeu23->setGenre($genreSport);
        $jeu23->setDeveloppeur($developpeurEA);
        $jeu23->setDateSortie(new \DateTime('2023-09-29'));
        $jeu23->setPrix('69.99');
        $jeu23->setDescription('Le football de simulation ultime, avec de nombreuses compétitions.');
        $jeu23->setCreatedAt($now);
        $jeu23->setUpdatedAt($now);
        $manager->persist($jeu23);

        $jeu24 = new JeuVideo();
        $jeu24->setTitre('NBA 2K24');
        $jeu24->setEditeur($editeur2K);
        $jeu24->setGenre($genreSport);
        $jeu24->setDeveloppeur($developpeurEA);
        $jeu24->setDateSortie(new \DateTime('2023-09-08'));
        $jeu24->setPrix('69.99');
        $jeu24->setDescription('Un simulateur de basket ultra réaliste et très complet.');
        $jeu24->setCreatedAt($now);
        $jeu24->setUpdatedAt($now);
        $manager->persist($jeu24);

        $jeu25 = new JeuVideo();
        $jeu25->setTitre('PGA Tour 2K23');
        $jeu25->setEditeur($editeur2K);
        $jeu25->setGenre($genreSport);
        $jeu25->setDeveloppeur($developpeurEA);
        $jeu25->setDateSortie(new \DateTime('2023-04-07'));
        $jeu25->setPrix('59.99');
        $jeu25->setDescription('Une expérience de golf accessible, élégante et détaillée.');
        $jeu25->setCreatedAt($now);
        $jeu25->setUpdatedAt($now);
        $manager->persist($jeu25);

        $jeu26 = new JeuVideo();
        $jeu26->setTitre('Forza Horizon 5');
        $jeu26->setEditeur($editeurEA);
        $jeu26->setGenre($genreCourse);
        $jeu26->setDeveloppeur($developpeurPlayground);
        $jeu26->setDateSortie(new \DateTime('2021-11-05'));
        $jeu26->setPrix('59.99');
        $jeu26->setDescription('Un jeu de course arcadique spectaculaire dans un monde ouvert mexicain.');
        $jeu26->setCreatedAt($now);
        $jeu26->setUpdatedAt($now);
        $manager->persist($jeu26);

        $jeu27 = new JeuVideo();
        $jeu27->setTitre('Gran Turismo 7');
        $jeu27->setEditeur($editeurSony);
        $jeu27->setGenre($genreCourse);
        $jeu27->setDeveloppeur($developpeurPolyphony);
        $jeu27->setDateSortie(new \DateTime('2022-03-04'));
        $jeu27->setPrix('69.99');
        $jeu27->setDescription('Une simulation automobile précise, exigeante et très soignée.');
        $jeu27->setCreatedAt($now);
        $jeu27->setUpdatedAt($now);
        $manager->persist($jeu27);

        $jeu28 = new JeuVideo();
        $jeu28->setTitre('F1 23');
        $jeu28->setEditeur($editeurEA);
        $jeu28->setGenre($genreCourse);
        $jeu28->setDeveloppeur($developpeurEA);
        $jeu28->setDateSortie(new \DateTime('2023-06-16'));
        $jeu28->setPrix('69.99');
        $jeu28->setDescription('Une expérience de formule 1 très réaliste et compétitive.');
        $jeu28->setCreatedAt($now);
        $jeu28->setUpdatedAt($now);
        $manager->persist($jeu28);

        $jeu29 = new JeuVideo();
        $jeu29->setTitre('Portal 2');
        $jeu29->setEditeur($editeurValve);
        $jeu29->setGenre($genreReflexion);
        $jeu29->setDeveloppeur($developpeurBlizzard);
        $jeu29->setDateSortie(new \DateTime('2011-04-19'));
        $jeu29->setPrix('9.99');
        $jeu29->setDescription('Un puzzle d\'une élégance obsessionnelle basé sur la logique et la physique.');
        $jeu29->setCreatedAt($now);
        $jeu29->setUpdatedAt($now);
        $manager->persist($jeu29);

        $jeu30 = new JeuVideo();
        $jeu30->setTitre('Tetris Effect');
        $jeu30->setEditeur($editeurValve);
        $jeu30->setGenre($genreReflexion);
        $jeu30->setDeveloppeur($developpeurMonstars);
        $jeu30->setDateSortie(new \DateTime('2018-11-09'));
        $jeu30->setPrix('29.99');
        $jeu30->setDescription('Une version hypnotique du célèbre casse-tête qui repousse les limites de la simplicité.');
        $jeu30->setCreatedAt($now);
        $jeu30->setUpdatedAt($now);
        $manager->persist($jeu30);

        $utilisateur1 = new Utilisateur();
        $utilisateur1->setPrenom('Laura');
        $utilisateur1->setNom('DARIEUD');
        $utilisateur1->setPseudo('Laura34');
        $utilisateur1->setMail('laura34@yahoo.fr');
        $utilisateur1->setDateNaissance(new \DateTimeImmutable('1996-04-15'));
        $utilisateur1->setCreatedAt($now);
        $utilisateur1->setUpdatedAt($now);
        $manager->persist($utilisateur1);

        $utilisateur2 = new Utilisateur();
        $utilisateur2->setPrenom('Denis');
        $utilisateur2->setNom('DUPOND');
        $utilisateur2->setPseudo('DDD87');
        $utilisateur2->setMail('ddd87@gmail.com');
        $utilisateur2->setDateNaissance(new \DateTimeImmutable('1992-09-22'));
        $utilisateur2->setCreatedAt($now);
        $utilisateur2->setUpdatedAt($now);
        $manager->persist($utilisateur2);

        $utilisateur3 = new Utilisateur();
        $utilisateur3->setPrenom('Marcelle');
        $utilisateur3->setNom('DUMONT');
        $utilisateur3->setPseudo('MarcelleD');
        $utilisateur3->setMail('marcelle.dumont@gmail.com');
        $utilisateur3->setDateNaissance(new \DateTimeImmutable('1988-12-03'));
        $utilisateur3->setCreatedAt($now);
        $utilisateur3->setUpdatedAt($now);
        $manager->persist($utilisateur3);

        $utilisateur4 = new Utilisateur();
        $utilisateur4->setPrenom('Michel');
        $utilisateur4->setNom('BX');
        $utilisateur4->setPseudo('MichelBx');
        $utilisateur4->setMail('michelbx@gmail.com');
        $utilisateur4->setDateNaissance(new \DateTimeImmutable('1999-07-10'));
        $utilisateur4->setCreatedAt($now);
        $utilisateur4->setUpdatedAt($now);
        $manager->persist($utilisateur4);

        $utilisateur5 = new Utilisateur();
        $utilisateur5->setPrenom('Sophie');
        $utilisateur5->setNom('MARTIN');
        $utilisateur5->setPseudo('SophM');
        $utilisateur5->setMail('sophie.martin@outlook.fr');
        $utilisateur5->setDateNaissance(new \DateTimeImmutable('2001-02-18'));
        $utilisateur5->setCreatedAt($now);
        $utilisateur5->setUpdatedAt($now);
        $manager->persist($utilisateur5);

        $utilisateur6 = new Utilisateur();
        $utilisateur6->setPrenom('Lucas');
        $utilisateur6->setNom('BERNARD');
        $utilisateur6->setPseudo('LucasB');
        $utilisateur6->setMail('lucas.bernard@gmail.com');
        $utilisateur6->setCreatedAt($now);
        $utilisateur6->setUpdatedAt($now);
        $manager->persist($utilisateur6);

        $collect1 = new Collect();
        $collect1->setUtilisateur($utilisateur1);
        $collect1->setJeuVideo($jeu8);
        $collect1->setStatut(StatutJeuEnum::EN_COURS);
        $collect1->setDateModifStatut(new \DateTime('2025-10-05 18:30:00'));
        $collect1->setPrixAchat('22.00');
        $collect1->setDateAchat(new \DateTime('2024-10-04'));
        $collect1->setCreatedAt($now);
        $collect1->setUpdatedAt($now);
        $manager->persist($collect1);

        $collect2 = new Collect();
        $collect2->setUtilisateur($utilisateur1);
        $collect2->setJeuVideo($jeu9);
        $collect2->setStatut(StatutJeuEnum::TERMINE);
        $collect2->setDateModifStatut(new \DateTime('2025-11-20 21:00:00'));
        $collect2->setPrixAchat('49.66');
        $collect2->setDateAchat(new \DateTime('2025-11-19'));
        $collect2->setCommentaire('50 heures de jeu. Moyen');
        $collect2->setCreatedAt($now);
        $collect2->setUpdatedAt($now);
        $manager->persist($collect2);

        $collect3 = new Collect();
        $collect3->setUtilisateur($utilisateur1);
        $collect3->setJeuVideo($jeu10);
        $collect3->setStatut(StatutJeuEnum::PLATINE);
        $collect3->setDateModifStatut(new \DateTime('2025-08-14 14:15:00'));
        $collect3->setPrixAchat('35.00');
        $collect3->setDateAchat(new \DateTime('2024-01-12'));
        $collect3->setCommentaire('Chef-d\'œuvre absolu');
        $collect3->setCreatedAt($now);
        $collect3->setUpdatedAt($now);
        $manager->persist($collect3);

        $collect4 = new Collect();
        $collect4->setUtilisateur($utilisateur1);
        $collect4->setJeuVideo($jeu12);
        $collect4->setStatut(StatutJeuEnum::EN_COURS);
        $collect4->setDateModifStatut(new \DateTime('2026-01-10 20:00:00'));
        $collect4->setPrixAchat('59.99');
        $collect4->setDateAchat(new \DateTime('2024-06-01'));
        $collect4->setCommentaire('Campagne en coop');
        $collect4->setCreatedAt($now);
        $collect4->setUpdatedAt($now);
        $manager->persist($collect4);

        $collect5 = new Collect();
        $collect5->setUtilisateur($utilisateur1);
        $collect5->setJeuVideo($jeu14);
        $collect5->setStatut(StatutJeuEnum::POSSEDE);
        $collect5->setDateModifStatut(new \DateTime('2024-05-03 11:00:00'));
        $collect5->setPrixAchat('14.99');
        $collect5->setDateAchat(new \DateTime('2024-05-03'));
        $collect5->setCreatedAt($now);
        $collect5->setUpdatedAt($now);
        $manager->persist($collect5);

        $collect6 = new Collect();
        $collect6->setUtilisateur($utilisateur1);
        $collect6->setJeuVideo($jeu29);
        $collect6->setStatut(StatutJeuEnum::TERMINE);
        $collect6->setDateModifStatut(new \DateTime('2024-09-18 16:45:00'));
        $collect6->setPrixAchat('4.99');
        $collect6->setDateAchat(new \DateTime('2024-09-10'));
        $collect6->setCommentaire('Très bon puzzle');
        $collect6->setCreatedAt($now);
        $collect6->setUpdatedAt($now);
        $manager->persist($collect6);

        $collect7 = new Collect();
        $collect7->setUtilisateur($utilisateur2);
        $collect7->setJeuVideo($jeu2);
        $collect7->setStatut(StatutJeuEnum::TERMINE);
        $collect7->setDateModifStatut(new \DateTime('2024-11-12 19:20:00'));
        $collect7->setPrixAchat('25.00');
        $collect7->setDateAchat(new \DateTime('2024-03-15'));
        $collect7->setCommentaire('Très nerveux');
        $collect7->setCreatedAt($now);
        $collect7->setUpdatedAt($now);
        $manager->persist($collect7);

        $collect8 = new Collect();
        $collect8->setUtilisateur($utilisateur2);
        $collect8->setJeuVideo($jeu8);
        $collect8->setStatut(StatutJeuEnum::EN_COURS);
        $collect8->setDateModifStatut(new \DateTime('2026-02-01 21:10:00'));
        $collect8->setPrixAchat('39.99');
        $collect8->setDateAchat(new \DateTime('2025-01-20'));
        $collect8->setCommentaire('Histoire prenante');
        $collect8->setCreatedAt($now);
        $collect8->setUpdatedAt($now);
        $manager->persist($collect8);

        $collect9 = new Collect();
        $collect9->setUtilisateur($utilisateur2);
        $collect9->setJeuVideo($jeu9);
        $collect9->setStatut(StatutJeuEnum::ABANDONNE);
        $collect9->setDateModifStatut(new \DateTime('2025-04-08 17:00:00'));
        $collect9->setPrixAchat('29.99');
        $collect9->setDateAchat(new \DateTime('2024-07-22'));
        $collect9->setCommentaire('Trop long');
        $collect9->setCreatedAt($now);
        $collect9->setUpdatedAt($now);
        $manager->persist($collect9);

        $collect10 = new Collect();
        $collect10->setUtilisateur($utilisateur2);
        $collect10->setJeuVideo($jeu11);
        $collect10->setStatut(StatutJeuEnum::PLATINE);
        $collect10->setDateModifStatut(new \DateTime('2025-06-25 22:30:00'));
        $collect10->setPrixAchat('39.99');
        $collect10->setDateAchat(new \DateTime('2024-08-05'));
        $collect10->setCommentaire('100% complété');
        $collect10->setCreatedAt($now);
        $collect10->setUpdatedAt($now);
        $manager->persist($collect10);

        $collect11 = new Collect();
        $collect11->setUtilisateur($utilisateur2);
        $collect11->setJeuVideo($jeu15);
        $collect11->setStatut(StatutJeuEnum::PRETE);
        $collect11->setDateModifStatut(new \DateTime('2025-12-03 10:00:00'));
        $collect11->setPrixAchat('55.00');
        $collect11->setDateAchat(new \DateTime('2024-02-14'));
        $collect11->setCommentaire('Prêté à un ami');
        $collect11->setCreatedAt($now);
        $collect11->setUpdatedAt($now);
        $manager->persist($collect11);

        $collect12 = new Collect();
        $collect12->setUtilisateur($utilisateur2);
        $collect12->setJeuVideo($jeu19);
        $collect12->setStatut(StatutJeuEnum::SOUHAITE);
        $collect12->setDateModifStatut(new \DateTime('2026-01-15 09:00:00'));
        $collect12->setCommentaire('À prendre aux prochaines soldes');
        $collect12->setCreatedAt($now);
        $collect12->setUpdatedAt($now);
        $manager->persist($collect12);

        $collect13 = new Collect();
        $collect13->setUtilisateur($utilisateur3);
        $collect13->setJeuVideo($jeu2);
        $collect13->setStatut(StatutJeuEnum::VENDU);
        $collect13->setDateModifStatut(new \DateTime('2025-05-11 15:40:00'));
        $collect13->setPrixAchat('29.99');
        $collect13->setDateAchat(new \DateTime('2024-01-05'));
        $collect13->setCommentaire('Revendu après avoir fini');
        $collect13->setCreatedAt($now);
        $collect13->setUpdatedAt($now);
        $manager->persist($collect13);

        $collect14 = new Collect();
        $collect14->setUtilisateur($utilisateur3);
        $collect14->setJeuVideo($jeu7);
        $collect14->setStatut(StatutJeuEnum::TERMINE);
        $collect14->setDateModifStatut(new \DateTime('2024-08-29 19:00:00'));
        $collect14->setPrixAchat('19.99');
        $collect14->setDateAchat(new \DateTime('2024-04-10'));
        $collect14->setCommentaire('Énigmes géniales');
        $collect14->setCreatedAt($now);
        $collect14->setUpdatedAt($now);
        $manager->persist($collect14);

        $collect15 = new Collect();
        $collect15->setUtilisateur($utilisateur3);
        $collect15->setJeuVideo($jeu11);
        $collect15->setStatut(StatutJeuEnum::POSSEDE);
        $collect15->setDateModifStatut(new \DateTime('2025-03-17 12:00:00'));
        $collect15->setPrixAchat('34.99');
        $collect15->setDateAchat(new \DateTime('2025-03-17'));
        $collect15->setCreatedAt($now);
        $collect15->setUpdatedAt($now);
        $manager->persist($collect15);

        $collect16 = new Collect();
        $collect16->setUtilisateur($utilisateur3);
        $collect16->setJeuVideo($jeu13);
        $collect16->setStatut(StatutJeuEnum::EN_COURS);
        $collect16->setDateModifStatut(new \DateTime('2026-01-22 20:45:00'));
        $collect16->setPrixAchat('24.99');
        $collect16->setDateAchat(new \DateTime('2025-09-01'));
        $collect16->setCommentaire('DLC Phantom Liberty en cours');
        $collect16->setCreatedAt($now);
        $collect16->setUpdatedAt($now);
        $manager->persist($collect16);

        $collect17 = new Collect();
        $collect17->setUtilisateur($utilisateur3);
        $collect17->setJeuVideo($jeu1);
        $collect17->setStatut(StatutJeuEnum::TERMINE);
        $collect17->setDateModifStatut(new \DateTime('2024-02-18 18:10:00'));
        $collect17->setPrixAchat('15.00');
        $collect17->setDateAchat(new \DateTime('2024-01-02'));
        $collect17->setCreatedAt($now);
        $collect17->setUpdatedAt($now);
        $manager->persist($collect17);

        $collect18 = new Collect();
        $collect18->setUtilisateur($utilisateur3);
        $collect18->setJeuVideo($jeu12);
        $collect18->setStatut(StatutJeuEnum::SOUHAITE);
        $collect18->setDateModifStatut(new \DateTime('2026-02-10 11:30:00'));
        $collect18->setCommentaire('Envie d\'y jouer cet été');
        $collect18->setCreatedAt($now);
        $collect18->setUpdatedAt($now);
        $manager->persist($collect18);

        $collect19 = new Collect();
        $collect19->setUtilisateur($utilisateur4);
        $collect19->setJeuVideo($jeu3);
        $collect19->setStatut(StatutJeuEnum::EN_COURS);
        $collect19->setDateModifStatut(new \DateTime('2025-09-14 21:00:00'));
        $collect19->setPrixAchat('0.00');
        $collect19->setDateAchat(new \DateTime('2024-02-01'));
        $collect19->setCommentaire('Free-to-play');
        $collect19->setCreatedAt($now);
        $collect19->setUpdatedAt($now);
        $manager->persist($collect19);

        $collect20 = new Collect();
        $collect20->setUtilisateur($utilisateur4);
        $collect20->setJeuVideo($jeu4);
        $collect20->setStatut(StatutJeuEnum::TERMINE);
        $collect20->setDateModifStatut(new \DateTime('2024-12-01 16:00:00'));
        $collect20->setPrixAchat('29.99');
        $collect20->setDateAchat(new \DateTime('2024-06-18'));
        $collect20->setCreatedAt($now);
        $collect20->setUpdatedAt($now);
        $manager->persist($collect20);

        $collect21 = new Collect();
        $collect21->setUtilisateur($utilisateur4);
        $collect21->setJeuVideo($jeu5);
        $collect21->setStatut(StatutJeuEnum::PLATINE);
        $collect21->setDateModifStatut(new \DateTime('2024-07-04 14:00:00'));
        $collect21->setPrixAchat('9.99');
        $collect21->setDateAchat(new \DateTime('2024-05-20'));
        $collect21->setCommentaire('Tous les succès débloqués');
        $collect21->setCreatedAt($now);
        $collect21->setUpdatedAt($now);
        $manager->persist($collect21);

        $collect22 = new Collect();
        $collect22->setUtilisateur($utilisateur4);
        $collect22->setJeuVideo($jeu16);
        $collect22->setStatut(StatutJeuEnum::POSSEDE);
        $collect22->setDateModifStatut(new \DateTime('2025-02-11 10:15:00'));
        $collect22->setPrixAchat('14.99');
        $collect22->setDateAchat(new \DateTime('2025-02-11'));
        $collect22->setCreatedAt($now);
        $collect22->setUpdatedAt($now);
        $manager->persist($collect22);

        $collect23 = new Collect();
        $collect23->setUtilisateur($utilisateur4);
        $collect23->setJeuVideo($jeu20);
        $collect23->setStatut(StatutJeuEnum::ABANDONNE);
        $collect23->setDateModifStatut(new \DateTime('2025-06-09 13:50:00'));
        $collect23->setPrixAchat('19.99');
        $collect23->setDateAchat(new \DateTime('2024-03-03'));
        $collect23->setCreatedAt($now);
        $collect23->setUpdatedAt($now);
        $manager->persist($collect23);

        $collect24 = new Collect();
        $collect24->setUtilisateur($utilisateur4);
        $collect24->setJeuVideo($jeu26);
        $collect24->setStatut(StatutJeuEnum::EN_COURS);
        $collect24->setDateModifStatut(new \DateTime('2026-01-28 19:30:00'));
        $collect24->setPrixAchat('44.99');
        $collect24->setDateAchat(new \DateTime('2025-11-28'));
        $collect24->setCommentaire('Mode multi très fun');
        $collect24->setCreatedAt($now);
        $collect24->setUpdatedAt($now);
        $manager->persist($collect24);

        $collect25 = new Collect();
        $collect25->setUtilisateur($utilisateur5);
        $collect25->setJeuVideo($jeu5);
        $collect25->setStatut(StatutJeuEnum::TERMINE);
        $collect25->setDateModifStatut(new \DateTime('2025-07-19 17:20:00'));
        $collect25->setPrixAchat('12.99');
        $collect25->setDateAchat(new \DateTime('2024-11-02'));
        $collect25->setCommentaire('Super histoire');
        $collect25->setCreatedAt($now);
        $collect25->setUpdatedAt($now);
        $manager->persist($collect25);

        $collect26 = new Collect();
        $collect26->setUtilisateur($utilisateur5);
        $collect26->setJeuVideo($jeu30);
        $collect26->setStatut(StatutJeuEnum::POSSEDE);
        $collect26->setDateModifStatut(new \DateTime('2025-10-10 20:00:00'));
        $collect26->setPrixAchat('24.99');
        $collect26->setDateAchat(new \DateTime('2025-10-10'));
        $collect26->setCreatedAt($now);
        $collect26->setUpdatedAt($now);
        $manager->persist($collect26);

        $manager->flush();
    }
}
