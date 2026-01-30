<?php

declare(strict_types=1);

namespace App\Controller\FormFlow;

use App\DTO\FormFlow\JobApplicationDTO;
use App\Form\FormFlow\DTO\JobApplicationDTOFlowType;
use App\Mapper\JobApplicationMapper;
use App\Repository\JobApplicationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Controller démontrant l'utilisation de FormFlow avec des DTOs.
 *
 * Avantages des DTOs :
 * - Découplage entre formulaire et persistence
 * - Structure de données optimisée pour le formulaire
 * - Validation indépendante de l'Entity
 * - Facilité de test
 */
#[Route('/form-flow/dto', name: 'app_form_flow_dto_')]
class FormFlowDTOController extends AbstractController
{
    public function __construct(
        private readonly JobApplicationRepository $jobApplicationRepository,
        private readonly JobApplicationMapper $mapper,
    ) {
    }

    #[Route('', name: 'index')]
    public function indexDTO(): Response
    {
        $applications = $this->jobApplicationRepository->findAll();

        return $this->render('form_flow/dto/index.html.twig', [
            'applications' => $applications,
        ]);
    }

    #[Route('/apply', name: 'apply')]
    public function applyDTO(Request $request): Response
    {
        // Création du FormFlow avec le DTO
        $flow = $this->createForm(JobApplicationDTOFlowType::class, new JobApplicationDTO())
            ->handleRequest($request);

        // Vérification : soumis, valide ET terminé
        if ($flow->isSubmitted() && $flow->isValid() && $flow->isFinished()) {
            /** @var JobApplicationDTO $dto */
            $dto = $flow->getData();

            // Conversion DTO → Entity via le Mapper
            $jobApplication = $this->mapper->toEntity($dto);
            $jobApplication->markAsSubmitted();

            // Persistence
            $this->jobApplicationRepository->save($jobApplication, true);

            $this->addFlash('success', 'Votre candidature a été soumise avec succès !');

            return $this->redirectToRoute('app_form_flow_dto_success', [
                'id' => $jobApplication->getId(),
            ]);
        }

        // Récupérer les informations de l'étape courante
        $stepForm = $flow->getStepForm();
        $cursor = $flow->getCursor();

        return $this->render('form_flow/dto/apply.html.twig', [
            'form' => $stepForm,
            'flow' => $flow,
            'currentStepName' => $cursor->getCurrentStep(),
            'currentStepNumber' => $cursor->getStepIndex() + 1,
            'stepsCount' => $cursor->getTotalSteps(),
        ]);
    }

    #[Route('/success/{id}', name: 'success')]
    public function successDTO(int $id): Response
    {
        $jobApplication = $this->jobApplicationRepository->find($id);

        if (!$jobApplication) {
            throw $this->createNotFoundException('Candidature non trouvée.');
        }

        return $this->render('form_flow/dto/success.html.twig', [
            'jobApplication' => $jobApplication,
        ]);
    }
}
