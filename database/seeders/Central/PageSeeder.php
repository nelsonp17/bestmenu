<?php

namespace Database\Seeders\Central;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $preguntas_respuestas = [
            [
                "question" => "Pregunta 1",
                "answer" => "Respuesta 1"
            ],
            [
                "question" => "Pregunta 2",
                "answer" => "Respuesta 2"
            ]
        ];
        $items = [
            [
                'title' => 'Términos y condiciones',
                'slug' => 'terminos-y-condiciones',
                'description' => '<p>Términos y condiciones</p>',
                'status' => 'Active'
            ],
            [
                'title' => 'Políticas de Privacidad',
                'slug' => 'politicas-de-privacidad',
                'description' => '<p>Políticas de privacidad</p>',
                'status' => 'Active'
            ],
            [
                'title' => 'faq',
                'slug' => 'faq',
                'description' => json_encode($preguntas_respuestas),
                'status' => 'Active'
            ],
            [
                'title' => 'faq_diner',
                'slug' => 'faq_diner',
                'description' => json_encode($preguntas_respuestas),
                'status' => 'Active'
            ],
        ];

        foreach ($items as $item) {
            Page::updateOrCreate(
                ['title' => $item['title']], // Atributos para buscar (el identificador único)
                $item // Valores para actualizar o crear
            );
        }

        $this->command->info('Las Paginas han sido agregados/actualizados exitosamente.');
    }
}
