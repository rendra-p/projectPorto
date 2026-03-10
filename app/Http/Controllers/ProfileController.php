<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        return view('profile', [
            'organization' => [
                'name' => 'Sanggar Rupa Nada Nusantara',
                'tagline' => 'Merawat tradisi, menyalakan kreasi.',
                'description' => 'Organisasi seni budaya yang berfokus pada pelestarian seni tradisional dan pengembangan karya kontemporer berbasis kearifan lokal.',
                'city' => 'Yogyakarta, Indonesia',
                'founded' => '2012',
            ],
            'highlights' => [
                ['label' => 'Program Tahunan', 'value' => '24+'],
                ['label' => 'Mitra Komunitas', 'value' => '40'],
                ['label' => 'Peserta Aktif', 'value' => '1.200+'],
            ],
            'programs' => [
                [
                    'title' => 'Kelas Tari Tradisi',
                    'description' => 'Pelatihan tari klasik dan tari rakyat untuk anak, remaja, dan dewasa setiap akhir pekan.',
                ],
                [
                    'title' => 'Lokakarya Musik Etnik',
                    'description' => 'Pengenalan instrumen daerah seperti gamelan, angklung, dan kolintang dengan mentor berpengalaman.',
                ],
                [
                    'title' => 'Festival Budaya Kampung',
                    'description' => 'Program tahunan yang menghadirkan pertunjukan lintas komunitas dan pasar karya kreatif lokal.',
                ],
            ],
            'galleries' => [
                ['title' => 'Pentas Malam Budaya', 'category' => 'Pertunjukan', 'image' => 'images/culture/gallery-performance.svg'],
                ['title' => 'Pameran Kriya Lokal', 'category' => 'Pameran', 'image' => 'images/culture/gallery-exhibition.svg'],
                ['title' => 'Kelas Anak Nusantara', 'category' => 'Edukasi', 'image' => 'images/culture/gallery-class.svg'],
                ['title' => 'Kolaborasi Seniman Muda', 'category' => 'Kolaborasi', 'image' => 'images/culture/gallery-collab.svg'],
            ],
            'contacts' => [
                'address' => 'Jl. Cempaka Budaya No. 15, Yogyakarta',
                'email' => 'halo@sanggarrupanada.org',
                'phone' => '+62 812-3456-7890',
                'instagram' => '@sanggarrupanada',
            ],
        ]);
    }
}
