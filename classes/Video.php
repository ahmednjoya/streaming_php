<?php

abstract class Video
{
    private string $id;
    private string $titre;
    private string $description;
    private int $duree;
    private int $anneePublication;
    private string $realisateur;
    private string $genre;
    private float $notation;
    private string $urlAffiche;
    private DateTime $dateAjout;

    public const GENRES = [
        'Action','Comédie','Drame','Fantastique','Horreur','Science-fiction','Documentaire','Animation'
    ];

    abstract public function afficherDetails(): string;
    abstract public function getType(): string;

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
        DateTime $dateAjout
    ) {
        $this->setId($id);
        $this->setTitre($titre);
        $this->setDescription($description);
        $this->setDuree($duree);
        $this->setAnneePublication($anneePublication);
        $this->setRealisateur($realisateur);
        $this->setGenre($genre);
        $this->setNotation($notation);
        $this->setUrlAffiche($urlAffiche);
        $this->setDateAjout($dateAjout);
    }

    // getters
    public function getId(): string { return $this->id; }
    public function getTitre(): string { return $this->titre; }
    public function getDescription(): string { return $this->description; }
    public function getDuree(): int { return $this->duree; }
    public function getAnneePublication(): int { return $this->anneePublication; }
    public function getRealisateur(): string { return $this->realisateur; }
    public function getGenre(): string { return $this->genre; }
    public function getNotation(): float { return $this->notation; }
    public function getUrlAffiche(): string { return $this->urlAffiche; }
    public function getDateAjout(): DateTime { return $this->dateAjout; }

    // setters with validation
    public function setId(string $id): void
    {
        if (empty($id)) {
            throw new InvalidArgumentException('ID vide');
        }
        $this->id = $id;
    }

    public function setTitre(string $titre): void
    {
        if (empty($titre)) {
            throw new InvalidArgumentException('Titre vide');
        }
        $this->titre = $titre;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function setDuree(int $duree): void
    {
        if ($duree < 0) {
            throw new InvalidArgumentException('Durée négative');
        }
        $this->duree = $duree;
    }

    public function setAnneePublication(int $anneePublication): void
    {
        if ($anneePublication < 1800) {
            throw new InvalidArgumentException('Année invalide');
        }
        $this->anneePublication = $anneePublication;
    }

    public function setRealisateur(string $realisateur): void
    {
        $this->realisateur = $realisateur;
    }

    public function setGenre(string $genre): void
    {
        if (!in_array($genre, self::GENRES, true)) {
            throw new InvalidArgumentException('Genre non autorisé');
        }
        $this->genre = $genre;
    }

    public function setNotation(float $notation): void
    {
        if ($notation < 0 || $notation > 5) {
            throw new InvalidArgumentException('Notation hors limites');
        }
        $this->notation = $notation;
    }

    public function setUrlAffiche(string $urlAffiche): void
    {
        $this->urlAffiche = $urlAffiche;
    }

    public function setDateAjout(DateTime $dateAjout): void
    {
        $this->dateAjout = $dateAjout;
    }

    public function formaterDuree(): string
    {
        if ($this->duree >= 60) {
            $h = intdiv($this->duree, 60);
            $m = $this->duree % 60;
            return $h . 'h' . ($m > 0 ? $m : '') . 'min';
        }
        return $this->duree . 'min';
    }
}
