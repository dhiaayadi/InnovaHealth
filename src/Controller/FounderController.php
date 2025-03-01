<?php
// src/Controller/FounderController.php
namespace App\Controller;

use App\Entity\Utilisateur;
use App\Entity\Admin;
use App\Form\ChangePasswordFormType;
use App\Form\FounderAccessRequestFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class FounderController extends AbstractController
{
    #[Route('/founder/request-access', name: 'app_founder_request_access')]
    public function requestAccess(Request $request, EntityManagerInterface $entityManager, MailerInterface $mailer, UserPasswordHasherInterface $passwordHasher): Response
    {
        $form = $this->createForm(FounderAccessRequestFormType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $email = $form->get('email')->getData();
            $user = $entityManager->getRepository(Utilisateur::class)->findOneBy(['email' => $email]);

            if ($user) {
                // Vérifier si l'utilisateur est déjà un administrateur
                if ($user->getType() === 'admin') {
                    // Générer un token de réinitialisation
                    $token = bin2hex(random_bytes(32));
                    $user->setResetToken($token);
                    $entityManager->persist($user);
                    $entityManager->flush();

                    // Générer le lien de réinitialisation
                    $resetUrl = $this->generateUrl('app_founder_reset_password', ['token' => $token], UrlGeneratorInterface::ABSOLUTE_URL);

                    // Envoyer l'email avec les identifiants
                    $email = (new TemplatedEmail())
                        ->from(new Address('bilel.khabtani@gmail.com', 'InnovaHealth Administrator'))
                        ->to($email)
                        ->subject('Identifiants pour l\'accès à la back office')
                        ->htmlTemplate('founder/founder_credentials_email.html.twig')
                        ->context([
                            'username' => $email,
                            'password' => $user->getPassword(),
                            'resetUrl' => $resetUrl,
                        ]);

                    $mailer->send($email);

                    $this->addFlash('success', 'Un email avec vos identifiants a été envoyé. Vérifiez votre boîte mail.');
                } else {
                    $this->addFlash('error', 'seul les administrateurs peuvent demander l acces au tableau de bord.');
                }
            } else {
                $this->addFlash('error', 'Aucun compte trouvé avec cette adresse email.');
            }
        }

        return $this->render('founder/founder_request_access.html.twig', [
            'requestForm' => $form->createView(),
        ]);
    }

    #[Route('/founder/reset-password/{token}', name: 'app_founder_reset_password')]
    public function resetFounderPassword(Request $request, string $token, EntityManagerInterface $entityManager, UserPasswordHasherInterface $passwordHasher): Response
    {
        $user = $entityManager->getRepository(Utilisateur::class)->findOneBy(['resetToken' => $token]);

        if (!$user) {
            throw $this->createNotFoundException('Le token de réinitialisation est invalide.');
        }

        $form = $this->createForm(ChangePasswordFormType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $plainPassword = $form->get('plainPassword')->getData();
            $hashedPassword = $passwordHasher->hashPassword($user, $plainPassword);

            $user->setPassword($hashedPassword);
            $user->setResetToken(null);
            $entityManager->persist($user);
            $entityManager->flush();

            $this->addFlash('success', 'Votre mot de passe a été réinitialisé avec succès.');
            return $this->redirectToRoute('app_login');
        }

        return $this->render('founder/founder_reset_password.html.twig', [
            'resetFounderForm' => $form->createView(),
            'token' => $token,
        ]);
    }
}