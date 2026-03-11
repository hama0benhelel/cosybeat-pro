<?php

namespace App\Form;

use App\Entity\Song;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\NotBlank;

class SongFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
                'label' => 'Song Title',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => ' '
                ],
                'constraints' => [
                    new NotBlank(['message' => 'Please enter a song title']),
                ]
            ])
            ->add('artist', TextType::class, [
                'label' => 'Artist Name',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => ' '
                ],
                'constraints' => [
                    new NotBlank(['message' => 'Please enter an artist name']),
                ]
            ])
            ->add('audioFile', FileType::class, [
                'label' => 'Audio File',
                'mapped' => false,
                'required' => true,
                'attr' => [
                    'accept' => '.mp3,.wav'
                ],
                'constraints' => [
                    new NotBlank(['message' => 'Please upload an audio file']),
                    new File([
                        'maxSize' => '20M',
                        'mimeTypes' => [
                            'audio/mpeg',
                            'audio/wav',
                            'audio/x-wav',
                        ],
                        'mimeTypesMessage' => 'Please upload a valid audio file (MP3 or WAV)',
                    ])
                ],
            ])
            ->add('coverFile', FileType::class, [
                'label' => 'Cover Image',
                'mapped' => false,
                'required' => true,
                'attr' => [
                    'accept' => 'image/*'
                ],
                'constraints' => [
                    new NotBlank(['message' => 'Please upload a cover image']),
                    new File([
                        'maxSize' => '2M',
                        'mimeTypes' => [
                            'image/jpeg',
                            'image/png',
                        ],
                        'mimeTypesMessage' => 'Please upload a valid image (JPG or PNG)',
                    ])
                ],
            ])
            ->add('isPublic', CheckboxType::class, [
                'label' => 'Make Public',
                'required' => false,
                'data' => true,
                'attr' => [
                    'class' => ''
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Song::class,
        ]);
    }
}