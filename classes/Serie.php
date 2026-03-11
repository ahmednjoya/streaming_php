<?php

require_once 'Video.php';
require_once 'Episode.php';

class Serie extends Video
{
    private int $nombreSaisons;
    private string $statut;
    /** @var Episode[] */
    private array $episodes = [];

    public function __construct(
        string $id,
        string $titre,
        string $description,
        int $duree,
        int $anneePublication,
        string $realisateur,
        string $genre,
        float $notation,
        string $urlAffiche,
        DateTime $dateAjout,
        int $nombreSaisons,
        string $statut
    ) {
        parent::__construct(
            $id,$titre,$description,$duree,$anneePublication,
            $realisateur,$genre,$notation,$urlAffiche,$dateAjout
        );
        $this->setNombreSaisons($nombreSaisons);
        $this->setStatut($statut);
    }

    public function getNombreSaisons(): int { return $this->nombreSaisons; }
    public function getStatut(): string { return $this->statut; }
    public function getEpisodes(): array { return $this->episodes; }

    public function setNombreSaisons(int $nombreSaisons): void
    {
        if ($nombreSaisons < 0) {
            throw new InvalidArgumentException('Nombre de saisons négatif');
        }
        $this->nombreSaisons = $nombreSaisons;
    }

    public function setStatut(string $statut): void
    {
        $valid = ['En cours','Terminée','Annulée'];
        if (!in_array($statut, $valid, true)) {
            throw new InvalidArgumentException('Statut invalide');
        }
        $this->statut = $statut;
    }

    public function ajouterEpisode(Episode $episode): void
    {
        foreach ($this->episodes as $ep) {
            if ($ep->getNumero() === $episode->getNumero()) {
                return;
            }
        }
        $this->episodes[] = $episode;
    }

    public function supprimerEpisode(int $numero): bool
    {
        foreach ($this->episodes as $i => $ep) {
            if ($ep->getNumero() === $numero) {
                array_splice($this->episodes, $i, 1);
                return true;
            }
        }
        return false;
    }

    public function getNombreEpisodes(): int
    {
        return count($this->episodes);
    }

    public function getDureeTotale(): int
    {
        $sum = 0;
        foreach ($this->episodes as $ep) {
            $sum += $ep->getDuree();
        }
        return $sum;
    }

    public function listerEpisodes(): string
    {
        $out = '';
        foreach ($this->episodes as $ep) {
            $out .= $ep->afficherDetails() . "\n";
        }
        return $out;
    }

    public function afficherDetails(): string
    {
        return sprintf("Série: %s (%d) - %d épisodes - %s\n",
            $this->getTitre(), $this->getAnneePublication(), $this->getNombreEpisodes(), $this->getStatut()
        );
    }

    public function getType(): string
    {
        return 'Serie';
    }
}
