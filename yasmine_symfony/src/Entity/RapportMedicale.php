<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity()]
class RapportMedicale
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: "integer")]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: DossierMedicale::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?DossierMedicale $dossierMedicale = null;

    #[ORM\Column(type: "text")]
    #[Assert\NotBlank(message: "Le prescription de l'évaluation ne peut pas être vide.")]
    #[Assert\Length(
        min: 10,
        max: 1000,
        minMessage: "La prescription doit contenir au moins {{ limit }} caractères.",
        maxMessage: "La prescription ne peut pas dépasser {{ limit }} caractères."
    )]
    private ?string $prescription = null;

    #[ORM\Column(type: "datetime")]
    #[Assert\NotNull(message: "La date de création ne peut pas être vide.")]
    #[Assert\LessThanOrEqual(
        "now",
        message: "La date de création ne peut pas être dans le futur."
    )]
    private ?\DateTimeInterface $created = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Length(
        max: 255,
        maxMessage: "Le diagnostic ne peut pas dépasser {{ limit }} caractères."
    )]
    #[Assert\Regex(
        pattern: "/^[a-zA-Z0-9\s\-.,]+$/",
        message: "Le diagnostic ne peut contenir que des lettres, des chiffres, des espaces, des tirets et des points."
    )]
    private ?string $diagnostic = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Length(
        max: 255,
        maxMessage: "Les notes du médecin ne peuvent pas dépasser {{ limit }} caractères."
    )]
    #[Assert\Regex(
        pattern: "/^[a-zA-Z0-9\s\-.,]+$/",
        message: "Les notes du médecin ne peuvent contenir que des lettres, des chiffres, des espaces, des tirets et des points."
    )]
    private ?string $notesMedcin = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\File(
        maxSize: "5M",
        mimeTypes: ["application/pdf", "image/jpeg", "image/png"],
        mimeTypesMessage: "Veuillez télécharger un fichier PDF, JPEG ou PNG valide.",
        maxSizeMessage: "Le fichier ne peut pas dépasser {{ limit }}."
    )]
    private ?string $fichierJoint = null;
    

   

    



    public function getDiagnostic(): ?string
    {
        return $this->diagnostic;
    }

    public function setDiagnostic(?string $diagnostic): self
    {
        $this->diagnostic = $diagnostic;
        return $this;
    }

    public function getNotesMedcin(): ?string
    {
        return $this->notesMedcin;
    }

    public function setNotesMedcin(?string $notesMedcin): self
    {
        $this->notesMedcin = $notesMedcin;
        return $this;
    }

    public function getFichierJoint(): ?string
    {
        return $this->fichierJoint;
    }

    public function setFichierJoint(?string $fichierJoint): self
    {
        $this->fichierJoint = $fichierJoint;
        return $this;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPrescription(): ?string
    {
        return $this->prescription;
    }

    public function setPrescription(string $prescription): self
    {
        $this->prescription = $prescription;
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

   

    

    
    public function getDossierMedicale(): ?DossierMedicale
{
    return $this->dossierMedicale;
}

public function setDossierMedicale(?DossierMedicale $dossierMedicale): self
{
    $this->dossierMedicale = $dossierMedicale;
    return $this;
}

}
