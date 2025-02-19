<?php

namespace App\Form;

use App\Entity\DossierMedicale;


use App\Entity\RapportMedicale;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Karser\Recaptcha3Bundle\Form\Recaptcha3Type;
use Karser\Recaptcha3Bundle\Validator\Constraints\Recaptcha3;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\FileType;

use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;

class RapportMedicaleType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('dossierMedicale', EntityType::class, [
                'class' => DossierMedicale::class,
                'choice_label' => 'groupeSanguin',
            ])
            ->add('prescription')
            
           
            
            ->add('created', DateTimeType::class, [
                'widget' => 'single_text'
            ])
            ->add('diagnostic', TextType::class, [
                'label' => 'Diagnostic',
                'required' => false, // Rend le champ facultatif
            ])
            ->add('notesMedcin', TextType::class, [
                'label' => 'Notes du médecin',
                'required' => false, // Rend le champ facultatif
            ])
            ->add('fichierJoint', FileType::class, [
                'label' => 'Fichier joint',
                'required' => false, // Rend le champ facultatif
                'mapped' => false, // Ne pas mapper directement à l'entité
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => RapportMedicale::class,
        ]);
    }
}
