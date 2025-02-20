<?php

namespace App\Entity;

use App\Repository\FormationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;


#[ORM\Entity(repositoryClass: FormationRepository::class)]
#[UniqueEntity(fields: ['Titre'], message: 'Cette formation existe déjà.')]
class Formation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $image = null;
   
    
    #[Assert\NotBlank(message:"Veuillez saisir le titre.")]
    #[ORM\Column(length: 255)]
    private ?string $Titre = null;
    
    #[Assert\NotBlank(message:"Veuillez saisir la description.")]
    #[ORM\Column(type: Types::TEXT)]
    private ?string $Description = null;

    #[Assert\NotBlank(message:"Veuillez saisir la date debut.")]
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $dateDebut = null;

    #[Assert\GreaterThanOrEqual(
        propertyPath: "dateDebut",
        message: "La date de fin doit être supérieure ou égale à la date de début."
    )]
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $dateFin = null;
    #[Assert\NotBlank(message:"Veuillez saisir le lieu.")]
    #[ORM\Column(length: 255)]
    private ?string $lieu = null;

    #[Assert\NotBlank(message:"Veuillez saisir le prix.")]
    #[Assert\Positive(message:"Veuillez saisir une valeur positive.")]
    #[ORM\Column]
    private ?int $prix = null;

    #[Assert\NotBlank(message:"Veuillez saisir la categorie.")]
    #[ORM\ManyToOne(targetEntity: Categorie::class, inversedBy: 'formations')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Categorie $categorie = null;
    
    /**
     * @var Collection<int, User>
     */
    #[ORM\ManyToMany(targetEntity: User::class, inversedBy: 'formations')]
    private Collection $user;


    public function __construct()
    {
        $this->dateDebut = new \DateTime();  // Default value to current time
        $this->dateFin = new \DateTime();    // Default value to current time
        $this->user = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }
    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(?string $image): self
    {
        $this->image = $image;
        return $this;
    }

    public function getTitre(): ?string
    {
        return $this->Titre;
    }

    public function setTitre(string $Titre): static
    {
        $this->Titre = $Titre;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->Description;
    }

    public function setDescription(string $Description): static
    {
        $this->Description = $Description;

        return $this;
    }

    public function getDateDebut(): ?\DateTimeInterface
    {
        return $this->dateDebut;
    }

    public function setDateDebut(\DateTimeInterface $dateDebut): static
    {
        $this->dateDebut = $dateDebut;

        return $this;
    }

    public function getDateFin(): ?\DateTimeInterface
    {
        return $this->dateFin;
    }

    public function setDateFin(\DateTimeInterface $dateFin): static
    {
        $this->dateFin = $dateFin;

        return $this;
    }

    public function getLieu(): ?string
    {
        return $this->lieu;
    }

    public function setLieu(string $lieu): static
    {
        $this->lieu = $lieu;

        return $this;
    }

    public function getPrix(): ?int
    {
        return $this->prix;
    }

    public function setPrix(int $prix): static
    {
        $this->prix = $prix;

        return $this;
    }

    public function getCategorie(): ?Categorie
    {
        return $this->categorie;
    }

    public function setCategorie(?Categorie $categorie): static
    {
        $this->categorie = $categorie;

        return $this;
    }

    /**
     * @return Collection<int, User>
     */
    public function getUser(): Collection
    {
        return $this->user;
    }

    public function addUser(User $user): static
    {
        if (!$this->user->contains($user)) {
            $this->user->add($user);
        }

        return $this;
    }

    public function removeUser(User $user): static
    {
        $this->user->removeElement($user);

        return $this;
    }
    public function __toString(): string
    {
        return $this->Titre;
    }

}
