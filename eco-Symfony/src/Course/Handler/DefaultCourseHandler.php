<?php

namespace App\Course\Handler;

use App\Course\Factory\DefaultCourseFactory;
use App\DTO\Course;
use App\Entity\CatalogCourse;
use App\Repository\CatalogCourseRepository;

class DefaultCourseHandler implements SimilarCourseProviderInterface
{
    private const FALLBACK_COURSES = [
        'introduction-a-la-programmation' => [
            'name' => 'Introduction à la programmation',
            'price' => 49.99,
            'synopsis' => 'Apprenez les bases de la programmation avec Python.',
            'description' => 'Ce cours couvre les fondamentaux de la programmation, y compris les variables, les boucles, les fonctions et les structures de données.',
            'image' => 'images/course-programmation.svg',
            'author' => 'Alice Dupont',
            'category' => 'Informatique',
        ],
        'analyse-financiere' => [
            'name' => 'Analyse financière',
            'price' => 79.00,
            'synopsis' => 'Comprendre les états financiers et les indicateurs clés.',
            'description' => 'Ce cours vous guide à travers l’analyse des bilans, des comptes de résultat et des flux de trésorerie.',
            'image' => 'images/course-analyse.svg',
            'author' => 'Jean Martin',
            'category' => 'Finance',
        ],
        'photographie-numerique' => [
            'name' => 'Photographie numérique',
            'price' => 59.50,
            'synopsis' => 'Maîtrisez votre appareil photo et composez des images percutantes.',
            'description' => 'Apprenez les techniques de prise de vue, de composition, et de retouche photo avec des outils professionnels.',
            'image' => 'images/course-photographie.svg',
            'author' => 'Sophie Bernard',
            'category' => 'Arts visuels',
        ],
    ];

    public function __construct(
        private readonly DefaultCourseFactory $factory,
        private readonly CatalogCourseRepository $catalogCourseRepository,
    ) {
    }

    public function fetchAllCourses(): array
    {
        try {
            $courses = $this->catalogCourseRepository->findAllOrderedByName();

            if ([] !== $courses) {
                $mappedCourses = [];

                foreach ($courses as $course) {
                    $mappedCourses[$course->getSlug()] = $this->mapEntityToDto($course);
                }

                return $mappedCourses;
            }
        } catch (\Throwable) {
        }

        return $this->buildFallbackCourses();
    }

    public function getCourseBySlug(string $slug): ?Course
    {
        try {
            $course = $this->catalogCourseRepository->findOneBySlug($slug);

            if (null !== $course) {
                return $this->mapEntityToDto($course);
            }
        } catch (\Throwable) {
        }

        return $this->buildFallbackCourses()[$slug] ?? null;
    }

    public function findSimilarCourses(int $limit): array
    {
        $courses = $this->fetchAllCourses();

        $keys = \array_flip(\array_rand($courses, $limit));

        return \array_intersect_ukey($courses, $keys, fn (string $a, $b) => $a <=> $b);
    }

    public function getSimilarCourses(Course $course, int $limit): array
    {
        $courses = $this->fetchAllCourses();

        $keys = \array_flip(\array_rand($courses, $limit));

        return \array_intersect_ukey($courses, $keys, fn (string $a, $b) => $a <=> $b);
    }

    /** @return array<string, Course> */
    private function buildFallbackCourses(): array
    {
        $courses = [];

        foreach (self::FALLBACK_COURSES as $slug => $data) {
            $courses[$slug] = $this->factory->create($data);
        }

        return $courses;
    }

    private function mapEntityToDto(CatalogCourse $course): Course
    {
        return $this->factory->create([
            'name' => $course->getName(),
            'price' => $course->getPrice(),
            'synopsis' => $course->getSynopsis(),
            'description' => $course->getDescription(),
            'image' => $course->getImage(),
            'author' => $course->getAuthorName(),
            'category' => $course->getCategoryName(),
        ]);
    }
}
