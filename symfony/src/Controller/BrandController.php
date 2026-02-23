<?php

namespace App\Controller;

use App\Entity\Brand;
use App\Repository\BrandRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class BrandController extends AbstractController
{
    public function __construct(private readonly BrandRepository $brandRepository){

    }
    #[Route('/brand/{id}', name: 'app_brand_detail')]
    public function detail(int $id): Response
    {
        $brand = $this->brandRepository->find($id);
        if (!$brand) {
            throw $this->createNotFoundException('La marca no existeix');
        }

        return $this->render('brand/detail.html.twig', [
            'brand' => $brand,
        ]);
    }
}
