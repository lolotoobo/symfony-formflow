<?php

declare(strict_types=1);

namespace App\Form\FormFlow\DTO;

use App\DTO\FormFlow\JobApplicationDTO;
use App\Form\FormFlow\DTO\Step\ApplicationStepDTOType;
use App\Form\FormFlow\DTO\Step\ExperienceStepDTOType;
use App\Form\FormFlow\DTO\Step\PersonalStepDTOType;
use Symfony\Component\Form\Flow\AbstractFlowType;
use Symfony\Component\Form\Flow\FormFlowBuilderInterface;
use Symfony\Component\Form\Flow\Type\NavigatorFlowType;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * FormFlow utilisant des DTOs imbriqués.
 *
 * Architecture:
 * JobApplicationDTO
 *   ├── personal: PersonalStepDTO
 *   ├── experience: ExperienceStepDTO
 *   └── application: ApplicationStepDTO
 *
 * Chaque étape mappe vers son DTO via property_path.
 */
class JobApplicationDTOFlowType extends AbstractFlowType
{
    public function buildFormFlow(FormFlowBuilderInterface $builder, array $options): void
    {
        // Chaque étape mappe vers son DTO imbriqué via property_path
        $builder
            ->addStep('personal', PersonalStepDTOType::class, [
                'label' => 'Informations personnelles',
                'property_path' => 'personal',
            ])
            ->addStep('experience', ExperienceStepDTOType::class, [
                'label' => 'Expérience professionnelle',
                'property_path' => 'experience',
            ])
            ->addStep('application', ApplicationStepDTOType::class, [
                'label' => 'Détails de la candidature',
                'property_path' => 'application',
            ]);

        // Navigation automatique
        $builder->add('navigator', NavigatorFlowType::class);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => JobApplicationDTO::class,
            'step_property_path' => 'currentStep',
        ]);
    }
}
