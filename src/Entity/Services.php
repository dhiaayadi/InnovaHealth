<?php

namespace App\Entity;

use Symfony\Component\Validator\Constraints as Assert;
use App\Repository\ServicesRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ServicesRepository::class)]
class Services
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 255)]
    #[Assert\NotBlank(message: "Le nom ne peut pas être vide.")]
    #[Assert\Length(max: 255, maxMessage: "Le nom ne peut pas dépasser {{ limit }} caractères.")]
    private ?string $nom = null;

    #[ORM\Column(type: 'string', length: 255)]
    #[Assert\NotBlank(message: "Le contenu ne peut pas être vide.")]
    #[Assert\Length(max: 255, maxMessage: "Le contenu ne peut pas dépasser {{ limit }} caractères.")]
    private ?string $content = null;

    #[ORM\Column(type: 'date')]
    #[Assert\NotBlank(message: "La date de création ne peut pas être vide.")]
    #[Assert\Type("\DateTimeInterface", message: "La date de création doit être une date valide.")]
    private ?\DateTimeInterface $created = null;

    #[ORM\OneToMany(mappedBy: 'services', targetEntity: RendezVous::class, orphanRemoval: true)]
    private Collection $rendezVouss;

    #[ORM\Column(type: 'date', nullable: true)]
    #[Assert\Type("\DateTimeInterface", message: "La date de mise à jour doit être une date valide.")]
    private ?\DateTimeInterface $updated = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255, maxMessage: "La catégorie ne peut pas dépasser {{ limit }} caractères.")]
    private ?string $categorie = null;

    #[ORM\Column(type: 'boolean')]
    private bool $dispoDomicile = false;

    #[ORM\Column(type: 'integer')]
    #[Assert\NotBlank(message: "La durée ne peut pas être vide.")]
    #[Assert\Positive(message: "La durée doit être un nombre positif.")]
    private ?int $duree = null;

    #[ORM\Column(type: 'integer')]
    #[Assert\NotBlank(message: "Le prix ne peut pas être vide.")]
    #[Assert\Positive(message: "Le prix doit être un nombre positif.")]
    private ?int $prix = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255, maxMessage: "Le nom de l'image ne peut pas dépasser {{ limit }} caractères.")]
    private ?string $image = null;

    public function __construct()
    {
        $this->rendezVouss = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): self
    {
        $this->nom = $nom;
        return $this;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function setContent(string $content): self
    {
        $this->content = $content;
        return $this;
    }

    public function getCreated(): ?\DateTimeInterface
    {
        return $this->created;
    }

    public function setCreated(\DateTimeInterface $created): self
    {
        $this->created = $created;
        return $this;
    }

    public function getUpdated(): ?\DateTimeInterface
    {
        return $this->updated;
    }

    public function setUpdated(?\DateTimeInterface $updated): self
    {
        $this->updated = $updated;
        return $this;
    }

    public function getCategorie(): ?string
    {
        return $this->categorie;
    }

    public function setCategorie(?string $categorie): self
    {
        $this->categorie = $categorie;
        return $this;
    }

    public function isDispoDomicile(): bool
    {
        return $this->dispoDomicile;
    }

    public function setDispoDomicile(bool $dispoDomicile): self
    {
        $this->dispoDomicile = $dispoDomicile;
        return $this;
    }

    public function getDuree(): ?int
    {
        return $this->duree;
    }

    public function setDuree(int $duree): self
    {
        $this->duree = $duree;
        return $this;
    }

    public function getPrix(): ?int
    {
        return $this->prix;
    }

    public function setPrix(int $prix): self
    {
        $this->prix = $prix;
        return $this;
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

    /**
     * @return Collection<int, RendezVous>
     */
    public function getRendezVouss(): Collection
    {
        return $this->rendezVouss;
    }

    public function addRendezVous(RendezVous $rendezVous): self
    {
        if (!$this->rendezVouss->contains($rendezVous)) {
            $this->rendezVouss->add($rendezVous);
            $rendezVous->setServices($this);
        }

        return $this;
    }

    public function removeRendezVous(RendezVous $rendezVous): self
    {
        if ($this->rendezVouss->removeElement($rendezVous)) {
            if ($rendezVous->getServices() === $this) {
                $rendezVous->setServices(null);
            }
        }

        return $this;
    }
}