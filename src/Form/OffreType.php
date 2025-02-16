<?php

// src/Form/OffreType.php
namespace App\Form;

use App\Entity\Offre;
use App\Entity\Sponsor; // Importez l'entité Sponsor
use Symfony\Bridge\Doctrine\Form\Type\EntityType; // Pour utiliser EntityType
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Validator\Constraints\File;

class OffreType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('Titre', TextType::class, [
                'label' => 'Titre de l\'offre',
                'attr' => [
                    'placeholder' => 'Entrez le titre de l\'offre',
                    'class' => 'form-control',
                ],
            ])
            ->add('Description', TextareaType::class, [
                'label' => 'Description de l\'offre',
                'attr' => [
                    'placeholder' => 'Entrez la description de l\'offre',
                    'rows' => 5,
                    'class' => 'form-control',
                ],
            ])
            ->add('dateDebut', DateType::class, [
                'label' => 'Date de début',
                'widget' => 'single_text',
                'attr' => [
                    'class' => 'form-control',
                ],
            ])
            ->add('dateFin', DateType::class, [
                'label' => 'Date de fin',
                'widget' => 'single_text',
                'attr' => [
                    'class' => 'form-control',
                ],
            ])
            ->add('remise', NumberType::class, [
                'label' => 'Remise (%)',
                'attr' => [
                    'placeholder' => 'Entrez la remise en pourcentage',
                    'class' => 'form-control',
                ],
            ])
            ->add('prix', NumberType::class, [ // Ajout du champ prix
                'label' => 'Prix',
                'attr' => [
                    'placeholder' => 'Entrez le prix',
                    'class' => 'form-control',
                ],
                'scale' => 2, // Permet de gérer les décimales
            ])
            ->add('image', FileType::class, [
                'label' => 'Image de l\'offre',
                'mapped' => false,
                'required' => false,
                'attr' => [
                    'class' => 'form-control-file',
                ],
                'constraints' => [
                    new File([
                        'maxSize' => '1024k',
                        'mimeTypes' => [
                            'image/jpeg',
                            'image/png',
                            'image/gif',
                        ],
                        'mimeTypesMessage' => 'Veuillez télécharger une image valide (JPEG, PNG ou GIF).',
                    ]),
                ],
            ])
            ->add('Sponsor', EntityType::class, [ // Champ pour sélectionner un sponsor
                'label' => 'Nom du Sponsor',
                'class' => Sponsor::class, // Entité Sponsor
                'choice_label' => 'nom', // Afficher le champ "nom" des sponsors
                'placeholder' => 'Sélectionnez un sponsor', // Texte par défaut
                'attr' => [
                    'class' => 'form-control', // Classe Bootstrap pour le style
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Offre::class,
        ]);
    }
}