<?php

namespace App\Form;

use App\Entity\CategoriedossierMedicale;
use App\Entity\DossierMedicale;
use Karser\Recaptcha3Bundle\Form\Recaptcha3Type;
use Karser\Recaptcha3Bundle\Validator\Constraints\Recaptcha3;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\ColorType;

use Symfony\Component\Form\Extension\Core\Type\ChoiceType;

use App\Entity\RapportMedicale;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use App\Entity\Categorie;

use Symfony\Component\Form\Extension\Core\Type\TextType;

use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
class DossierMedicaleType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
        ->add('GroupeSanguin', ChoiceType::class, [
            'label' => 'Groupe Sanguin',
            'choices' => [
                'A+' => 'A+',
                'A-' => 'A-',
                'B+' => 'B+',
                'B-' => 'B-',
                'AB+' => 'AB+',
                'AB-' => 'AB-',
                'O+' => 'O+',
                'O-' => 'O-',
            ],
            'placeholder' => 'Sélectionnez un groupe sanguin', // Optionnel
            'required' => true,
            'expanded' => false, // false = menu déroulant, true = boutons radio
            'multiple' => false, // false = un seul choix possible
        ])
        
          
         //  ->add('datecreation')
           
            
            
            
            ->add('image' , FileType::class, array('data_class' => null , 'label'=>"image") )
            ->add('allergies', TextType::class, [
                'label' => 'Allergies',
                'required' => false, // Rend le champ facultatif
            ])
            ->add('antecedentsMedecaux', TextType::class, [
                'label' => 'Antécédents médicaux',
                'required' => false, // Rend le champ facultatif
            ])
            ->add('antecedentsMedecaux', TextType::class, [
                'label' => 'Traitements actuels',
                'required' => false, // Rend le champ facultatif
            ])
            ->add('notes', TextType::class, [
                'label' => 'Notes',
                'required' => false, // Rend le champ facultatif
            ]);
          
            
        ;
        
        
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => DossierMedicale::class,
        ]);
    }
}
    