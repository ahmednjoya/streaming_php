<?php

require_once 'Video.php';

class Film extends Video
{
    private float $budget;
    private float $boxOffice;
    private string $langueOriginale;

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
        float $budget,
        float $boxOffice,
        string $langueOriginale
    ) {
        parent::__construct(
            $id,$titre,$description,$duree,$anneePublication,
            $realisateur,$genre,$notation,$urlAffiche,$dateAjout
        );
        $this->setBudget($budget);
        $this->setBoxOffice($boxOffice);
        $this->setLangueOriginale($langueOriginale);
    }

    public function getBudget(): float { return $this->budget; }
    public function getBoxOffice(): float { return $this->boxOffice; }
    public function getLangueOriginale(): string { return $this->langueOriginale; }

    public function setBudget(float $budget): void
    {
        if ($budget < 0) {
            throw new InvalidArgumentException('Budget négatif');
        }
        $this->budget = $budget;
    }

    public function setBoxOffice(float $boxOffice): void
    {
        if ($boxOffice < 0) {
            throw new InvalidArgumentException('Box office négatif');
        }
        $this->boxOffice = $boxOffice;
    }

    public function setLangueOriginale(string $langueOriginale): void
    {
        $this->langueOriginale = $langueOriginale;
    }

    public function afficherDetails(): string
    {
        return sprintf("Film: %s (%d) - %s - %s - Budget: %.2f, BoxOffice: %.2f\n",
            $this->getTitre(), $this->getAnneePublication(), $this->formaterDuree(), $this->getGenre(),
            $this->budget, $this->boxOffice
        );
    }

    public function getType(): string
    {
        return 'Film';
    }

    public function calculerRentabilite(): float
    {
        if ($this->budget == 0) {
            return 0.0;
        }
        return ($this->boxOffice - $this->budget) / $this->budget * 100;
    }
}
