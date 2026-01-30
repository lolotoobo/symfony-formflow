<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\JobApplicationRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: JobApplicationRepository::class)]
#[ORM\Table(name: 'job_application')]
class JobApplication
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // Step 1: Personal Information
    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Veuillez entrer votre prénom.', groups: ['personal'])]
    #[Assert\Length(max: 100, groups: ['personal'])]
    private ?string $firstName = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Veuillez entrer votre nom.', groups: ['personal'])]
    #[Assert\Length(max: 100, groups: ['personal'])]
    private ?string $lastName = null;

    #[ORM\Column(length: 180)]
    #[Assert\NotBlank(message: 'Veuillez entrer votre email.', groups: ['personal'])]
    #[Assert\Email(message: 'Veuillez entrer un email valide.', groups: ['personal'])]
    private ?string $email = null;

    #[ORM\Column(length: 20, nullable: true)]
    #[Assert\Length(max: 20, groups: ['personal'])]
    private ?string $phone = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $birthDate = null;

    // Step 2: Professional Experience
    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Veuillez entrer votre poste actuel.', groups: ['experience'])]
    #[Assert\Length(max: 100, groups: ['experience'])]
    private ?string $currentPosition = null;

    #[ORM\Column(length: 100, nullable: true)]
    #[Assert\Length(max: 100, groups: ['experience'])]
    private ?string $currentCompany = null;

    #[ORM\Column]
    #[Assert\NotNull(message: 'Veuillez entrer vos années d\'expérience.', groups: ['experience'])]
    #[Assert\PositiveOrZero(message: 'Le nombre d\'années doit être positif.', groups: ['experience'])]
    private ?int $yearsOfExperience = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $skills = null;

    #[ORM\Column(length: 50)]
    #[Assert\NotBlank(message: 'Veuillez sélectionner un niveau d\'éducation.', groups: ['experience'])]
    private ?string $educationLevel = null;

    // Step 3: Application Details
    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Veuillez entrer le poste souhaité.', groups: ['application'])]
    #[Assert\Length(max: 100, groups: ['application'])]
    private ?string $desiredPosition = null;

    #[ORM\Column]
    #[Assert\NotNull(message: 'Veuillez entrer le salaire souhaité.', groups: ['application'])]
    #[Assert\Positive(message: 'Le salaire doit être positif.', groups: ['application'])]
    private ?int $expectedSalary = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Assert\NotNull(message: 'Veuillez entrer votre date de disponibilité.', groups: ['application'])]
    #[Assert\GreaterThanOrEqual(
        value: 'today',
        message: 'La date de disponibilité doit être dans le futur.',
        groups: ['application']
    )]
    private ?\DateTimeInterface $availableFrom = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $coverLetter = null;

    #[ORM\Column]
    #[Assert\IsTrue(message: 'Vous devez accepter les conditions.', groups: ['application'])]
    private bool $acceptTerms = false;

    // Step tracking
    #[ORM\Column(length: 50)]
    private string $currentStep = 'personal';

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $submittedAt = null;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(?string $firstName): static
    {
        $this->firstName = $firstName;
        return $this;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(?string $lastName): static
    {
        $this->lastName = $lastName;
        return $this;
    }

    public function getFullName(): string
    {
        return trim($this->firstName . ' ' . $this->lastName);
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): static
    {
        $this->email = $email;
        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): static
    {
        $this->phone = $phone;
        return $this;
    }

    public function getBirthDate(): ?\DateTimeInterface
    {
        return $this->birthDate;
    }

    public function setBirthDate(?\DateTimeInterface $birthDate): static
    {
        $this->birthDate = $birthDate;
        return $this;
    }

    public function getCurrentPosition(): ?string
    {
        return $this->currentPosition;
    }

    public function setCurrentPosition(?string $currentPosition): static
    {
        $this->currentPosition = $currentPosition;
        return $this;
    }

    public function getCurrentCompany(): ?string
    {
        return $this->currentCompany;
    }

    public function setCurrentCompany(?string $currentCompany): static
    {
        $this->currentCompany = $currentCompany;
        return $this;
    }

    public function getYearsOfExperience(): ?int
    {
        return $this->yearsOfExperience;
    }

    public function setYearsOfExperience(?int $yearsOfExperience): static
    {
        $this->yearsOfExperience = $yearsOfExperience;
        return $this;
    }

    public function getSkills(): ?string
    {
        return $this->skills;
    }

    public function setSkills(?string $skills): static
    {
        $this->skills = $skills;
        return $this;
    }

    public function getEducationLevel(): ?string
    {
        return $this->educationLevel;
    }

    public function setEducationLevel(?string $educationLevel): static
    {
        $this->educationLevel = $educationLevel;
        return $this;
    }

    public function getDesiredPosition(): ?string
    {
        return $this->desiredPosition;
    }

    public function setDesiredPosition(?string $desiredPosition): static
    {
        $this->desiredPosition = $desiredPosition;
        return $this;
    }

    public function getExpectedSalary(): ?int
    {
        return $this->expectedSalary;
    }

    public function setExpectedSalary(?int $expectedSalary): static
    {
        $this->expectedSalary = $expectedSalary;
        return $this;
    }

    public function getAvailableFrom(): ?\DateTimeInterface
    {
        return $this->availableFrom;
    }

    public function setAvailableFrom(?\DateTimeInterface $availableFrom): static
    {
        $this->availableFrom = $availableFrom;
        return $this;
    }

    public function getCoverLetter(): ?string
    {
        return $this->coverLetter;
    }

    public function setCoverLetter(?string $coverLetter): static
    {
        $this->coverLetter = $coverLetter;
        return $this;
    }

    public function isAcceptTerms(): bool
    {
        return $this->acceptTerms;
    }

    public function setAcceptTerms(bool $acceptTerms): static
    {
        $this->acceptTerms = $acceptTerms;
        return $this;
    }

    public function getCurrentStep(): string
    {
        return $this->currentStep;
    }

    public function setCurrentStep(string $currentStep): static
    {
        $this->currentStep = $currentStep;
        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    public function getSubmittedAt(): ?\DateTimeImmutable
    {
        return $this->submittedAt;
    }

    public function setSubmittedAt(?\DateTimeImmutable $submittedAt): static
    {
        $this->submittedAt = $submittedAt;
        return $this;
    }

    public function markAsSubmitted(): static
    {
        $this->submittedAt = new \DateTimeImmutable();
        return $this;
    }
}
