<?php
require_once __DIR__ . '/classes/film.php';
require_once __DIR__ . '/classes/serie.php';
require_once __DIR__ . '/classes/episode.php';
require_once __DIR__ . '/classes/utilisateur.php';
require_once __DIR__ . '/classes/playlist.php';

$film = new Film('f1', 'Un long métrage', 'Description...', 120, 2021, 'Réalisateur', 'Drame', 4.5, 'http://affiche', new DateTime(), 1000000, 5000000, 'Français');
echo $film->afficherDetails();

$serie = new Serie('s1', 'Une série', 'Desc...', 45, 2020, 'Réalisateur', 'Comédie', 3.8, 'http://affiche', new DateTime(), 3, 'En cours');
$episode = new Episode(1, 'Pilot', 'Première épisode', 45, new DateTime('2020-01-01'));
$serie->ajouterEpisode($episode);
echo $serie->afficherDetails();

$user = new Utilisateur('u1', 'Alice', 'alice@example.com', new DateTime(), true);
$user->ajouterHistorique($film);
$user->ajouterHistorique($serie);
echo $user->afficherProfil();

tmp_playlist:
$pl = $user->creerPlaylist('favorites');
$pl->ajouterVideo($film);
echo $pl->afficherDetails();
