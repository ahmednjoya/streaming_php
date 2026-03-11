<?php

require_once 'Video.php';

class Playlist
{
    private string $id;
    private string $nom;
    private string $description;
    private string $createurId;
    private DateTime $dateCreation;
    
    private array $videos = [];

    public function __construct(string $id, string $nom, string $description, string $createurId, DateTime $dateCreation)
    {
        $this->setId($id);
        $this->setNom($nom);
        $this->setDescription($description);
        $this->setCreateurId($createurId);
        $this->setDateCreation($dateCreation);
    }

    public function getId(): string { return $this->id; }
    public function getNom(): string { return $this->nom; }
    public function getDescription(): string { return $this->description; }
    public function getCreateurId(): string { return $this->createurId; }
    public function getDateCreation(): DateTime { return $this->dateCreation; }
    public function getVideos(): array { return $this->videos; }

    public function setId(string $id): void
    {
        if (empty($id)) {
            throw new InvalidArgumentException('ID vide');
        }
        $this->id = $id;
    }
    public function setNom(string $nom): void
    {
        if (empty($nom)) {
            throw new InvalidArgumentException('Nom vide');
        }
        $this->nom = $nom;
    }
    public function setDescription(string $description): void
    {
        $this->description = $description;
    }
    public function setCreateurId(string $createurId): void
    {
        $this->createurId = $createurId;
    }
    public function setDateCreation(DateTime $dateCreation): void
    {
        $this->dateCreation = $dateCreation;
    }

    public function ajouterVideo(Video $video): void
    {
        foreach ($this->videos as $v) {
            if ($v->getId() === $video->getId()) {
                return;
            }
        }
        $this->videos[] = $video;
    }

    public function supprimerVideo(string $videoId): bool
    {
        foreach ($this->videos as $i => $v) {
            if ($v->getId() === $videoId) {
                array_splice($this->videos, $i, 1);
                return true;
            }
        }
        return false;
    }

    public function getNombreVideos(): int
    {
        return count($this->videos);
    }

    public function getDureeTotale(): int
    {
        $sum = 0;
        foreach ($this->videos as $v) {
            $sum += $v->getDuree();
        }
        return $sum;
    }

    public function afficherDetails(): string
    {
        return sprintf("Playlist %s (%d vidéos, %d min)\n",
            $this->nom,
            $this->getNombreVideos(),
            $this->getDureeTotale()
        );
    }
}
