<?php

// src/Form/OffreType.php
namespace App\Form;

use App\Entity\Offre;
use App\Entity\Sponsor;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\NotBlank; // Contrainte pour vérifier que le champ n'est pas vide
use Symfony\Component\Validator\Constraints\Length;  
use Symfony\Component\Validator\Constraints\NotNull; 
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
            'constraints' => [
                new NotBlank([
                    'message' => 'Le titre est obligatoire.', // Message d'erreur si le champ est vide
                    
                ]),
                
                new Length([
                    'min' => 3,
                    'max' => 100,
                    'minMessage' => 'Le titre doit contenir au moins {{ limit }} caractères.', // Message d'erreur si trop court
                    'maxMessage' => 'Le titre ne peut pas dépasser {{ limit }} caractères.', // Message d'erreur si trop long
                ]),
            ],
            
        ])
        ->add('Description', TextareaType::class, [
            'label' => 'Description de l\'offre',
            'attr' => [
                'placeholder' => 'Entrez la description de l\'offre',
                'rows' => 5,
                'class' => 'form-control',
            ],
            'constraints' => [
                new NotBlank([
                    'message' => 'La description est obligatoire.', // Message d'erreur si le champ est vide
                ]),
                new Length([
                    'min' => 10,
                    'max' => 1000,
                    'minMessage' => 'La description doit contenir au moins {{ limit }} caractères.', // Message d'erreur si trop court
                    'maxMessage' => 'La description ne peut pas dépasser {{ limit }} caractères.', // Message d'erreur si trop long
                ]),
            ],
        ])
        ->add('dateDebut', DateType::class, [
            'label' => 'Date de début',
            'widget' => 'single_text', // Affiche un input de type date HTML5
            'html5' => false, // Désactive le champ HTML5 natif
            'attr' => [
                'class' => 'form-control flatpickr', // Classe pour flatpickr
                'data-flatpickr' => '{"enableTime": false, "dateFormat": "Y-m-d"}', // Configuration flatpickr
            ],
            'format' => 'yyyy-MM-dd', // Format de date sans heure
        ])
        ->add('dateFin', DateType::class, [
            'label' => 'Date de fin',
            'widget' => 'single_text',
            'html5' => false,
            'attr' => [
                'class' => 'form-control flatpickr',
                'data-flatpickr' => '{"enableTime": false, "dateFormat": "Y-m-d"}', // Configuration flatpickr
            ],
            'format' => 'yyyy-MM-dd', // Format de date sans heure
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
                'required' => true, // Rendre le champ obligatoire
                'attr' => [
                    'class' => 'form-control-file',
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'L\'image est obligatoire.', // Message d'erreur si le champ est vide
                    ]),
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
            ->add('Sponsor', EntityType::class, [
                'label' => 'Nom du Sponsor',
                'class' => Sponsor::class,
                'choice_label' => 'nom',
                'placeholder' => 'Sélectionnez un sponsor',
                'attr' => [
                    'class' => 'form-control',
                ],
                'constraints' => [
                    new NotNull([
                        'message' => 'Le sponsor est obligatoire.', // Message d'erreur si le champ est vide
                    ]),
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