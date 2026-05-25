<?php

declare(strict_types=1);

namespace App\Controller;

use App\Form\Type\SubscribeType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class SubscribeController extends AbstractController
{
    public function showForm(): Response
    {
        $form = $this->createForm(SubscribeType::class);

        return $this->render('subscribe/index.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route(path: '/subscribe', name: 'app_subscribe', methods: ['POST'])]
    public function proceed(Request $request): Response
    {
        $form = $this->createForm(SubscribeType::class);
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            $this->addFlash('danger', 'Inscription impossible. Verifiez votre adresse email.');

            return $this->redirect($request->headers->get('referer') ?: $this->generateUrl('app_page'));
        }

        /** @var array{email:string} $data */
        $data = $form->getData();

        $this->addFlash('success', sprintf('Merci ! %s est inscrit(e) a la newsletter.', $data['email']));

        return $this->redirect($request->headers->get('referer') ?: $this->generateUrl('app_page'));
    }
}
