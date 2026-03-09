<?php

namespace App\Controller;

use App\Repository\BrandRepository;
use App\Service\CacheManager;
use App\Service\RedisCacheManager;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;
use App\Repository\CarRepository;
class DefaultController extends AbstractController
{
    public function __construct(
        private readonly CarRepository $carRepository,
        private readonly BrandRepository $brandRepository,
        private readonly CacheManager $cacheManager,
        private readonly RedisCacheManager $redisCacheManager
    ){

    }
    #[Route('/hello/demo', name: 'app_hello_demo1')]
    public function hello_demo(): Response{
        $car2 = $this->carRepository->find(2);
        $car2->setName('SuperToyota');
        $this->carRepository->save($car2, true);

        $car3 = new \App\Entity\Car();
        $brand1 = new \App\Entity\Brand();
        $brand1->setName("KIA");
        $this->brandRepository->save($brand1, true);

        $car3->setBrand($brand1);
        $car3->setName('New KIA');
        $this->carRepository->save($car3, true);

        $filteredCars = $this->carRepository->findCarsWithIdGreater(1);
        return $this->render('demo/hello_demo.html.twig', ['value' => 1, 'filteredCars' => $filteredCars, ]);
    }

    #[Route('/hello/demo/cars', name: 'app_hello_demo2')]
    public function hello_demo_cars(): Response{
        $allCars = $this->cacheManager->get('all_cars');
        if (!$allCars) {
            $allCars = $this->carRepository->findAll();
            $this->cacheManager->set('all_cars', $allCars);
        }

        return $this->render('/demo/hello_demo_cars.html.twig',
            ['allCars' => $allCars,
            ]
        );
    }
    #[Route('/hello/number/cars', name: 'app_hello_demo3')]
    public function numberOfCars(): Response
    {
        $numberCars = $this->redisCacheManager->get('number_cars');
        if (!$numberCars) {
            $numberCars = count($this->carRepository->findAll());
            $this->redisCacheManager->set('number_cars', $numberCars);
        }
        return $this->render('/demo/number_cars.html.twig', ['numberCars' => $numberCars]);
    }

    #[Route('/hello/demo/json', name: 'app_hello_demo4')]
    public function helloDemo(): Response
    {
        $carsInfo = $this->redisCacheManager->get('carsInfo');
        if (!$carsInfo) {
            $numberCars = count($this->carRepository->findAll());
            $numberOfToyota = count($this->carRepository->findCarsWithIdGreater(2));
            $carsInfo = ['number_cars' => $numberCars, 'number_of_toyota' => $numberOfToyota];
            $this->redisCacheManager->set('carsInfo', json_encode($carsInfo));
        } else {
            $carsInfo = json_decode($carsInfo, true);
        }

        $allCars = $this->carRepository->findAll();
        return $this->render(
            'demo/hello_demo_json.html.twig',
            [
                'cars' => $allCars,
                'carsInfo' => $carsInfo
            ]
        );
    }


}
