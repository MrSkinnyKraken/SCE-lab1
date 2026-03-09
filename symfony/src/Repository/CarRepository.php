<?php

namespace App\Repository;

use App\Entity\Car;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Car>
 */
class CarRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Car::class);
    }

    //all repository methods must start with "find..."
    public function findCarsWithIdGreater(int $value): array{
        $qb =  $this->createQueryBuilder('c');
        $query = $qb->where($qb->expr()->gt('c.id', ':value'));
        $query->setParameter('value', $value);
        return $query->getQuery()->getResult();
    }

    public function save(Car $car, bool $flush = false): void{
        $this->getEntityManager()->persist($car);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
}
