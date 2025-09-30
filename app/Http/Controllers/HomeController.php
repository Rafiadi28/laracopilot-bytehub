<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $schoolData = [
            'name' => 'SMK Nusantara Teknologi',
            'npsn' => '12345678',
            'address' => 'Jl. Pendidikan No. 123, Jakarta Selatan',
            'phone' => '(021) 7654-3210',
            'email' => 'info@smknustek.sch.id',
            'website' => 'www.smknustek.sch.id',
            'accreditation' => 'A',
            'established' => '1995'
        ];

        $programs = [
            [
                'code' => 'RPL',
                'name' => 'Rekayasa Perangkat Lunak',
                'description' => 'Program keahlian yang mempelajari pengembangan software dan aplikasi',
                'career_prospects' => ['Web Developer', 'Mobile Developer', 'Software Engineer', 'System Analyst'],
                'icon' => 'laptop-code'
            ],
            [
                'code' => 'MP',
                'name' => 'Manajemen Perkantoran',
                'description' => 'Program keahlian yang mempelajari administrasi dan manajemen kantor modern',
                'career_prospects' => ['Admin Officer', 'Secretary', 'Office Manager', 'Customer Service'],
                'icon' => 'building'
            ],
            [
                'code' => 'TSM',
                'name' => 'Teknik Sepeda Motor',
                'description' => 'Program keahlian yang mempelajari perawatan dan perbaikan sepeda motor',
                'career_prospects' => ['Mekanik Motor', 'Service Advisor', 'Spare Part Specialist', 'Workshop Owner'],
                'icon' => 'motorcycle'
            ],
            [
                'code' => 'AKL',
                'name' => 'Akuntansi dan Keuangan Lembaga',
                'description' => 'Program keahlian yang mempelajari pencatatan dan pelaporan keuangan',
                'career_prospects' => ['Staff Accounting', 'Tax Consultant', 'Financial Analyst', 'Auditor'],
                'icon' => 'calculator'
            ]
        ];

        $facilities = [
            'Lab Komputer dengan 40 unit PC terbaru',
            'Workshop TSM dengan peralatan lengkap',
            'Lab Akuntansi dengan software terkini',
            'Ruang Praktik Perkantoran modern',
            'Perpustakaan digital dengan 5000+ e-book',
            'Free WiFi di seluruh area sekolah'
        ];

        $achievements = [
            [
                'year' => '2024',
                'title' => 'Juara 1 LKS Nasional Bidang IT Software Solution',
                'level' => 'Nasional'
            ],
            [
                'year' => '2024',
                'title' => 'Juara 2 Lomba Inovasi Siswa SMK',
                'level' => 'Provinsi'
            ],
            [
                'year' => '2023',
                'title' => 'Sekolah Adiwiyata Tingkat Nasional',
                'level' => 'Nasional'
            ],
            [
                'year' => '2023',
                'title' => 'Juara 1 Accounting Competition',
                'level' => 'Regional'
            ]
        ];

        return view('welcome', compact('schoolData', 'programs', 'facilities', 'achievements'));
    }
}