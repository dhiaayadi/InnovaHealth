<?php

namespace App\Entity;

use App\Repository\InscriptionFormationRepository;
use Doctrine\ORM\Mapping as ORM;
use App\Entity\Formation;
use Symfony\Component\Validator\Constraints as Assert; 
#[ORM\Entity(repositoryClass: InscriptionFormationRepository::class)]
class InscriptionFormation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;
    
    #[ORM\ManyToOne(targetEntity: Formation::class, inversedBy: 'inscriptions')]
#[ORM\JoinColumn(nullable: true)]
private ?Formation $formation = null;

    #[Assert\NotBlank(message:"Veuillez saisir le nom.")]
    #[ORM\Column(type: "string", length: 255,nullable:true)]
    
    private ?string $nom=null;

    #[Assert\NotBlank(message:"Veuillez saisir le prenom.")]
    #[ORM\Column(type: "string", length: 255,nullable:true)]
   
    private ?string $prenom=null;

  
    #[ORM\Column(type: "string", length: 255,nullable:true)]
    private ?string $email=null;

    #[ORM\Column(type: "string", length: 15)]
    #[Assert\NotBlank(message: "Le téléphone est obligatoire.")] // Le téléphone ne doit pas être vide
    #[Assert\Regex(
        pattern: "/^[0-9]{8}$/",
        message: "Le téléphone doit contenir exactement 8 chiffres."
    )] // Validation du téléphone (8chiffres)
    private string $telephone;
    // Getters and Setters
    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getFormation(): ?Formation
    {
        return $this->formation;
    }

    public function setFormation(?Formation $formation): self
    {
        $this->formation = $formation;  // Correction ici, utilisation de $formation avec une minuscule
        return $this;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(?string $nom): self
    {
        $this->nom = $nom;
        return $this;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(?string $prenom): self
    {
        $this->prenom = $prenom;
        return $this;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(?string $email): self
    {
        $this->email = $email;
        return $this;
    }

    public function getTelephone(): string
    {
        return $this->telephone;
    }

    public function setTelephone(?string $telephone): self
    {
        $this->telephone = $telephone;
        return $this;
    }

    public function __toString(): string
    {
        return $this->nom;
    }

}
