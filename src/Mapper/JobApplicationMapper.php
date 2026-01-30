<?php

declare(strict_types=1);

namespace App\Mapper;

use App\DTO\FormFlow\JobApplicationDTO;
use App\Entity\JobApplication;

/**
 * Mapper pour convertir entre DTO et Entity.
 *
 * Ce pattern permet de :
 * - Garder les DTOs découplés de la persistence
 * - Valider les données avant de les persister
 * - Transformer les données si nécessaire
 */
class JobApplicationMapper
{
    /**
     * Crée une Entity à partir d'un DTO.
     */
    public function toEntity(JobApplicationDTO $dto): JobApplication
    {
        $entity = new JobApplication();

        return $this->updateEntity($entity, $dto);
    }

    /**
     * Met à jour une Entity existante avec les données du DTO.
     */
    public function updateEntity(JobApplication $entity, JobApplicationDTO $dto): JobApplication
    {
        // Étape 1 : Informations personnelles
        $entity->setFirstName($dto->personal->firstName);
        $entity->setLastName($dto->personal->lastName);
        $entity->setEmail($dto->personal->email);
        $entity->setPhone($dto->personal->phone);
        $entity->setBirthDate($dto->personal->birthDate);

        // Étape 2 : Expérience professionnelle
        $entity->setCurrentPosition($dto->experience->currentPosition);
        $entity->setCurrentCompany($dto->experience->currentCompany);
        $entity->setYearsOfExperience($dto->experience->yearsOfExperience);
        $entity->setEducationLevel($dto->experience->educationLevel);
        $entity->setSkills($dto->experience->skills);

        // Étape 3 : Détails de candidature
        $entity->setDesiredPosition($dto->application->desiredPosition);
        $entity->setExpectedSalary($dto->application->expectedSalary);
        $entity->setAvailableFrom($dto->application->availableFrom);
        $entity->setCoverLetter($dto->application->coverLetter);
        $entity->setAcceptTerms($dto->application->acceptTerms);

        // Metadata
        $entity->setCurrentStep($dto->currentStep);

        return $entity;
    }

    /**
     * Crée un DTO à partir d'une Entity (utile pour l'édition).
     */
    public function toDTO(JobApplication $entity): JobApplicationDTO
    {
        $dto = new JobApplicationDTO();

        // Étape 1 : Informations personnelles
        $dto->personal->firstName = $entity->getFirstName();
        $dto->personal->lastName = $entity->getLastName();
        $dto->personal->email = $entity->getEmail();
        $dto->personal->phone = $entity->getPhone();
        $dto->personal->birthDate = $entity->getBirthDate();

        // Étape 2 : Expérience professionnelle
        $dto->experience->currentPosition = $entity->getCurrentPosition();
        $dto->experience->currentCompany = $entity->getCurrentCompany();
        $dto->experience->yearsOfExperience = $entity->getYearsOfExperience();
        $dto->experience->educationLevel = $entity->getEducationLevel();
        $dto->experience->skills = $entity->getSkills();

        // Étape 3 : Détails de candidature
        $dto->application->desiredPosition = $entity->getDesiredPosition();
        $dto->application->expectedSalary = $entity->getExpectedSalary();
        $dto->application->availableFrom = $entity->getAvailableFrom();
        $dto->application->coverLetter = $entity->getCoverLetter();
        $dto->application->acceptTerms = $entity->isAcceptTerms();

        // Metadata
        $dto->currentStep = $entity->getCurrentStep();

        return $dto;
    }
}
