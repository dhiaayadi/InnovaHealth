<?php

namespace App\Controller;

use PharIo\Manifest\Email;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email as MimeEmail;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('', name: 'app_home')]
    public function index(): Response
    {
        
        return $this->render('home/index.html.twig', [
            'controller_name' => 'HomeController',
        ]);
    }



    #[Route('/send-test-email', name: 'send_test_email')]
    public function sendEmail(MailerInterface $mailer): Response
    {
        $email = (new MimeEmail())
            ->from('test@example.com')
            ->to('recipient@example.com')
            ->subject('Test Email via MailDev')
            ->text('This is a test email.');

        $mailer->send($email);

        return new Response('Email sent successfully!');
    }

}
