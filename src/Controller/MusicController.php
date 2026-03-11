<?php

namespace App\Controller;

use App\Entity\Song;
use App\Form\SongFormType;
use App\Repository\SongRepository;
use App\Service\FileUploader;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class MusicController extends AbstractController
{

//    #[Route('/', name: 'app_default')]
//    public function defaultRedirect(): Response
//    {
//        // Si l'utilisateur est connecté, rediriger vers la page d'accueil
//        if ($this->getUser()) {
//            return $this->redirectToRoute('app_home');
//        }
//
//        // Sinon, rediriger vers la page de connexion
//        return $this->redirectToRoute('app_login');
//    }

    // src/Controller/MusicController.php
    #[Route('/home', name: 'app_home')]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function index(SongRepository $songRepository): Response
    {
        return $this->render('music/index.html.twig', [
            'recentSongs' => $songRepository->findBy(['isPublic' => true], ['createdAt' => 'DESC'], 5),
            'userSongs' => $songRepository->findBy(['user' => $this->getUser()], ['createdAt' => 'DESC'])
        ]);
    }

    #[Route('/upload', name: 'app_upload')]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function upload(Request $request, FileUploader $fileUploader, EntityManagerInterface $entityManager): Response
    {
        $song = new Song();
        $form = $this->createForm(SongFormType::class, $song);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Récupérer les fichiers uploadés
            $audioFile = $form->get('audioFile')->getData();
            $coverFile = $form->get('coverFile')->getData();

            if ($audioFile && $coverFile) {
                // Upload des fichiers
                $audioFilename = $fileUploader->uploadAudio($audioFile);
                $coverFilename = $fileUploader->uploadCover($coverFile);

                // Associer les fichiers à l'entité Song
                $song->setAudioPath($audioFilename);
                $song->setCoverPath($coverFilename);

                // Calculer la durée si possible
                $duration = $fileUploader->getAudioDuration($audioFilename);
                if ($duration) {
                    $song->setDuration($duration);
                }

                // Associer l'utilisateur connecté
                $song->setUser($this->getUser());

                // Sauvegarder en base de données
                $entityManager->persist($song);
                $entityManager->flush();

                $this->addFlash('success', 'Your song has been uploaded successfully!');

                return $this->redirectToRoute('app_home');
            }
        }

        return $this->render('music/upload.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/song/{id}', name: 'app_song_view')]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function view(Song $song): Response
    {
        // Vérifier si l'utilisateur a le droit de voir cette chanson
        if (!$song->isIsPublic() && $song->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à cette chanson.');
        }

        return $this->render('music/profile.html.twig', [
            'song' => $song,
        ]);
    }


    #[Route('/song/{id}/delete', name: 'app_song_delete')]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function delete(Song $song, EntityManagerInterface $entityManager): Response
    {
        // Vérifier si l'utilisateur est le propriétaire de la chanson
        if ($song->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('Vous n\'êtes pas autorisé à supprimer cette chanson.');
        }

        $entityManager->remove($song);
        $entityManager->flush();

        $this->addFlash('success', 'La chanson a été supprimée avec succès.');

        return $this->redirectToRoute('app_home');
    }
}