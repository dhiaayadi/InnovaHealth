<?php
// src/Validator/Constraints/UniqueTelephoneNumber.php
namespace App\Validator\Constraints;

use Symfony\Component\Validator\Constraint;

/**
 * @Annotation
 */
class UniqueTelephoneNumber extends Constraint
{
    public $message = 'Le numéro de téléphone {{ value }} est déjà utilisé.';
}