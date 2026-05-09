<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\Envelope;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\RawMessage;
use Symfony\Component\Routing\Attribute\Route;

class IndexController extends AbstractController
{
    #[Route('/', name: 'app_index')]
    public function index(MailerInterface $mailer): Response
    {
        $rawMessage = new RawMessage('MIME_CONTENT_HERE');
        $envelope = new Envelope(new Address('sender@example.com'), [new Address('recipient@example.com')]);

        $mailer->send($rawMessage, $envelope);
        $mailer->send($rawMessage, $envelope);
        $mailer->send($rawMessage, $envelope);
        $mailer->send($rawMessage, $envelope);

		return $this->render('base.html.twig');
	}
}
