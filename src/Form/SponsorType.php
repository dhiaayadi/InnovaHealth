<?php

// src/Form/SponsorType.php

namespace App\Form;

use App\Entity\Sponsor;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Validator\Constraints\File;

class SponsorType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // Champ Nom du sponsor
            ->add('nom', TextType::class, [
                'label' => 'Nom du sponsor',
                'attr' => [
                    'placeholder' => 'Entrez le nom du sponsor',
                    'class' => 'form-control', // Classe Bootstrap pour le style
                ],
            ])

            // Champ Logo du sponsor
            ->add('logo', FileType::class, [
                'label' => 'Logo du sponsor',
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
            ])

            // Champ Site web du sponsor
            ->add('siteweb', UrlType::class, [
                'label' => 'Site web du sponsor',
                'attr' => [
                    'placeholder' => 'Entrez l\'URL du site web',
                    'class' => 'form-control', // Classe Bootstrap pour le style
                ],
            ])

            // Champ Contact du sponsor
            ->add('contact', EmailType::class, [
                'label' => 'Contact du sponsor',
                'attr' => [
                    'placeholder' => 'Entrez l\'adresse e-mail de contact',
                    'class' => 'form-control', // Classe Bootstrap pour le style
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Sponsor::class, // L'entité associée au formulaire
        ]);
    }
}