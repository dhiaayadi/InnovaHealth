<?php
 
namespace App\Controller;
 
use KnpU\OAuth2ClientBundle\Client\ClientRegistry;
use League\OAuth2\Client\Provider\Exception\IdentityProviderException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use App\Entity\User;
use App\Entity\Utilisateur;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Security\Http\Authentication\UserAuthenticatorInterface;
use App\Security\AppAuthenticator;
 
class FacebookController extends AbstractController
{
    

    #[Route('/connect/facebook', name: 'connect_facebook_start')]
    public function connectAction(ClientRegistry $clientRegistry)
    {
        if ($this->getUser()) {
            return $this->redirectToRoute('app_index');
        }
        return $clientRegistry
            ->getClient('facebook_main')
            ->redirect([],[
                'public_profile', 'email'
        ]);
    }
 
    
    #[Route('/connect/facebook/check', name: 'connect_facebook_check')]
    public function connectCheckAction(
        Request $request, 
        ClientRegistry $clientRegistry, 
        UserPasswordHasherInterface $userPasswordHasher,
        EntityManagerInterface $entityManager,
        UserAuthenticatorInterface $userAuthenticator,
        AppAuthenticator $authenticator)
    {
        if ($this->getUser()) {
            return $this->redirectToRoute('app_index');
        }
 
        $client = $clientRegistry->getClient('facebook_main');
        try {
             /** @var \League\OAuth2\Client\Provider\FacebookUser $facebookUser*/
            $facebookUser = $client->fetchUser();
            // check if email exist
            $existingUser  = $entityManager->getRepository(Utilisateur::class)
                                ->findOneBy(['email' => $facebookUser->getEmail()]);
            if($existingUser){
                return $userAuthenticator->authenticateUser(
                    $existingUser,
                    $authenticator,
                    $request
                );
            }
 
            $user = new Utilisateur();
            $user->setPassword(
                $userPasswordHasher->hashPassword(
                    $user,
                    $facebookUser->getId()
                )
            );
            $user->setIsVerified(true);
            $user->setEmail($facebookUser->getEmail());
            $user->setNom($facebookUser->getLastName());
            $user->setPrenom($facebookUser->getFirstName());
            $user->setType('patient');
            $entityManager->persist($user);
            $entityManager->flush();
            return $userAuthenticator->authenticateUser(
                $user,
                $authenticator,
                $request
            );
        } catch (IdentityProviderException $e) {
            var_dump($e->getMessage()); die;
        }
    }
}