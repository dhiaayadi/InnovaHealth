<?php

// src/Service/EmailService.php
namespace App\Service;

use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Psr\Log\LoggerInterface;
use Twig\Environment;

class EmailService
{
    private $mailer;
    private $logger;
    private $twig;
    private $fromEmail;

    public function __construct(
        MailerInterface $mailer,
        LoggerInterface $logger,
        Environment $twig,
        string $fromEmail  // Adresse e-mail de l'expéditeur
    ) {
        $this->mailer = $mailer;
        $this->logger = $logger;
        $this->twig = $twig;
        $this->fromEmail = $fromEmail;
    }

    public function sendEmail(string $toEmail, string $subject, string $content, bool $isHtml = false): bool
    {
        try {
            $email = (new Email())
                ->from($this->fromEmail)  // Utilisation de l'adresse configurée
                ->to($toEmail)
                ->subject($subject);

            if ($isHtml) {
                $email->html($content);
            } else {
                $email->text($content);
            }

            $this->mailer->send($email);
            return true;
        } catch (\Exception $e) {
            $this->logger->error('Erreur lors de l\'envoi de l\'e-mail : ' . $e->getMessage());
            return false;
        }
    }

    public function sendEmailWithTemplate(string $toEmail, string $subject, string $template, array $context = []): bool
    {
        try {
            $content = $this->twig->render($template, $context);
            return $this->sendEmail($toEmail, $subject, $content, true);
        } catch (\Exception $e) {
            $this->logger->error('Erreur lors du rendu du template Twig : ' . $e->getMessage());
            return false;
        }
    }
}