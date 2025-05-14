<?php

namespace App\Form;

use App\Entity\Services;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\File;

class ServicesType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $isEdit = $options['is_edit'];

        // Build constraints array dynamically
        $imageConstraints = [
            new File([
                'maxSize' => '5M',
                'mimeTypes' => [
                    'image/jpeg',
                    'image/png',
                    'image/gif',
                ],
                'mimeTypesMessage' => 'Veuillez télécharger une image valide (JPEG, PNG ou GIF).',
            ]),
        ];

        // Add NotBlank constraint only if not editing
        if (!$isEdit) {
            $imageConstraints[] = new NotBlank([
                'message' => 'L\'image est obligatoire.',
            ]);
        }

        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom du service',
            ])
            ->add('content', TextType::class, [
                'label' => 'Description du service',
            ])
            ->add('created', DateType::class, [
                'widget' => 'single_text',
                'label' => 'Date de création',
                'required' => true,
            ])
            ->add('updated', DateType::class, [
                'widget' => 'single_text',
                'label' => 'Date de mise à jour',
                'required' => false,
            ])
            ->add('categorie', TextType::class, [
                'label' => 'Catégorie',
                'required' => false,
            ])
            ->add('dispoDomicile', CheckboxType::class, [
                'label' => 'Disponible à domicile',
                'required' => false,
            ])
            ->add('duree', IntegerType::class, [
                'label' => 'Durée (en minutes)',
            ])
            ->add('prix', IntegerType::class, [
                'label' => 'Prix (en euros)',
            ])
            ->add('image', FileType::class, [
                'label' => 'Image de l\'offre',
                'mapped' => false,
                'required' => !$isEdit,
                'attr' => [
                    'class' => 'form-control-file',
                ],
                'constraints' => $imageConstraints,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Services::class,
            'is_edit' => false,
        ]);

        $resolver->setAllowedTypes('is_edit', 'bool');
    }
}