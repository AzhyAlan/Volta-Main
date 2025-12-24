<?php

namespace Database\Seeders;

use App\Models\PC;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class PCSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pcs = [
            ['name' => 'PC-01', 'status' => 'free', 'specifications' => 'RTX 4090 | Intel i9-13900K | 64GB RAM | 144Hz Monitor'],
            ['name' => 'PC-02', 'status' => 'free', 'specifications' => 'RTX 4090 | Intel i9-13900K | 64GB RAM | 144Hz Monitor'],
            ['name' => 'PC-03', 'status' => 'pending', 'specifications' => 'RTX 4090 | Intel i9-13900K | 64GB RAM | 144Hz Monitor'],
            ['name' => 'PC-04', 'status' => 'free', 'specifications' => 'RTX 4090 | Intel i9-13900K | 64GB RAM | 144Hz Monitor'],
            ['name' => 'PC-05', 'status' => 'taken', 'specifications' => 'RTX 4090 | Intel i9-13900K | 64GB RAM | 144Hz Monitor'],
            ['name' => 'PC-06', 'status' => 'free', 'specifications' => 'RTX 4090 | Intel i9-13900K | 64GB RAM | 144Hz Monitor'],
            ['name' => 'PC-07', 'status' => 'free', 'specifications' => 'RTX 4090 | Intel i9-13900K | 64GB RAM | 144Hz Monitor'],
            ['name' => 'PC-08', 'status' => 'pending', 'specifications' => 'RTX 4090 | Intel i9-13900K | 64GB RAM | 144Hz Monitor'],
            ['name' => 'PC-09', 'status' => 'free', 'specifications' => 'RTX 4090 | Intel i9-13900K | 64GB RAM | 144Hz Monitor'],
            ['name' => 'PC-10', 'status' => 'free', 'specifications' => 'RTX 4090 | Intel i9-13900K | 64GB RAM | 144Hz Monitor'],
        ];

        foreach ($pcs as $pc) {
            PC::create($pc);
        }
        
        // Set initial timestamp
        Cache::put('pcs_last_update', time(), 86400);
    }
}
