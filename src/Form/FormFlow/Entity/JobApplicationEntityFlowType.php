<?php

declare(strict_types=1);

namespace App\Form\FormFlow\Entity;

use App\Entity\JobApplication;
use App\Form\FormFlow\Entity\Step\ApplicationStepType;
use App\Form\FormFlow\Entity\Step\ExperienceStepType;
use App\Form\FormFlow\Entity\Step\PersonalStepType;
use Symfony\Component\Form\Flow\AbstractFlowType;
use Symfony\Component\Form\Flow\FormFlowBuilderInterface;
use Symfony\Component\Form\Flow\Type\NavigatorFlowType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class JobApplicationEntityFlowType extends AbstractFlowType
{
    public function buildFormFlow(FormFlowBuilderInterface $builder, array $options): void
    {
        // Définition des étapes du formulaire
        $builder
            ->addStep('personal', PersonalStepType::class, [
                'label' => 'Informations personnelles',
            ])
            ->addStep('experience', ExperienceStepType::class, [
                'label' => 'Expérience professionnelle',
            ])
            ->addStep('application', ApplicationStepType::class, [
                'label' => 'Détails de la candidature',
            ]);

        // Ajout du navigateur avec les boutons de navigation
        $builder->add('navigator', NavigatorFlowType::class);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => JobApplication::class,
            // La propriété qui stocke l'étape actuelle
            'step_property_path' => 'currentStep',
        ]);
    }
}
