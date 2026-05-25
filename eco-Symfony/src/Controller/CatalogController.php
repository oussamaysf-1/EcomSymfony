<?php

declare(strict_types=1);

namespace App\Controller;

use App\Course\Handler\DefaultCourseHandler;
use App\Form\Type\AddToWishlistType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/catalog', name: 'app_catalog_')]
class CatalogController extends AbstractController
{
    public function __construct(private readonly DefaultCourseHandler $courseHandler)
    {
    }

    #[Route(path: '/{slug}', name: 'view', methods: ['GET', 'POST'])]
    public function show(Request $request, string $slug): Response
    {
        $course = $this->courseHandler->getCourseBySlug($slug);

        if (null === $course) {
            throw $this->createNotFoundException('La page que vous demandez est introuvable.');
        }

        $form = $this->createForm(AddToWishlistType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            if ($form->isValid()) {
                $session = $request->getSession();
                $wishlist = $session->get('wishlist', []);
                if (!in_array($slug, $wishlist, true)) {
                    $wishlist[] = $slug;
                    $session->set('wishlist', $wishlist);
                }
                $this->addFlash('success', sprintf('Le cours "%s" a ete ajoute a votre wishlist.', $course->getName()));
            } else {
                $this->addFlash('danger', 'Impossible d\'ajouter ce cours a la wishlist.');
            }

            return $this->redirectToRoute('app_catalog_view', ['slug' => $slug]);
        }

        return $this->render('catalog/show.html.twig', [
            'course' => $course,
            'form' => $form,
        ]);
    }

    #[Route(path: '/wishlist', name: 'wishlist', priority: 2)]
    public function wishlist(Request $request): Response
    {
        $session = $request->getSession();
        $wishlistSlugs = $session->get('wishlist', []);

        $wishlistCourses = [];
        foreach ($wishlistSlugs as $slug) {
            $course = $this->courseHandler->getCourseBySlug($slug);
            if ($course !== null) {
                $wishlistCourses[] = $course;
            }
        }

        return $this->render('catalog/wishlist.html.twig', [
            'courses' => $wishlistCourses,
        ]);
    }

    #[Route(path: '/wishlist/remove/{slug}', name: 'wishlist_remove', methods: ['POST'], priority: 2)]
    public function removeFromWishlist(Request $request, string $slug): Response
    {
        $session = $request->getSession();
        $wishlist = $session->get('wishlist', []);

        if (($key = array_search($slug, $wishlist, true)) !== false) {
            unset($wishlist[$key]);
            $session->set('wishlist', array_values($wishlist));
            $this->addFlash('success', 'Le cours a été retiré de votre wishlist.');
        }

        return $this->redirectToRoute('app_catalog_wishlist');
    }

    #[Route(path: '/all', name: 'all', priority: 1)]
    public function all(): Response
    {
        return $this->render('catalog/index.html.twig', [
            'courses' => $this->courseHandler->fetchAllCourses(),
        ]);
    }

    public function similarCourses(int $limit = 2): Response
    {
        return $this->render('catalog/similar_courses.html.twig', [
            'courses' => $this->courseHandler->findSimilarCourses($limit),
        ]);
    }
}
