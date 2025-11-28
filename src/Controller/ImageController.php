<?php

namespace App\Controller;

use App\Model\Image;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ImageController extends AbstractController
{
    #[Route('/gallery', name: 'gallery')]
    public function getSomeImages(): Response
    {
        // Создаем массив экземпляров класса Image
        $images = [
            new Image(1,
                '/images/image1.webp',
                'https://wallpapers.com/images/hd/butterfly-profile-pictures-1920-x-1200-4q9a00ddcch21jbc.jpg'
            ),
            new Image(2,
                '/images/image2.webp', 
                'https://i.pinimg.com/originals/89/55/f4/8955f4f8e79de4fe062e126e48b4b3ec.jpg'
            ),
            new Image(3,
                '/images/image3.webp',
                'https://i.pinimg.com/originals/ec/08/c7/ec08c7b9594fce1f606bcfa5512cf328.jpg'
            ),
            new Image(4,
                '/images/image4.webp',
                'https://wallpapers.com/images/hd/hd-background-c576i2cvgefcpk0b.jpg'
            ),
        ];

        // Отрисовываем шаблон gallery.html.twig с массивом изображений
        return $this->render('gallery.html.twig', [
            'images' => $images
        ]);
    }
}