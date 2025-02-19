<?php
// src/Validator/Constraints/UniqueTelephoneNumberValidator.php
namespace App\Validator\Constraints;

use App\Entity\Utilisateur;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Form\Exception\UnexpectedTypeException;

class UniqueTelephoneNumberValidator extends ConstraintValidator
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function validate($value, Constraint $constraint)
    {
        if (!$constraint instanceof UniqueTelephoneNumber) {
            throw new UnexpectedTypeException($constraint, UniqueTelephoneNumber::class);
        }

        // Vérifiez si le numéro de téléphone existe déjà dans la base de données
        $existingUser = $this->entityManager->getRepository(Utilisateur::class)->findOneBy(['numerotelephone' => $value]);

        if ($existingUser) {
            $this->context->buildViolation($constraint->message)
                ->setParameter('{{ value }}', $value)
                ->addViolation();
        }
    }
}