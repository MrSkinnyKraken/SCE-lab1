<?php

namespace App\Controller;

use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class LuckyController extends AbstractController
{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository){
        $this->userRepository = $userRepository;
    }

    #[Route('/lucky/number')]
    public function number(): Response{
        $user = $this->userRepository->find(1);

        $number = $user->getId();

        return $this->render('lucky/number.html.twig', ['number' => $number]);
    }
}
