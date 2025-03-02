<?php

namespace App\Controller;

use App\Entity\InscriptionFormation;
use App\Form\InscriptionFormationType;
use App\Repository\InscriptionFormationRepository;
use App\Repository\FormationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Twilio\Rest\Client;

#[Route('/inscription/formation')]
class InscriptionFormationController extends AbstractController
{
    #[Route('/', name: 'app_inscription_formation_index', methods: ['GET'])]
    public function index(InscriptionFormationRepository $inscriptionFormationRepository): Response
    {
        return $this->render('inscription_formation/index.html.twig', [
            'inscription_formations' => $inscriptionFormationRepository->findAll(),
        ]);
    }

    #[Route('/front', name: 'app_inscription_formation_index_front', methods: ['GET'])]
    public function indexFront(InscriptionFormationRepository $inscriptionFormationRepository): Response
    {
        return $this->render('inscription_formation/indexFront.html.twig', [
            'inscription_formations' => $inscriptionFormationRepository->findAll(),
        ]);
    }

    #[Route('/newFront/{id}', name: 'app_inscription_formation_new_front', methods: ['GET', 'POST'])]
    public function newFront(
        Request $request,
        EntityManagerInterface $entityManager,
        int $id,
        FormationRepository $formationRepository,
        MailerInterface $mailer,
        Client $twilioClient
    ): Response {
        // Trouver la formation par ID
        $formation = $formationRepository->find($id);

        if (!$formation) {
            $this->addFlash('error', "La formation avec l'ID $id n'existe pas.");
            return $this->redirectToRoute('app_formation_liste_front');
        }

        $inscriptionFormation = new InscriptionFormation();
        $form = $this->createForm(InscriptionFormationType::class, $inscriptionFormation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Associer la formation à l'inscription
            $inscriptionFormation->setFormation($formation);

            $entityManager->persist($inscriptionFormation);
            $entityManager->flush();
            $toNumber = '+21628296838';
            $fromNumber = '+14582243253';
            $message = $twilioClient->messages->create(
                $toNumber,
                [
                    'from' => $fromNumber,
                    'body' => 'Votre inscription a ete ajoutee avec succes.',
                ]
            );
            // Envoyer un e-mail de confirmation
            try {
                $email = (new TemplatedEmail())
                    ->from(new Address('elatebourbi.21@gmail.com', 'Ela'))
                    ->to($inscriptionFormation->getEmail())
                    ->subject('Inscription confirmée')
                    ->htmlTemplate('inscription_formation/email_template.html.twig') // Le template du mail
                    ->context([
                        'nom' => $formation->getTitre(),
                        'user' => $inscriptionFormation->getNom(), // Exemple de variable
                    ]);

                $mailer->send($email);
                $this->addFlash('success', 'Inscription confirmée et e-mail envoyé.');
            } catch (TransportExceptionInterface $e) {
                $this->addFlash('error', 'Une erreur est survenue lors de l\'envoi de l\'e-mail.');
            }

            return $this->redirectToRoute('app_inscription_formation_index_front', [], Response::HTTP_SEE_OTHER);
        }
        

        return $this->render('inscription_formation/newFront.html.twig', [
            'inscription_formation' => $inscriptionFormation,
            'form' => $form->createView(),
            'formationName' => $formation->getTitre(),
        ]);
    }

    #[Route('/{id}/edit', name: 'app_inscription_formation_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        InscriptionFormation $inscriptionFormation,
        EntityManagerInterface $entityManager
    ): Response {
        $form = $this->createForm(InscriptionFormationType::class, $inscriptionFormation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Inscription mise à jour avec succès.');
            return $this->redirectToRoute('app_inscription_formation_index_front', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('inscription_formation/modifierInscritFormation.html.twig', [
            'inscription_formation' => $inscriptionFormation,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'app_inscription_formation_delete', methods: ['POST', 'DELETE'])]
    public function delete(
        Request $request,
        InscriptionFormation $inscriptionFormation,
        EntityManagerInterface $entityManager
    ): Response {
        if ($this->isCsrfTokenValid('delete' . $inscriptionFormation->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($inscriptionFormation);
            $entityManager->flush();

            $this->addFlash('success', 'Inscription supprimée avec succès.');
        }

        $redirectRoute = $request->query->get('redirectRoute', 'app_inscription_formation_index_front');
        return $this->redirectToRoute($redirectRoute, [], Response::HTTP_SEE_OTHER);
    }
}