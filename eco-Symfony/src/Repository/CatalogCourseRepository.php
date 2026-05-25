<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\CatalogCourse;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<CatalogCourse>
 */
class CatalogCourseRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, CatalogCourse::class);
    }

    /** @return list<CatalogCourse> */
    public function findAllOrderedByName(): array
    {
        return $this->createQueryBuilder('course')
            ->orderBy('course.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findOneBySlug(string $slug): ?CatalogCourse
    {
        return $this->findOneBy(['slug' => $slug]);
    }
}
