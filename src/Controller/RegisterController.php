<?php

declare(strict_types=1);

namespace App\Controller;

use App\DTO\Newsletter;
use App\Service\Mailer\Mailer;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

final class RegisterController extends AbstractController
{
    // Injecter le service register spécifique
    public function __construct(private Mailer $mailer)
    {
    }

    #[Route('/register-form', name: 'app_register_form')]
    public function form(): Response
    {
        return $this->render('register/index.html.twig');
    }

    #[Route(path: '/register-user', name: 'app_register_user', methods: ['POST'])]
    public function registerUser(
        #[MapRequestPayload] Newsletter $data,
    ): Response {
        $this->mailer->send(
            to: $data->email,
            subject: 'Bienvenue sur notre plateforme !',
            body: '
                <h1>Bienvenue !</h1>
                <p>Votre compte a été créé avec succès.</p>
                <p>Merci de nous avoir rejoint,<br>L\'équipe EHEI</p>
            '
        );

        $this->addFlash('success', 'Inscription réussie ! Un email de confirmation a été envoyé.');
        return $this->redirectToRoute('app_register_form');
    }
}
