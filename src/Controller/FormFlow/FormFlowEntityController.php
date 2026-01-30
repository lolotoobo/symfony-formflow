<?php

declare(strict_types=1);

namespace App\Controller\FormFlow;

use App\Entity\JobApplication;
use App\Form\FormFlow\Entity\JobApplicationEntityFlowType;
use App\Repository\JobApplicationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Controller démontrant l'utilisation de FormFlow avec une Entity.
 *
 * Le FormFlow de Symfony 7.4+ gère automatiquement :
 * - La persistance des données entre les étapes (SessionDataStorage)
 * - La navigation (précédent/suivant/terminer)
 * - Les groupes de validation par étape
 */
#[Route('/form-flow/entity', name: 'app_form_flow_entity_')]
class FormFlowEntityController extends AbstractController
{
    public function __construct(
        private readonly JobApplicationRepository $jobApplicationRepository,
    ) {
    }

    #[Route('', name: 'index')]
    public function indexEntity(): Response
    {
        $applications = $this->jobApplicationRepository->findAll();

        return $this->render('form_flow/entity/index.html.twig', [
            'applications' => $applications,
        ]);
    }

    #[Route('/apply', name: 'apply')]
    public function applyEntity(Request $request): Response
    {
        // Création du FormFlow - la persistance est gérée automatiquement
        $flow = $this->createForm(JobApplicationEntityFlowType::class, new JobApplication())
            ->handleRequest($request);

        // Vérification : soumis, valide ET terminé
        if ($flow->isSubmitted() && $flow->isValid() && $flow->isFinished()) {
            /** @var JobApplication $jobApplication */
            $jobApplication = $flow->getData();
            $jobApplication->markAsSubmitted();
            $this->jobApplicationRepository->save($jobApplication, true);

            $this->addFlash('success', 'Votre candidature a été soumise avec succès !');

            return $this->redirectToRoute('app_form_flow_entity_success', [
                'id' => $jobApplication->getId(),
            ]);
        }

        // Récupérer les informations de l'étape courante depuis le flow
        $stepForm = $flow->getStepForm();
        $cursor = $flow->getCursor();

        return $this->render('form_flow/entity/apply.html.twig', [
            'form' => $stepForm,
            'flow' => $flow,
            'currentStepName' => $cursor->getCurrentStep(),
            'currentStepNumber' => $cursor->getStepIndex() + 1,
            'stepsCount' => $cursor->getTotalSteps(),
        ]);
    }

    #[Route('/success/{id}', name: 'success')]
    public function successEntity(JobApplication $jobApplication): Response
    {
        return $this->render('form_flow/entity/success.html.twig', [
            'jobApplication' => $jobApplication,
        ]);
    }
}
