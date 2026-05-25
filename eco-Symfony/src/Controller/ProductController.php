<?php

declare(strict_types=1);

namespace App\Controller;

use App\Form\Type\AddToCartType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProductController extends AbstractController
{
    #[Route(path: '/product', name: 'app_product')]
    public function show(): Response
    {
        $form = $this->createForm(AddToCartType::class);

        return $this->render('product/show.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route(path: '/cart', name: 'app_cart', methods: ['POST'])]
    public function cart(Request $request): Response
    {
        $form = $this->createForm(AddToCartType::class);
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            $this->addFlash('danger', 'Le formulaire produit est invalide.');

            return $this->redirectToRoute('app_product');
        }

        /** @var array{quantity:int, color:string} $data */
        $data = $form->getData();

        $this->addFlash(
            'success',
            sprintf(
                'Produit ajoute au panier: %d article(s), couleur %s.',
                $data['quantity'],
                $data['color']
            )
        );

        return $this->redirectToRoute('app_product');
    }
}
