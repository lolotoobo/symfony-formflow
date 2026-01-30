<?php

declare(strict_types=1);

namespace App\DTO\FormFlow;

use Symfony\Component\Validator\Constraints as Assert;

/**
 * DTO principal pour le FormFlow de candidature.
 * Contient les DTOs imbriqués pour chaque étape.
 */
class JobApplicationDTO
{
    public function __construct(
        #[Assert\Valid(groups: ['personal'])]
        public PersonalStepDTO $personal = new PersonalStepDTO(),

        #[Assert\Valid(groups: ['experience'])]
        public ExperienceStepDTO $experience = new ExperienceStepDTO(),

        #[Assert\Valid(groups: ['application'])]
        public ApplicationStepDTO $application = new ApplicationStepDTO(),

        public string $currentStep = 'personal',
    ) {
    }
}
