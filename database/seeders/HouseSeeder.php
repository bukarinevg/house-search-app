<?php

namespace Database\Seeders;

use App\Models\House;
use Illuminate\Database\Seeder;

class HouseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $path = database_path('seeders/data/houses.csv');

        if (!is_file($path)) {
            throw new \RuntimeException("CSV file not found: {$path}");
        }

        $handle = fopen($path, 'r');
        if ($handle === false) {
            throw new \RuntimeException("Cannot open CSV file: {$path}");
        }


        fgetcsv($handle);
        $batch = [];
        $batchSize = 500;

        while (($row = fgetcsv($handle)) !== false) {
            $batch[] = [
                'name' => (string) $row[0],
                'price' => (int) $row[1],
                'bedrooms' => (int) $row[2],
                'bathrooms' => (int) $row[3],
                'storeys' => (int) $row[4],
                'garages' => (int) $row[5],
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if (count($batch) >= $batchSize) {
                House::insert($batch);
                $batch = [];
            }
        }

        if ($batch !== []) {
            House::insert($batch);
        }

        fclose($handle);
    }
}
