<?php

require_once 'Video.php';
require_once 'Playlist.php';

class Utilisateur
{
    private string $id;
    private string $nom;
    private string $email;
    private DateTime $dateInscription;
    private bool $abonnementActif;
    
    private array $historique = [];
    
    private array $playlists = [];

    public function __construct(string $id, string $nom, string $email, DateTime $dateInscription, bool $abonnementActif)
    {
        $this->setId($id);
        $this->setNom($nom);
        $this->setEmail($email);
        $this->setDateInscription($dateInscription);
        $this->setAbonnementActif($abonnementActif);
    }

    public function getId(): string { return $this->id; }
    public function getNom(): string { return $this->nom; }
    public function getEmail(): string { return $this->email; }
    public function getDateInscription(): DateTime { return $this->dateInscription; }
    public function isAbonnementActif(): bool { return $this->abonnementActif; }
    public function getHistorique(): array { return $this->historique; }
    public function getPlaylists(): array { return $this->playlists; }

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

    public function setEmail(string $email): void
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Email invalide');
        }
        $this->email = $email;
    }

    public function setDateInscription(DateTime $dateInscription): void
    {
        $this->dateInscription = $dateInscription;
    }

    public function setAbonnementActif(bool $actif): void
    {
        $this->abonnementActif = $actif;
    }

    public function ajouterHistorique(Video $video): void
    {
        foreach ($this->historique as $v) {
            if ($v->getId() === $video->getId()) {
                return;
            }
        }
        $this->historique[] = $video;
    }

    public function creerPlaylist(string $nom): Playlist
    {
        $playlist = new Playlist(uniqid('pl'), $nom, '', $this->id, new DateTime());
        $this->playlists[] = $playlist;
        return $playlist;
    }

    public function afficherProfil(): string
    {
        return sprintf("Utilisateur %s (%s) - inscrit le %s\n",
            $this->nom,
            $this->email,
            $this->dateInscription->format('Y-m-d')
        );
    }

    public function afficherHistorique(int $limit = 10): string
    {
        $slice = array_slice(array_reverse($this->historique), 0, $limit);
        $out = '';
        foreach ($slice as $v) {
            $out .= $v->afficherDetails() . "\n";
        }
        return $out;
    }
}
