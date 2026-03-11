<?php

namespace App\Controller;

use App\Repository\SongRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MyporfilemusicController extends AbstractController
{
    #[\Symfony\Component\Routing\Annotation\Route('/', name: 'app_default')]
    #[Route('/', name: 'app_default')]
    public function defaultRedirect(SongRepository $songRepository): Response
    {
        if ($this->getUser()) {
            return $this->redirectToRoute('app_home');
        }

        return $this->render('music/myprofilemusic.html.twig', [
            'recentSongs' => $songRepository->findBy(['isPublic' => true], ['createdAt' => 'DESC'], 5),
            'userSongs' => null
        ]);
    }

}
