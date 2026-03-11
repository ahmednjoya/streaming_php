<?php

require_once 'Video.php';

class Catalogue
{
    /** @var Video[] */
    private array $videos = [];

    public function ajouter(Video $video): void
    {
        foreach ($this->videos as $v) {
            if ($v->getId() === $video->getId()) {
                return;
            }
        }
        $this->videos[] = $video;
    }

    public function supprimer(string $id): bool
    {
        foreach ($this->videos as $i => $v) {
            if ($v->getId() === $id) {
                array_splice($this->videos, $i, 1);
                return true;
            }
        }
        return false;
    }

    public function lister(): string
    {
        $out = '';
        foreach ($this->videos as $v) {
            $out .= $v->afficherDetails() . "\n";
        }
        return $out;
    }
}
