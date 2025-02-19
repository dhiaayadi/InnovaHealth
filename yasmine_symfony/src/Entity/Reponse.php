<?php

namespace App\Entity;

use App\Repository\ReponseRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Doctrine\DBAL\Types\Types;

#[ORM\Entity(repositoryClass: ReponseRepository::class)]
class Reponse
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

   

    #[ORM\ManyToOne(inversedBy: 'reponses')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Reclamation $reclamations = null;
    #[ORM\Column(type: Types::DATE_MUTABLE)]

#[Assert\GreaterThan("now", message: "La date doit être postérieure à aujourd'hui")]
    private ?\DateTimeInterface $date = null;

    




   
    
      

      #[ORM\Column(length: 255)]
    #[Assert\NotNull (message: "Il faut remplire ce chemp")]

    private ?string $contenuReponse = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    

     public function getContenuReponse(): ?string
    {
        return $this->contenuReponse;
    }

    public function setContenuReponse(string $contenuReponse): self
    {
        $this->contenuReponse = $contenuReponse;

        return $this;
    }
    public function getDate(): ?\DateTimeInterface
    {
        return $this->date;
    }

    public function setDate(\DateTimeInterface $date): self
    {
        $this->date = $date;

        return $this;
    }

    public function getReclamations(): ?reclamation
    {
        return $this->reclamations;
    }

    public function setReclamations(?reclamation $s): self
    {
        $this->reclamations = $s;

        return $this;
   }

    


   
   
}
