<?php

namespace Database\Seeders\Central;

use App\Models\TypeRestaurant;
use Illuminate\Database\Seeder;

class TypeRestaurantTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Array súper expandido con una gran variedad de tipos de cocina
        $typeRestaurants = [
            // Cocinas Asiáticas
            ['slug' => 'china', 'name' => 'China', 'description' => 'Platos tradicionales de la gastronomía china.', 'status' => true],
            ['slug' => 'japonesa', 'name' => 'Japonesa', 'description' => 'Sushi, ramen y delicias de la cocina japonesa.', 'status' => true],
            ['slug' => 'india', 'name' => 'India', 'description' => 'Curries, tandoori y especias aromáticas de la India.', 'status' => true],
            ['slug' => 'tailandesa', 'name' => 'Tailandesa', 'description' => 'Equilibrio de sabores dulces, ácidos, salados y picantes.', 'status' => true],
            ['slug' => 'coreana', 'name' => 'Coreana', 'description' => 'Barbacoa coreana, kimchi y platos fermentados.', 'status' => true],
            ['slug' => 'vietnamita', 'name' => 'Vietnamita', 'description' => 'Pho, Banh Mi y sabores frescos con hierbas aromáticas.', 'status' => true],

            // Cocinas Europeas
            ['slug' => 'italiana', 'name' => 'Italiana', 'description' => 'Pastas, pizzas y clásicos de la cocina italiana.', 'status' => true],
            ['slug' => 'espanola', 'name' => 'Española', 'description' => 'Tapas, paellas y la rica variedad de la cocina española.', 'status' => true],
            ['slug' => 'francesa', 'name' => 'Francesa', 'description' => 'Alta cocina, quesos, vinos y pastelería fina.', 'status' => true],
            ['slug' => 'griega', 'name' => 'Griega', 'description' => 'Moussaka, souvlaki y sabores frescos del Mediterráneo.', 'status' => true],
            ['slug' => 'mediterranea', 'name' => 'Mediterránea', 'description' => 'Aceite de oliva, vegetales frescos, pescados y granos.', 'status' => true],

            // Cocinas Americanas
            ['slug' => 'mexicana', 'name' => 'Mexicana', 'description' => 'Tacos, burritos y sabores intensos de México.', 'status' => true],
            ['slug' => 'americana', 'name' => 'Americana', 'description' => 'Hamburguesas, costillas y clásicos de la comida estadounidense.', 'status' => true],
            ['slug' => 'peruana', 'name' => 'Peruana', 'description' => 'Ceviches, lomo saltado y la fusión de sabores de Perú.', 'status' => true],
            ['slug' => 'argentina', 'name' => 'Argentina', 'description' => 'Famosa por sus carnes a la parrilla, empanadas y vinos.', 'status' => true],
            ['slug' => 'brasilena', 'name' => 'Brasileña', 'description' => 'Feijoada, churrasco y una vibrante mezcla de influencias.', 'status' => true],
            ['slug' => 'caribena', 'name' => 'Caribeña', 'description' => 'Sabores tropicales, mariscos y especias exóticas.', 'status' => true],

            // Cocinas de Oriente Medio
            ['slug' => 'oriente-medio', 'name' => 'Oriente Medio', 'description' => 'Hummus, falafel, kebabs y panes planos.', 'status' => true],
            ['slug' => 'turca', 'name' => 'Turca', 'description' => 'Doner kebab, baklava y una rica herencia otomana.', 'status' => true],

            // Tipos de Restaurante por Especialidad
            ['slug' => 'comida-rapida', 'name' => 'Comida Rápida', 'description' => 'Servicio rápido de hamburguesas, patatas fritas, etc.', 'status' => true],
            ['slug' => 'mariscos', 'name' => 'Mariscos', 'description' => 'Restaurantes especializados en pescados y mariscos frescos.', 'status' => true],
            ['slug' => 'asador', 'name' => 'Asador / Steakhouse', 'description' => 'Especializado en carnes a la parrilla y cortes de alta calidad.', 'status' => true],
            ['slug' => 'cafeteria', 'name' => 'Cafetería', 'description' => 'Café de especialidad, tés, sándwiches y postres ligeros.', 'status' => true],
            ['slug' => 'panaderia', 'name' => 'Panadería / Pastelería', 'description' => 'Panes artesanales, pasteles, tartas y bollería.', 'status' => true],
            ['slug' => 'tapas', 'name' => 'Bar de Tapas', 'description' => 'Pequeñas porciones de comida para compartir y socializar.', 'status' => true],

            // Dietas Específicas
            ['slug' => 'vegetariana', 'name' => 'Vegetariana', 'description' => 'Platos basados en vegetales, sin carne ni pescado.', 'status' => true],
            ['slug' => 'vegana', 'name' => 'Vegana', 'description' => 'Cocina libre de cualquier producto de origen animal.', 'status' => true],
            ['slug' => 'sin-gluten', 'name' => 'Sin Gluten', 'description' => 'Platos preparados para personas con intolerancia al gluten.', 'status' => true],

            ['slug' => 'venezolana', 'name' => 'Venezolana', 'description' => 'Arepas, cachapas y la rica gastronomía de Venezuela.', 'status' => true],
            ['slug' => 'comida-rapida', 'name' => 'Comida Rápida', 'description' => 'Servicio rápido de hamburguesas, pizzas, patatas fritas, etc.', 'status' => true],
            ['slug' => 'familiar', 'name' => 'Familiar', 'description' => 'Ambiente y menús diseñados para disfrutar en familia.', 'status' => true],
            ['slug' => 'tematico', 'name' => 'Temático', 'description' => 'Restaurantes con una decoración y ambiente basados en un tema específico.', 'status' => true],
            ['slug' => 'gourmet', 'name' => 'Gourmet', 'description' => 'Cocina de alta calidad, con ingredientes selectos y presentación refinada.', 'status' => true],
            ['slug' => 'de-autor', 'name' => 'De Autor', 'description' => 'Cocina creativa que refleja el estilo personal y único del chef.', 'status' => true],
            ['slug' => 'buffet', 'name' => 'Buffet', 'description' => 'Variedad de platos disponibles para que el cliente se sirva a su gusto.', 'status' => true],
            ['slug' => 'fusion', 'name' => 'Fusión', 'description' => 'Combina ingredientes y técnicas de diferentes tradiciones culinarias.', 'status' => true],
            ['slug' => 'take-away', 'name' => 'Take Away / Para Llevar', 'description' => 'Establecimientos que preparan comida principalmente para ser consumida fuera del local.', 'status' => true],
            ['slug' => 'barbacoa', 'name' => 'Barbacoa / BBQ', 'description' => 'Especializado en carnes cocinadas lentamente con humo y salsas.', 'status' => true],
        ];

        // Itera sobre los tipos de restaurante definidos
        foreach ($typeRestaurants as $item) {
            // Usa updateOrCreate para evitar duplicados y mantener el seeder ejecutable múltiples veces
            TypeRestaurant::updateOrCreate(
                ['slug' => $item['slug']], // Atributos para buscar (el slug es un buen identificador único)
                $item                      // Valores para actualizar o crear
            );
        }

        $this->command->info('¡Lista extendida de tipos de cocina creada/actualizada exitosamente!');
    }
}
