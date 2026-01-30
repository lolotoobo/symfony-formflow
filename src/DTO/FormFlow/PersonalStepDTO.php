<?php

declare(strict_types=1);

namespace App\DTO\FormFlow;

use Symfony\Component\Validator\Constraints as Assert;

/**
 * DTO pour l'étape 1 : Informations personnelles.
 */
class PersonalStepDTO
{
    public function __construct(
        #[Assert\NotBlank(message: 'Veuillez entrer votre prénom.', groups: ['personal'])]
        #[Assert\Length(max: 100, groups: ['personal'])]
        public ?string $firstName = null,

        #[Assert\NotBlank(message: 'Veuillez entrer votre nom.', groups: ['personal'])]
        #[Assert\Length(max: 100, groups: ['personal'])]
        public ?string $lastName = null,

        #[Assert\NotBlank(message: 'Veuillez entrer votre email.', groups: ['personal'])]
        #[Assert\Email(message: 'Veuillez entrer un email valide.', groups: ['personal'])]
        public ?string $email = null,

        #[Assert\Length(max: 20, groups: ['personal'])]
        public ?string $phone = null,

        public ?\DateTimeInterface $birthDate = null,
    ) {
    }

    public function getFullName(): string
    {
        return trim(($this->firstName ?? '') . ' ' . ($this->lastName ?? ''));
    }
}
