<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Quote;
use App\Models\QuoteItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::disableQueryLog();
        $now = now()->toDateTimeString();

        $this->command->info('Generando 10,000 productos...');

        for($i = 0; $i < 10; $i++){
            $products = Product::factory(1000)->make()->map(function($product) use ($now){
                return array_merge($product->getAttributes(), [
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            })->toArray();

            Product::insert($products);
        }
        
        // Obtenemos todos los IDs y precios de productos en memoria para asignación rápida
        $productPool = Product::pluck('unit_price', 'id')->toArray();
        $productIds = array_keys($productPool);

        $this->command->info('Generando 5,000 cotizaciones y sus partidas...');

        // 3. Generar 5,000 cotizaciones en lotes de 500
        $quoteIndex = 1;

        for($batch = 0; $batch < 10; $batch++){
            $quotesToInsert = [];
            $itemsToInsert = [];

            //preparamos 500 cotizaciones  y sus partidas
            $rawQuotes = Quote::factory(500)->make();

            foreach($rawQuotes as $quote){
                $quoteId = $quoteIndex++;
                $subtotal = 0;

                // Cada cotización tendrá entre 2 y 5 partidas aleatorias
                $numItems = rand(2, 5);
                for($j = 0; $j < $numItems; $j++){
                    $randomProductId = $productIds[array_rand($productIds)];
                    $unitPrice       = $productPool[$randomProductId];
                    $quantity        = rand(1, 15);
                    $itemTotal       = round($quantity * $unitPrice, 2);

                    $subtotal += $itemTotal;

                    $itemsToInsert[] = [
                        'quote_id'   => $quoteId,
                        'product_id' => $randomProductId,
                        'quantity'   => $quantity,
                        'unit_price' => $unitPrice,
                        'total'      => $itemTotal,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];

                }

                // Recalculamos los totales reales de la cotización según sus partidas
                $tax = round($subtotal * 0.16, 2);

                $quotesToInsert[] = [
                    'id'          => $quoteId,
                    'folio'       => str_pad((string)$quoteId, 7, '0', STR_PAD_LEFT), // Folios 0000001 al 0005000 sin duplicados
                    'client_name' => $quote->client_name,
                    'subtotal'    => round($subtotal, 2),
                    'tax'         => $tax,
                    'total'       => round($subtotal + $tax, 2),
                    'status'      => $quote->status,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ];
            }
            // Insertamos el lote de 500 cotizaciones y sus ~1,750 partidas de golpe
            Quote::insert($quotesToInsert);
             // Dividimos las partidas en bloques de 500 para no exceder el límite de placeholders de SQL
            foreach (array_chunk($itemsToInsert, 500) as $itemChunk) {
                QuoteItem::insert($itemChunk);
            }
        }

        $this->command->info('¡Proceso completado con éxito!');
    }
}
