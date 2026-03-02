<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;
use App\Repository\CarRepository;
class DefaultController extends AbstractController
{
    public function __construct(
        private readonly CarRepository $carRepository,
    ){

    }
    #[Route('/hello/demo', name: 'app_hello_demo')]
    public function hello_demo(): Response{
        $firstCar = $this->carRepository->find(5);
        return $this->render('/demo/hello_demo.html.twig',
            ['firstCar' => $firstCar,
            ]
        );
    }

    #[Route('/hello/demo/cars', name: 'app_hello_demo')]
    public function hello_demo_cars(): Response{
        $cars = $this->carRepository->findAll();
        return $this->render('/demo/hello_demo_cars.html.twig',
            ['cars' => $cars,
            ]
        );
    }

}
