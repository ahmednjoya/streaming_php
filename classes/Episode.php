<?php

class Episode
{
    private int $numero;
    private string $titre;
    private string $description;
    private int $duree;
    private DateTime $dateDiffusion;

    public function __construct(int $numero, string $titre, string $description, int $duree, DateTime $dateDiffusion)
    {
        $this->setNumero($numero);
        $this->setTitre($titre);
        $this->setDescription($description);
        $this->setDuree($duree);
        $this->setDateDiffusion($dateDiffusion);
    }

    public function getNumero(): int { return $this->numero; }
    public function getTitre(): string { return $this->titre; }
    public function getDescription(): string { return $this->description; }
    public function getDuree(): int { return $this->duree; }
    public function getDateDiffusion(): DateTime { return $this->dateDiffusion; }

    public function setNumero(int $numero): void
    {
        if ($numero < 1) {
            throw new InvalidArgumentException('Numéro invalide');
        }
        $this->numero = $numero;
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
    public function setDateDiffusion(DateTime $dateDiffusion): void
    {
        $this->dateDiffusion = $dateDiffusion;
    }

    public function formaterDuree(): string
    {
        return $this->duree . 'min';
    }

    public function afficherDetails(): string
    {
        return sprintf("Épisode %d: %s (%s)", $this->numero, $this->titre, $this->formaterDuree());
    }
}
