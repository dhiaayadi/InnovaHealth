<?php

namespace App\Entity;

use App\Repository\DossierMedicaleRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use App\Repository\CategorieRepository;


#[ORM\Entity(repositoryClass: DossierMedicaleRepository::class)]
class   DossierMedicale
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;
 
    #[Assert\NotBlank(message:"Veuillez saisir la date de création.")]
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $datecreation = null;

    #[ORM\OneToMany(mappedBy: 'dossierMedicale', targetEntity: RapportMedicale::class, orphanRemoval: true)]
    private Collection $rapportMedicales;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Le groupe sanguin ne peut pas être vide.")]
    #[Assert\Choice(
        choices: ["A+", "A-", "B+", "B-", "AB+", "AB-", "O+", "O-"],
        message: "Le groupe sanguin doit être l'une des valeurs suivantes : A+, A-, B+, B-, AB+, AB-, O+, O-."
    )]
    private ?string $GroupeSanguin = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotNull (message: "Il faut remplire ce chemp")]
    private ?string $image = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Length(
        max: 255,
        maxMessage: "Les allergies ne peuvent pas dépasser {{ limit }} caractères."
    )]
    #[Assert\Regex(
        pattern: "/^[a-zA-Z0-9\s\-.,]+$/",
        message: "Les allergies ne peuvent contenir que des lettres, des chiffres, des espaces, des tirets et des points."
    )]
    private ?string $allergies = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Length(
        max: 255,
        maxMessage: "Les antécédents médicaux ne peuvent pas dépasser {{ limit }} caractères."
    )]
    #[Assert\Regex(
        pattern: "/^[a-zA-Z0-9\s\-.,]+$/",
        message: "Les antécédents médicaux ne peuvent contenir que des lettres, des chiffres, des espaces, des tirets et des points."
    )]
    private ?string $antecedentsMedecaux = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Length(
        max: 255,
        maxMessage: "Les traitements actuels ne peuvent pas dépasser {{ limit }} caractères."
    )]
    #[Assert\Regex(
        pattern: "/^[a-zA-Z0-9\s\-.,]+$/",
        message: "Les traitements actuels ne peuvent contenir que des lettres, des chiffres, des espaces, des tirets et des points."
    )]
    private ?string $traitementsActuels = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Length(
        max: 255,
        maxMessage: "Les notes ne peuvent pas dépasser {{ limit }} caractères."
    )]
    #[Assert\Regex(
        pattern: "/^[a-zA-Z0-9\s\-.,]+$/",
        message: "Les notes ne peuvent contenir que des lettres, des chiffres, des espaces, des tirets et des points."
    )]
    private ?string $notes = null;




    public function getAllergies(): ?string
{
    return $this->allergies;
}

public function setAllergies(?string $allergies): self
{
    $this->allergies = $allergies;
    return $this;
}

public function getAntecedentsMedecaux(): ?string
{
    return $this->antecedentsMedecaux;
}

public function setAntecedentsMedecaux(?string $antecedentsMedecaux): self
{
    $this->antecedentsMedecaux = $antecedentsMedecaux;
    return $this;
}

public function getTraitementsActuels(): ?string
{
    return $this->traitementsActuels;
}

public function setTraitementsActuels(?string $traitementsActuels): self
{
    $this->traitementsActuels = $traitementsActuels;
    return $this;
}

public function getNotes(): ?string
{
    return $this->notes;
}

public function setNotes(?string $notes): self
{
    $this->notes = $notes;
    return $this;
}

    public function __construct()
    {
        $this->rapportMedicales = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    
     
    

   
 public function getDatecreation(): ?\DateTimeInterface
    {
        return $this->datecreation;
    }

    public function setDatecreation(\DateTimeInterface $datecreation): self
    {
        $this->datecreation = $datecreation;

        return $this;
    }
   
    
    



    

    
    /**
     * @return Collection<int, RapportMedicale>
     */
    public function getRapportMedicales(): Collection
    {
        return $this->rapportMedicales;
    }

    public function addCRapportMedicaleontrat( $rapportMedicale): self
    {
        if (!$this->rapportMedicales->contains($rapportMedicale)) {
            $this->rapportMedicales->add($rapportMedicale);
            $rapportMedicale->setDossierMedicale($this);
        }

        return $this;
    }

    public function removeCRapportMedicaleontrat( $rapportMedicale): self
    {
        if ($this->rapportMedicales->removeElement($rapportMedicale)) {
            // set the owning side to null (unless already changed)
            if ($rapportMedicale->getDossierMedicale() === $this) {
                $rapportMedicale->setDossierMedicale(null);
            }
        }

        return $this;
    }

    public function getGroupeSanguin(): ?string
    {
        return $this->GroupeSanguin;
    }

    public function setGroupeSanguin(string $GroupeSanguin): self
    {
        $this->GroupeSanguin = $GroupeSanguin;

        return $this;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(string $image): self
    {
        $this->image = $image;

        return $this;
    }

   

    

    
}
