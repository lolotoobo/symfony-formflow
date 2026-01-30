<?php

declare(strict_types=1);

namespace App\Form\FormFlow\DTO\Step;

use App\DTO\FormFlow\ApplicationStepDTO;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ApplicationStepDTOType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('desiredPosition', TextType::class, [
                'label' => 'Poste souhaité',
                'attr' => [
                    'placeholder' => 'Ex: Lead Developer Symfony',
                    'class' => 'form-control',
                ],
            ])
            ->add('expectedSalary', MoneyType::class, [
                'label' => 'Salaire annuel souhaité',
                'currency' => 'EUR',
                'divisor' => 1,
                'attr' => [
                    'placeholder' => '45000',
                    'class' => 'form-control',
                ],
                'help' => 'Salaire brut annuel en euros.',
            ])
            ->add('availableFrom', DateType::class, [
                'label' => 'Disponible à partir du',
                'widget' => 'single_text',
                'attr' => [
                    'class' => 'form-control',
                ],
            ])
            ->add('coverLetter', TextareaType::class, [
                'label' => 'Lettre de motivation',
                'required' => false,
                'attr' => [
                    'placeholder' => 'Expliquez votre motivation pour ce poste...',
                    'rows' => 6,
                    'class' => 'form-control',
                ],
            ])
            ->add('acceptTerms', CheckboxType::class, [
                'label' => 'J\'accepte les conditions générales d\'utilisation',
                'attr' => [
                    'class' => 'form-check-input',
                ],
                'label_attr' => [
                    'class' => 'form-check-label',
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ApplicationStepDTO::class,
        ]);
    }
}
