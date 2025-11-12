<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        $categories = [
            [
                'name' => 'Men',
                'image' => 'https://i.pinimg.com/736x/b0/5e/4f/b05e4fbfcc1671045714c87f650d5cc3.jpg',
                'link' => '/category/men',
            ],
            [
                'name' => 'Women',
                'image' => 'https://s.alicdn.com/@sc04/kf/H7101c757870c4010a4b751b75517b993w.jpg_720x720q50.jpg',
                'link' => '/category/women',
            ],
            [
                'name' => 'Accessories',
                'image' => 'https://cdn.notonthehighstreet.com/fs/8f/58/dca5-3f0d-4510-a290-1c52e42595e9/preview_personalised-star-shoulder-shopper.jpg',
                'link' => '/category/accessories',
            ],
            [
                'name' => 'Boys',
                'image' => 'https://i.etsystatic.com/11463421/r/il/2007e2/3546997770/il_fullxfull.3546997770_6da9.jpg',
                'link' => '/category/boys',
            ],
            [
                'name' => 'Girls',
                'image' => 'https://5.imimg.com/data5/BR/VN/RO/ANDROID-5045267/product-jpeg-500x500.jpg',
                'link' => '/category/girls',
            ],
            [
                'name' => 'Babies',
                'image' => 'https://i.etsystatic.com/9170477/r/il/86d30b/3632967475/il_570xN.3632967475_qjw6.jpg',
                'link' => '/category/babies',
            ],
        ];

        return view('pages/home', [
            'categories' => $categories,
            'promo' => 'Spring Collection 2025',
            'tagline' => 'Feel the fashion, wear the comfort',
            'button_link' => '/spring'
        ]);
    }
}
