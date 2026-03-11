<?php

namespace App\Controller;

use App\Entity\Song;
use App\Repository\SongRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;

class ProfileController extends AbstractController
{
    #[Route('/profile', name: 'app_profile')]
    public function index(SongRepository $songRepository): Response
    {
        // Cette méthode affiche la page profile
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        return $this->render('music/profile.html.twig', [
            'recentSongs' => $songRepository->findBy(['isPublic' => true], ['createdAt' => 'DESC'], 5),
            'userSongs' => $songRepository->findBy(['user' => $this->getUser()], ['createdAt' => 'DESC'])
        ]);
    }

    #[Route('/song/{id}/delete', name: 'app_song_delete', methods: ['POST'])]
    public function delete(Request $request, Song $song, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        // Vérifie que c’est bien le propriétaire
        if ($song->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('Vous n\'êtes pas autorisé à supprimer cette chanson.');
        }

        // Vérifie le token CSRF
        if ($this->isCsrfTokenValid('delete'.$song->getId(), $request->request->get('_token'))) {
            $entityManager->remove($song);
            $entityManager->flush();

            $this->addFlash('success', 'La chanson a été supprimée.');
        } else {
            $this->addFlash('error', 'Jeton CSRF invalide.');
        }

        return $this->redirectToRoute('app_profile');
    }

}
