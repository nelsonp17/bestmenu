<?php

namespace App\Console\Commands;

use League\Csv\Reader;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;


class ImportCsvData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:csv';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import data from CSV files if tables are empty (countries, states, cities).';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Define la ruta base para tus archivos CSV
        $csvPath = database_path('csv/');
        $tableCountries = 'core.countries';
        $tableStates = 'core.states';
        $tableCities = 'core.cities';


        // --- Cargar Countries ---
        $this->info('Checking countries table...');
        if (DB::table($tableCountries)->count() === 0) {
            $this->info('Countries table is empty. Importing data...');
            $this->importFromCsv($csvPath . 'countries.csv', $tableCountries);
            $this->info('Countries data imported successfully.');
        } else {
            $this->info('Countries table already has data. Skipping import.');
        }

        // --- Cargar States ---
        $this->info('Checking states table...');
        if (DB::table($tableStates)->count() === 0) {
            $this->info('States table is empty. Importing data...');
            $this->importFromCsv($csvPath . 'states.csv', $tableStates);
            $this->info('States data imported successfully.');
        } else {
            $this->info('States table already has data. Skipping import.');
        }

        // --- Cargar Cities ---
        $this->info('Checking cities table...');
        if (DB::table($tableCities)->count() === 0) {
            $this->info('Cities table is empty. Importing data...');
            // Para ciudades, considera cargar en "chunks" si el archivo es muy grande
            // ya que pueden ser cientos de miles o millones de registros.
            // Para este ejemplo, usaremos el mismo método, pero tenlo en mente.
            $this->importFromCsv($csvPath . 'cities.csv', $tableCities);
            $this->info('Cities data imported successfully.');
        } else {
            $this->info('Cities table already has data. Skipping import.');
        }

        $this->info('CSV import process finished.');
    }

    /**
     * Helper method to import data from a CSV file into a table.
     *
     * @param string $filePath The full path to the CSV file.
     * @param string $tableName The name of the database table.
     */
    protected function importFromCsv(string $filePath, string $tableName)
    {
        try {
            // Crea una nueva instancia de Reader para el archivo CSV
            $csv = Reader::createFromPath($filePath, 'r');
            $csv->setHeaderOffset(0); // Establece la primera fila como encabezado

            $records = $csv->getRecords(); // Obtiene todos los registros como un iterable
            $total = iterator_to_array($records, true);
            $totalRecords = count($total); // Obtener el número total de registros
            $chunkSize = 1000; // Define el tamaño del chunk

            $bar = $this->output->createProgressBar($totalRecords); // Barra de progreso
            $bar->start();

            $dataToInsert = [];

            foreach ($records as $record) {
                // Elimina cualquier columna que no exista en la tabla o que sea innecesaria
                // Asegúrate de que las claves del array $record coincidan con los nombres de tus columnas
                // Aquí se asume que los nombres de las columnas en el CSV son idénticos a los de la base de datos.
                // Si no, necesitarás mapear los nombres. Por ejemplo:
                // $record['country_id'] = $record['country_fk'];

                $dataToInsert[] = $record;

                if (count($dataToInsert) >= $chunkSize) {
                    DB::table($tableName)->insert($dataToInsert);
                    $dataToInsert = [];
                    $bar->advance($chunkSize);
                }
            }

            // Insertar cualquier dato restante
            if (!empty($dataToInsert)) {
                DB::table($tableName)->insert($dataToInsert);
                $bar->advance(count($dataToInsert));
            }

            $bar->finish();
            $this->newLine(); // Salto de línea después de la barra
            $this->info("Successfully imported $totalRecords records into '$tableName'.");

        } catch (\Exception $e) {
            $this->error("Error importing data into '$tableName': " . $e->getMessage());
        }
    }
}
