<?php

class Commentaire{
    private int $id_commentaire;
    private string $contenu;
    private int $id_membre;
    private int $id_piste;
    private ?string $date_publication;

    public function __construct(int $id_commentaire, string $contenu, int $id_membre, int $id_piste, ?string $date_publication = null)
    {
        $this->id_commentaire = $id_commentaire;
        $this->contenu = $contenu;
        $this->id_membre = $id_membre;
        $this->id_piste = $id_piste;
        $this->date_publication = $date_publication;
    }

    public function getId_commentaire(): int
    {
        return $this->id_commentaire;
    }

    public function getContenu(): string
    {
        return $this->contenu;
    }

    public function getId_membre(): int
    {
        return $this->id_membre;
    }

    public function getId_piste(): int
    {
        return $this->id_piste;
    }

    public function getDatePublication(): ?string
    {
        return $this->date_publication;
    }

    public static function origin(array $commentaireArray): self{
        return new self(
            (int) $commentaireArray['id_commentaire'],
            $commentaireArray['contenu'],
            (int) $commentaireArray['id_membre'],
            (int) $commentaireArray['id_piste'],
            $commentaireArray['date_publication']
        );
    }
}