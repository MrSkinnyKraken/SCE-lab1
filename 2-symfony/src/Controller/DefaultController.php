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
        return $this->render('/lucky/hello_demo.html.twig', ['number' => 10]);
    }

    #[Route('/hello/demo/car', name: 'app_hello_demo_car')]
    public function app_hello_demo_car(): Response{
        $firstCar = $this->carRepository->find(1);

        return $this->render('/lucky/hello_demo_car.html.twig', ['nom' => $firstCar->getName()]);
    }

    #[Route('/hello/demo/cars', name: 'app_hello_demo_cars')]
    public function app_hello_demo_cars(): Response{
        $cars = $this->carRepository->findAll();

        return $this->render('/lucky/hello_demo_cars.html.twig', ['cars' => $cars]);

    }
}
