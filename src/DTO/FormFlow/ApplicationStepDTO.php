<?php

declare(strict_types=1);

namespace App\DTO\FormFlow;

use Symfony\Component\Validator\Constraints as Assert;

/**
 * DTO pour l'étape 3 : Détails de la candidature.
 */
class ApplicationStepDTO
{
    public function __construct(
        #[Assert\NotBlank(message: 'Veuillez entrer le poste souhaité.', groups: ['application'])]
        #[Assert\Length(max: 100, groups: ['application'])]
        public ?string $desiredPosition = null,

        #[Assert\NotNull(message: 'Veuillez entrer le salaire souhaité.', groups: ['application'])]
        #[Assert\Positive(message: 'Le salaire doit être positif.', groups: ['application'])]
        public ?int $expectedSalary = null,

        #[Assert\NotNull(message: 'Veuillez entrer votre date de disponibilité.', groups: ['application'])]
        #[Assert\GreaterThanOrEqual(
            value: 'today',
            message: 'La date de disponibilité doit être dans le futur.',
            groups: ['application']
        )]
        public ?\DateTimeInterface $availableFrom = null,

        public ?string $coverLetter = null,

        #[Assert\IsTrue(message: 'Vous devez accepter les conditions.', groups: ['application'])]
        public bool $acceptTerms = false,
    ) {
    }
}
