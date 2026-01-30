<?php

declare(strict_types=1);

namespace App\Form\FormFlow\DTO\Step;

use App\DTO\FormFlow\ExperienceStepDTO;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ExperienceStepDTOType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('currentPosition', TextType::class, [
                'label' => 'Poste actuel',
                'attr' => [
                    'placeholder' => 'Ex: Développeur Full Stack',
                    'class' => 'form-control',
                ],
            ])
            ->add('currentCompany', TextType::class, [
                'label' => 'Entreprise actuelle',
                'required' => false,
                'attr' => [
                    'placeholder' => 'Nom de l\'entreprise',
                    'class' => 'form-control',
                ],
            ])
            ->add('yearsOfExperience', IntegerType::class, [
                'label' => 'Années d\'expérience',
                'attr' => [
                    'placeholder' => '0',
                    'min' => 0,
                    'max' => 50,
                    'class' => 'form-control',
                ],
            ])
            ->add('educationLevel', ChoiceType::class, [
                'label' => 'Niveau d\'éducation',
                'placeholder' => 'Sélectionnez votre niveau',
                'choices' => [
                    'Baccalauréat' => 'bac',
                    'BTS / DUT (Bac+2)' => 'bac2',
                    'Licence (Bac+3)' => 'bac3',
                    'Master (Bac+5)' => 'bac5',
                    'Doctorat (Bac+8)' => 'bac8',
                    'Autodidacte' => 'autodidacte',
                ],
                'attr' => [
                    'class' => 'form-select',
                ],
            ])
            ->add('skills', TextareaType::class, [
                'label' => 'Compétences',
                'required' => false,
                'attr' => [
                    'placeholder' => 'PHP, Symfony, JavaScript, Docker...',
                    'rows' => 4,
                    'class' => 'form-control',
                ],
                'help' => 'Listez vos compétences principales, séparées par des virgules.',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ExperienceStepDTO::class,
        ]);
    }
}
