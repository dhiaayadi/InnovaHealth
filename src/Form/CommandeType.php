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
                    'readonly' => true, // Empêche l'édition du montant
                ],
                'mapped' => false, // Empêche de mapper ce champ avec une propriété du formulaire (si tu ne veux pas qu'il soit lié à une entité)
            ])
            
            ->add('modePaiement', ChoiceType::class, [
                'label' => 'Mode de Paiement',
                'choices' => [
                    'PayPal' => 'paypal',
                    'Carte Bancaire' => 'carte_bancaire',
                ],
                'expanded' => false, // false = Select | true = Boutons radio
                'multiple' => false,
                'attr' => ['class' => 'form-control'],
            ])
            ->add('adresseLivraison', TextareaType::class, [
                'label' => 'Adresse de Livraison',
                'attr' => ['class' => 'form-control'],
            ])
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
