<?php

namespace App\Menu;

use Knp\Menu\Attribute\AsMenuBuilder;
use Knp\Menu\FactoryInterface;
use Knp\Menu\ItemInterface;

class MenuBuilder
{

    private $factory;

    public function __construct(FactoryInterface $factory){
        $this->factory = $factory;
    }

    #[AsMenuBuilder(name: 'main')]
    public function createMainMenu(array $options): ItemInterface
    {
        $menu = $this->factory->createItem('root');

        $menu->addChild('Accueil', ['route' => 'app_default']);

        $menuJeuxVideos = $menu->addChild('Jeux vidéo', ['extras' => ['route_prefix' => 'app_jeu_video']]);
        $menuJeuxVideos->addChild('Liste des jeux vidéos', ['route' => 'app_jeu_video_index']);
        $menuJeuxVideos->addChild('Ajouter', ['route' => 'app_jeu_video_new']);

        $menuGenres = $menu->addChild('Genres', ['extras' => ['route_prefix' => 'app_genre']]);
        $menuGenres->addChild('Liste des genres', ['route' => 'app_genre_index']);
        $menuGenres->addChild('Ajouter', ['route' => 'app_genre_new']);

        $menuEditeurs = $menu->addChild('Éditeurs', ['extras' => ['route_prefix' => 'app_editeur']]);
        $menuEditeurs->addChild('Liste des éditeurs', ['route' => 'app_editeur_index']);
        $menuEditeurs->addChild('Ajouter', ['route' => 'app_editeur_new']);

        $menuDeveloppeurs = $menu->addChild('Développeurs', ['extras' => ['route_prefix' => 'app_developpeur']]);
        $menuDeveloppeurs->addChild('Liste des développeurs', ['route' => 'app_developpeur_index']);
        $menuDeveloppeurs->addChild('Ajouter', ['route' => 'app_developpeur_new']);

        $menuUtilisateurs = $menu->addChild('Utilisateurs', ['extras' => ['route_prefix' => 'app_utilisateur']]);
        $menuUtilisateurs->addChild('Liste des utilisateurs', ['route' => 'app_utilisateur_index']);
        $menuUtilisateurs->addChild('Ajouter', ['route' => 'app_utilisateur_new']);

        $menuCollects = $menu->addChild('Collections', ['extras' => ['route_prefix' => 'app_collect']]);
        $menuCollects->addChild('Liste des collections', ['route' => 'app_collect_index']);
        $menuCollects->addChild('Ajouter', ['route' => 'app_collect_new']);

        return $menu;
    }
}
