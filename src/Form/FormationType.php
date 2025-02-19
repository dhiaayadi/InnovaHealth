<?php

namespace App\Form;

use App\Entity\Formation;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use DateTime;

class FormationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('Titre')
            ->add('Description')
            ->add('dateDebut', DateType::class, [
                'widget' => 'single_text',
                'html5' => true,
                'attr' => ['min' => (new DateTime())->format('Y-m-d')],
            ])
            ->add('dateFin', DateType::class, [
                'widget' => 'single_text',
                'html5' => true,
                'attr' => ['min' => (new DateTime())->format('Y-m-d')],
            ])
            ->add('lieu')
            ->add('prix')
            ->add('categorie', EntityType::class, [
                'class' => \App\Entity\Categorie::class,  // Correctly reference the entity class
                'placeholder' => 'Sélectionner une formation',  // Optional: add default text
                'label' => 'Catégorie',
                'attr' => ['class' => 'form-control'],
            ])
            
            
            ->add('image', FileType::class, [
                'required' => true,
                'label' => 'Image (JPG, PNG, WEBP)',
    'mapped' => true, // Important si l’image est stockée en tant que nom de fichier
    'data_class' => null,
    'constraints' => [
        new NotBlank([
            'message' => 'Veuillez télécharger une image.'
        ]),
        new File([
            'maxSize' => '20M',
            'mimeTypes' => ['image/jpeg', 'image/png', 'image/webp'],
            'mimeTypesMessage' => 'Veuillez télécharger une image valide (JPEG, PNG, WEBP).'
        ])
    ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Formation::class,
        ]);
    }
}
