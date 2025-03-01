<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\UtilisateurRepository;
use App\Entity\Utilisateur;
use App\Form\RegistrationFormType;
use App\Security\AppAuthenticator;
use App\Security\EmailVerifier;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mime\Address;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Authentication\UserAuthenticatorInterface;
use SymfonyCasts\Bundle\VerifyEmail\Exception\VerifyEmailExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\Transport;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Karser\Recaptcha3Bundle\Validator\Constraints\Recaptcha3Validator;
class RegistrationController extends AbstractController
{
    private EmailVerifier $emailVerifier;

    public function __construct(EmailVerifier $emailVerifier)
    {
        $this->emailVerifier = $emailVerifier;
    }

    
#[Route('/register', name: 'app_register')]
public function register(
    Request $request, 
    UserPasswordHasherInterface $userPasswordHasher, 
    UserAuthenticatorInterface $userAuthenticator, 
    AppAuthenticator $authenticator, 
    EntityManagerInterface $entityManager, 
    MailerInterface $mailer, 
    Recaptcha3Validator $recaptcha3Validator,
    UtilisateurRepository $userRepository,
    UrlGeneratorInterface $router
): Response {
    if ($this->getUser()) {
        return $this->redirectToRoute('app_index');
    }

    $user = new Utilisateur();
    $form = $this->createForm(RegistrationFormType::class, $user,['userRepository' => $userRepository]);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
         // Valider le reCAPTCHA
         //$score = $recaptcha3Validator->getLastResponse()->getScore();
        // Hasher le mot de passe
        $user->setPassword(
            $userPasswordHasher->hashPassword(
                $user,
                $form->get('plainPassword')->getData()
            )
        );

        // Générer un token de confirmation
        $token = bin2hex(random_bytes(32));
        $user->setConfirmationToken($token);

        $entityManager->persist($user);
        $entityManager->flush();

        // Générer le lien de confirmation
        $confirmationUrl = $router->generate(
            'app_verify_email',
            ['id' => $user->getId(), 'token' => $token],
            UrlGeneratorInterface::ABSOLUTE_URL
        );

        // Envoyer l'email avec le lien de confirmation
        $email = (new TemplatedEmail())
            ->from('bilel.khabtani@gmail.com')
            ->to($user->getEmail())
            ->subject('Confirmation de votre email')
            ->htmlTemplate('registration/confirmation_email.html.twig')
            ->context([
                'confirmationUrl' => $confirmationUrl,
                'username' => $user->getNom(),
            ]);

        $mailer->send($email);

        $this->addFlash('success', 'Un email de confirmation a été envoyé. Vérifiez votre boîte mail.');

        return $userAuthenticator->authenticateUser(
            $user,
            $authenticator,
            $request
        );
    }

    return $this->render('registration/register.html.twig', [
        'registrationForm' => $form->createView(),
    ]);
}
    /*#[Route('/verify/email', name: 'app_verify_email')]
    public function verifyUserEmail(Request $request): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        // validate email confirmation link, sets User::isVerified=true and persists
        try {
            $this->emailVerifier->handleEmailConfirmation($request, $this->getUser());
        } catch (VerifyEmailExceptionInterface $exception) {
            $this->addFlash('verify_email_error', $exception->getReason());

            return $this->redirectToRoute('app_register');
        }

        // @TODO Change the redirect on success and handle or remove the flash message in your templates
        $this->addFlash('success', 'Your email address has been verified.');

		return $this->redirectToRoute( 'app_index' );
    }
    #[Route('/test-email', name: 'app_test_email')]
public function testEmail(MailerInterface $mailer): Response
{
    $email = (new Email())
        ->from('bilel.khabtani11@gmail.com') 
        ->to('innovahealth2025@gmail.com') // Adresse de destination
        ->subject('Test Email')
        ->text('Ceci est un email de test.');

    $mailer->send($email);

    return new Response('Email de test envoyé avec succès !');
}*/
#[Route('/verify/email/{id}/{token}', name: 'app_verify_email')]
public function verifyUserEmail(int $id, string $token, EntityManagerInterface $entityManager): Response
{
    
    // Trouver l'utilisateur
    $user = $entityManager->getRepository(Utilisateur::class)->find($id);

    if (!$user) {
        throw $this->createNotFoundException('Utilisateur introuvable.');
    }

    // Vérifier le token
    if ($user->getConfirmationToken() !== $token) {
        $this->addFlash('error', 'Le token de confirmation est invalide.');
        return $this->redirectToRoute('app_register');
    }

    // Marquer l'utilisateur comme vérifié
    $user->setIsVerified(true);
    $user->setConfirmationToken(null); // Supprimer le token après vérification
    $entityManager->flush();

    $this->addFlash('success', 'Votre adresse email a été vérifiée avec succès.');
    return $this->redirectToRoute('app_login');
}


    #[Route('/profile', name: 'app_profile')]
    public function editProfile(Request $request, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();

        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->remove('email'); // Supprimez le champ email
        $form->remove('plainPassword'); // Supprimez le champ mot de passe
        $form->remove('type'); // Supprimez le champ type
        $form->remove('agreeTerms'); // Supprimez le champ acceptation des conditions d'utilisation

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($user);
            $entityManager->flush();

            $this->addFlash('success', 'Votre profil a été mis à jour avec succès.');
            return $this->redirectToRoute('app_profile');
        }

        return $this->render('profile/edit.html.twig', [
            'registrationForm' => $form->createView(),
        ]);
    }
}