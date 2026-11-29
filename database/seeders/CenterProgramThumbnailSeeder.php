<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CenterProgramThumbnailSeeder extends Seeder
{
    public function run(): void
    {
        // Curated Unsplash images — education / Japanese culture
        $thumbs = [
            'https://images.unsplash.com/photo-1528360983277-13d401cdc186?w=640&h=360&fit=crop', // Japanese temple
            'https://images.unsplash.com/photo-1524413840807-0c3cb6fa808d?w=640&h=360&fit=crop', // Japanese writing
            'https://images.unsplash.com/photo-1580537659466-0a9bfa916a54?w=640&h=360&fit=crop', // Classroom
            'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=640&h=360&fit=crop', // Students studying
            'https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?w=640&h=360&fit=crop', // Books & study
            'https://images.unsplash.com/photo-1513364776144-60967b0f800f?w=640&h=360&fit=crop', // Art & culture
            'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=640&h=360&fit=crop', // Writing notes
            'https://images.unsplash.com/photo-1546410531-bb4caa6b424d?w=640&h=360&fit=crop', // Education
            'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=640&h=360&fit=crop', // Group study
            'https://images.unsplash.com/photo-1509062522246-3755977927d7?w=640&h=360&fit=crop', // Learning
        ];

        $programs = DB::table('table_center_program')
            ->where(function ($q) {
                $q->whereNull('thumbnail')->orWhere('thumbnail', '');
            })
            ->orderBy('id')
            ->get();

        foreach ($programs as $i => $program) {
            DB::table('table_center_program')
                ->where('id', $program->id)
                ->update(['thumbnail' => $thumbs[$i % count($thumbs)]]);
        }

        $this->command->info("Updated thumbnails for {$programs->count()} programs.");
    }
}
