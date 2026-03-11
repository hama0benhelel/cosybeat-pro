<?php

namespace App\Service;

use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\String\Slugger\SluggerInterface;

class FileUploader
{
    private string $audioDirectory;
    private string $coverDirectory;
    private SluggerInterface $slugger;

    public function __construct(ParameterBagInterface $params, SluggerInterface $slugger)
    {
        $this->audioDirectory = $params->get('audio_directory');
        $this->coverDirectory = $params->get('cover_directory');
        $this->slugger = $slugger;
    }

    public function uploadAudio(UploadedFile $file): string
    {
        return $this->upload($file, $this->audioDirectory, 'audio');
    }

    public function uploadCover(UploadedFile $file): string
    {
        return $this->upload($file, $this->coverDirectory, 'cover');
    }

    private function upload(UploadedFile $file, string $directory, string $prefix): string
    {
        $originalFilename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $safeFilename = $this->slugger->slug($originalFilename);
        $fileName = $prefix . '_' . $safeFilename . '_' . uniqid() . '.' . $file->guessExtension();

        try {
            $file->move($directory, $fileName);
        } catch (FileException $e) {
            throw new \Exception("Erreur de téléchargement du fichier : " . $e->getMessage());
        }

        return $fileName;
    }

    public function getAudioDuration(string $filePath): ?string
    {
        if (class_exists('\getID3')) {
            $getID3 = new \getID3();
            $fileInfo = $getID3->analyze($this->audioDirectory . '/' . $filePath);
            return $fileInfo['playtime_string'] ?? null;
        }

        // Add ffmpeg support here if needed

        return null;
    }
}
