<?php

declare(strict_types=1);

namespace App\DTO\FormFlow;

use Symfony\Component\Validator\Constraints as Assert;

/**
 * DTO pour l'étape 2 : Expérience professionnelle.
 */
class ExperienceStepDTO
{
    public function __construct(
        #[Assert\NotBlank(message: 'Veuillez entrer votre poste actuel.', groups: ['experience'])]
        #[Assert\Length(max: 100, groups: ['experience'])]
        public ?string $currentPosition = null,

        #[Assert\Length(max: 100, groups: ['experience'])]
        public ?string $currentCompany = null,

        #[Assert\NotNull(message: 'Veuillez entrer vos années d\'expérience.', groups: ['experience'])]
        #[Assert\PositiveOrZero(message: 'Le nombre d\'années doit être positif.', groups: ['experience'])]
        public ?int $yearsOfExperience = null,

        #[Assert\NotBlank(message: 'Veuillez sélectionner un niveau d\'éducation.', groups: ['experience'])]
        public ?string $educationLevel = null,

        public ?string $skills = null,
    ) {
    }

    /**
     * @return string[]
     */
    public function getSkillsArray(): array
    {
        if (null === $this->skills || '' === $this->skills) {
            return [];
        }

        return array_map('trim', explode(',', $this->skills));
    }
}
