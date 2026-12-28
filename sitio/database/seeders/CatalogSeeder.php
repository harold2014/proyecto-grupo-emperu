<?php

namespace Database\Seeders;

use App\Models\Advisor;
use App\Models\Application;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $root = dirname(base_path());
        $js = file_get_contents($root.'/js/productos.js');
        preg_match('/window\.APLICACIONES=(\{.*?\});/s', $js, $appMatch);
        preg_match('/window\.PRODUCTOS=(\[.*\]);/s', $js, $prodMatch);
        $apps = json_decode($appMatch[1], true, 512, JSON_THROW_ON_ERROR);
        $products = json_decode($prodMatch[1], true, 512, JSON_THROW_ON_ERROR);

        $meta = [
            'equipos-medicos' => ['img/aplicaciones/app-medico.webp', 'Bases rodantes para monitores, bombas y ecógrafos, con giro suave y limpieza sencilla.', 'Ruedas para equipos médicos', 'Hola E&M, busco ruedas para equipos médicos.'],
            'camas-hospitalarias' => ['img/aplicaciones/app-camas.webp', 'Ruedas con control central: un solo pedal bloquea o libera toda la cama.', 'Ruedas para camas hospitalarias', 'Hola E&M, busco ruedas para camas hospitalarias.'],
            'carros-de-servicio' => ['img/aplicaciones/app-servicio.webp', 'Bandejas, comidas y lencería sobre bandas que no dejan huella en el piso.', 'Ruedas para carros de servicio', 'Hola E&M, busco ruedas para carros de servicio.'],
            'laboratorio' => ['img/aplicaciones/app-laboratorio.webp', 'Mesas y módulos que se mueven y quedan firmes donde los frenas.', 'Ruedas para mobiliario de laboratorio', 'Hola E&M, busco ruedas para mobiliario de laboratorio.'],
            'mobiliario-oficina' => ['img/aplicaciones/app-oficina.webp', 'Diámetros compactos para sillas, pantallas y mesas de reunión.', 'Ruedas para mobiliario y oficina', 'Hola E&M, busco ruedas para mobiliario y oficina.'],
            'taller-logistica' => ['img/aplicaciones/app-taller.webp', 'Más diámetro y capacidad de carga para carros de herramientas y transporte interno.', 'Ruedas para taller y logística', 'Hola E&M, busco ruedas para taller y logística.'],
        ];

        $applicationIds = [];
        $order = 1;
        foreach ($apps as $slug => $name) {
            $application = Application::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'title' => $meta[$slug][2],
                    'description' => $meta[$slug][1],
                    'image' => $meta[$slug][0],
                    'whatsapp_message' => $meta[$slug][3],
                    'sort_order' => $order++,
                    'published' => true,
                ]
            );
            $applicationIds[$slug] = $application->id;
        }

        $featured = ['4.S5A0.DLA0', '4.TEA0.FPA0', '2.HGA0.E010', '4.TJR0.FRA0', '2.K570.N7G0', '4.R5A0.DHA0', '2.Z6A0.NQ00', '4.S5C0.DLC0'];

        foreach ($products as $index => $item) {
            $html = file_get_contents($root.'/productos/'.$item['slug'].'.html');
            $product = Product::query()->updateOrCreate(
                ['ref' => $item['ref']],
                [
                    'serie' => $item['serie'],
                    'slug' => $item['slug'],
                    'modelo' => $item['modelo'],
                    'freno' => $item['freno'],
                    'freno_key' => $item['frenoKey'],
                    'diameter' => $item['D'],
                    'load_kg' => $item['kg'],
                    'height' => $item['H'],
                    'fixing' => $item['fij'],
                    'fixing_detail' => $item['det'],
                    'conductive' => (bool) $item['cond'],
                    'material' => $item['mat'],
                    'hardness' => $item['dur'],
                    'width' => $item['w'],
                    'housing' => $item['casa'],
                    'gtin' => $this->match($html, '/GTIN \/ EAN:<\/dt><dd>(.*?)<\/dd>/'),
                    'description' => html_entity_decode(strip_tags($this->match($html, '/<\/dl><p>(.*?)<\/p>/s') ?: ''), ENT_QUOTES, 'UTF-8'),
                    'photos' => [
                        'img/productos/'.$item['slug'].'-1.webp',
                        'img/productos/'.$item['slug'].'-2.webp',
                        'img/productos/'.$item['slug'].'-3.webp',
                    ],
                    'specs' => $this->specs($html),
                    'features' => $this->features($html),
                    'featured' => in_array($item['ref'], $featured, true),
                    'published' => true,
                    'sort_order' => $index + 1,
                ]
            );

            $product->applications()->sync(
                collect($item['app'])->map(fn ($slug) => $applicationIds[$slug])->all()
            );
        }

        $advisors = [
            ['ventas', 'Lucía Ramos', 'Ventas y cotizaciones', 'Precios, stock y pedidos', '51900000001'],
            ['tecnico', 'Diego Salas', 'Asesoría técnica', 'Qué rueda conviene para tu equipo', '51900000002'],
            ['proyectos', 'Marta Quispe', 'Proyectos e industria', 'Volumen, licitaciones y fabricantes', '51900000003'],
            ['postventa', 'Jorge Medina', 'Postventa', 'Repuestos, cambios y garantías', '51900000004'],
        ];
        foreach ($advisors as $i => $row) {
            Advisor::query()->updateOrCreate(
                ['slug' => $row[0]],
                ['name' => $row[1], 'area' => $row[2], 'help' => $row[3], 'phone' => $row[4], 'sort_order' => $i + 1, 'active' => true]
            );
        }

        $settings = [
            'empresa' => 'E&M Metal Industry',
            'correo' => 'ventas@em-ejemplo.pe',
            'direccion' => 'Por confirmar con E&M',
            'horario_semana' => 'Lunes a viernes, 8:00 a 18:00',
            'horario_sabado' => 'Sábados, 9:00 a 13:00',
            'horario' => [1 => [8, 18], 2 => [8, 18], 3 => [8, 18], 4 => [8, 18], 5 => [8, 18], 6 => [9, 13]],
            'pie' => 'Prototipo: productos, asesores, teléfonos y horarios de muestra.',
            'hero_linea_1' => 'Ruedas que ',
            'hero_linea_2' => 'mueven tu ',
            'hero_linea_3' => 'industria ',
            'hero_texto' => 'Ruedas giratorias para equipos médicos, carros de servicio y mobiliario técnico. Elige por diámetro, carga y fijación.',
            'hero_imagen' => 'img/hero-inicio.webp',
            'hero_mostrar_titulo' => true,
            'hero_mostrar_texto' => true,
            'hero_mostrar_botones' => true,
            'nosotros_titulo' => 'Hacemos que lo pesado se mueva fácil',
            'nosotros_bajada' => 'E&M Metal Industry provee ruedas giratorias y herrajes para hospitales, laboratorios, talleres y fabricantes de mobiliario.',
            'nosotros_lead' => 'Si frena mal, cansa. Si marca el piso, molesta. Si no aguanta la carga, se rompe. Por eso partimos del equipo, del piso y del peso antes de recomendar un modelo.',
            'nosotros_texto' => 'Atendemos desde un reemplazo hasta la dotación de una línea completa, con la ficha técnica de cada referencia a la vista.',
            'nosotros_nota' => 'Texto de muestra. Falta confirmar con E&M su historia, años de experiencia y certificaciones.',
        ];
        foreach ($settings as $key => $value) {
            Setting::putValue($key, $value);
        }
    }

    private function match(string $html, string $pattern): ?string
    {
        return preg_match($pattern, $html, $m) ? trim($m[1]) : null;
    }

    private function specs(string $html): array
    {
        if (! preg_match('/<table class="spec">(.*?)<\/table>/s', $html, $table)) {
            return [];
        }

        $groups = [];
        $current = 'Datos';
        preg_match_all('/<tr>(.*?)<\/tr>/s', $table[1], $rows);
        foreach ($rows[1] as $row) {
            if (preg_match('/<th[^>]*>(.*?)<\/th>/s', $row, $th)) {
                $current = html_entity_decode(strip_tags($th[1]), ENT_QUOTES, 'UTF-8');
                $groups[$current] = [];
                continue;
            }
            if (preg_match_all('/<td>(.*?)<\/td>/s', $row, $cells) && count($cells[1]) >= 2) {
                $groups[$current][] = [
                    'label' => html_entity_decode(strip_tags($cells[1][0]), ENT_QUOTES, 'UTF-8'),
                    'value' => html_entity_decode(strip_tags($cells[1][1]), ENT_QUOTES, 'UTF-8'),
                ];
            }
        }

        return collect($groups)->map(fn ($rows, $title) => ['title' => $title, 'rows' => $rows])->values()->all();
    }

    private function features(string $html): array
    {
        if (! preg_match('/<ul class="feat">(.*?)<\/ul>/s', $html, $list)) {
            return [];
        }
        preg_match_all('/<span>(.*?)<\/span>/s', $list[1], $items);

        return array_map(fn ($item) => html_entity_decode(strip_tags($item), ENT_QUOTES, 'UTF-8'), $items[1]);
    }
}
