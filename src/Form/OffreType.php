<?php

namespace App\Form;

use App\Entity\Offre;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\FileType; // Pour gérer les fichiers
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Validator\Constraints\File; // Pour valider les fichiers

class OffreType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('Titre', TextType::class, [
                'label' => 'Titre de l\'offre',
                'attr' => [
                    'placeholder' => 'Entrez le titre de l\'offre',
                ],
            ])
            ->add('Description', TextareaType::class, [
                'label' => 'Description de l\'offre',
                'attr' => [
                    'placeholder' => 'Entrez la description de l\'offre',
                    'rows' => 5, // Nombre de lignes pour le textarea
                ],
            ])
            ->add('dateDebut', DateType::class, [
                'label' => 'Date de début',
                'widget' => 'single_text', // Utilise un input de type date
                'attr' => [
                    'class' => 'form-control', // Classe Bootstrap pour le style
                ],
            ])
            ->add('dateFin', DateType::class, [
                'label' => 'Date de fin',
                'widget' => 'single_text', // Utilise un input de type date
                'attr' => [
                    'class' => 'form-control', // Classe Bootstrap pour le style
                ],
            ])
            ->add('remise', NumberType::class, [
                'label' => 'Remise (%)',
                'attr' => [
                    'placeholder' => 'Entrez la remise en pourcentage',
                ],
            ])
            ->add('image', FileType::class, [
                'label' => 'Image de l\'offre',
                'mapped' => false, // Ne pas mapper directement à l'entité
                'required' => false, // Le champ n'est pas obligatoire
                'attr' => [
                    'class' => 'form-control-file', // Classe Bootstrap pour les fichiers
                ],
                'constraints' => [
                    new File([
                        'maxSize' => '1024k', // Limite la taille du fichier à 1 Mo
                        'mimeTypes' => [ // Restreint les types de fichiers aux images
                            'image/jpeg',
                            'image/png',
                            'image/gif',
                        ],
                        'mimeTypesMessage' => 'Veuillez télécharger une image valide (JPEG, PNG ou GIF).',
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