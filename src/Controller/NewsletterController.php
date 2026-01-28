<?php

declare(strict_types=1);

namespace App\Controller;

use App\DTO\Newsletter;
use App\Service\Mailer\Mailer;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

final class NewsletterController extends AbstractController
{
    public function __construct(private Mailer $mailer)
    {
    }

    #[Route('/newsletter', name: 'app_newsletter')]
    public function index(): Response
    {
        return $this->render('newsletter/index.html.twig');
    }

    #[Route(path: '/register', name: 'app_newsletter_register', methods: ['POST'])]
    public function registerNewsletter(
        #[MapRequestPayload] Newsletter $newsletter,
    ): Response {
        // Log pour déboguer
        error_log("=== ENVOI EMAIL ===");
        error_log("To: " . $newsletter->email);
        error_log("From: newsletter@eheio.ma");
        
        $this->mailer->send(
            to: $newsletter->email,
            subject: 'Bienvenue à notre newsletter !',
            body: '
                <h1>Merci pour votre inscription !</h1>
                <p>Vous recevrez désormais nos dernières nouvelles et offres spéciales.</p>
                <p>À bientôt,<br>L\'équipe EHEI</p>
            '
        );

        error_log("=== EMAIL ENVOYÉ (simulé) ===");
        
        $this->addFlash('success', 'Inscription à la newsletter confirmée !');
        return $this->redirectToRoute('app_newsletter');
    }
}
