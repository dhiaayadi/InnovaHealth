<?php

namespace App\Form;

use App\Entity\Commande;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;

class CommandeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom',
                'attr' => ['class' => 'form-control'],
            ])
            ->add('prenom', TextType::class, [
                'label' => 'Prénom',
                'attr' => ['class' => 'form-control'],
            ])
            ->add('montantTotal', NumberType::class, [
                'label' => 'Montant Total',
                'attr' => [
                    'class' => 'form-control',
                    'readonly' => true,
                ],
            ])
           
            ->add('latitude', HiddenType::class) // Champ caché pour la latitude
            ->add('longitude', HiddenType::class) // Champ caché pour la longitude
            ->add('adresseComplete', HiddenType::class) // Champ caché pour l'adresse complète
            ->add('adresseMail', EmailType::class, [
                'label' => 'Adresse Email',
                'attr' => ['class' => 'form-control'],
            ])
            ->add('remarques', TextareaType::class, [
                'label' => 'Remarques (Optionnel)',
                'required' => false,
                'attr' => ['class' => 'form-control'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => Commande::class,
        ]);
    }
}