<?php

namespace Modules\Product\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Product\Models\Product;

class ProductDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $products = [
            ['name' => 'FOCOS SENCILLOS', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'FOCOS DE LÁMPARA PLANA', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'FOCOS DE CAMPANA', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'KIT DE WC', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'DUPLICADO DE LLAVES', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'APERTURA DE PUERTA', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'FABRICACIÓN DE LLAVES', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'DUPLICADO DE LLAVE DE SEGURIDAD', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'APARTURA DE PUERTA DE SEGURIDAD', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'FABRICACIÓN DE LLAVE DE SEGURIDAD', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'CAMBIO DE CILINDRO', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'DESTAPE DE COLADERA', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'DESTAPE DE LAVABO', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'DESTAPAR TARJA', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'AJUSTE DE MANIJAS', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'AJUSTE DE VENTANAS', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'CAMBIO DE MANGUERA DE BAÑO', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'CAMBIO DE CONTACTOS', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'AJUSTE DE CANCEL', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'COLOCACIÓN Y AJUSTE DE PERSIANAS', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'SERVICIO DE CERRAJERÍA NOCTURNO', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'SANITIZACIÓN DEPARTAMENTO ', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'SANITIZACIÓN OFICINAS', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'FUMIGACIÓN DEPARTAMENTOS', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'FUMIGACIÓN OFICINAS', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'CALIBRACIÓN Y MANTENIMIENTO DE ESTUFA', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'REVISION LAVADORA', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'CALIBRACIÓN Y MANTENIMIENTO CALENTADOR', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'CAMBIO DE PILAS CALENTADOR', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'CAMBIO DE PILAS CAJA FUERTE', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'CAMBIO DE CESPOL DE TARJA', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'CAMBIO DE REGADERA CEBOLLA', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'CAMBIO DE REGADERA CUADRADA', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'RESANE DE PAREDES', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'COBRA Y ACTIVACIÓN TAG DE CONDOMINIO', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'LIMPIEZA DE FILTRO Y CONFIGURACIÓN DE CAFETERA JURA', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'FILTRO NUEVO CAFETERA JURA', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'REVISIÓN ELÉCTRICA', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'APERTURA Y FABRICACIÓN DE LLAVE ARCHIV ERO ', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'CAMBIO DE CADENA DE PERSIANAS', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'CAMBIO DE SOCLO', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'CAMBIO DE PISO', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'BISAGRAS', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'ARREGLO DE BUROS', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'REPARACIÓN DE MUEBLES', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'REPARACIÓN DE CERRADURA RECÁMARA PRINCIPAL', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'REPARACIÓN RED INALÁMBRICA', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],

            ['name' => 'AGUINALDOS', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'Impresoras', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'Renta Sillón Oficina', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'Telmex Carso', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'Mantenimiento', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'Limpieza Oficina Carso 4 empleadas', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'Suministros para oficina', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'Garrafones de Agua Cuponeras', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'Gas', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'Agua', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'CEF', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'Limpieza Departamentos', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'Closet Singapur(19D)', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'Lavasecadora CT(1103D', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'Pathfinder', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'Volvo', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],
            ['name' => 'Suzuki', 'catalogue_id' => 4, 'categorys_id' => null, 'key' => null],

            ['name' => 'Departamento', 'catalogue_id' => 4, 'categorys_id' => 8, 'key' => 'DEPARTMENT'],
            ['name' => 'Muebles', 'catalogue_id' => 4, 'categorys_id' => 8, 'key' => 'FURNITURE'],
            ['name' => 'Internet', 'catalogue_id' => 4, 'categorys_id' => 8, 'key' => 'INTERNET'],
            ['name' => 'Sobra', 'catalogue_id' => 4, 'categorys_id' => 8, 'key' => 'SURPLUS']
        ];

        foreach ($products as $product) {
            Product::create([
                'name' => $product['name'],
                'catalogue_id' => $product['catalogue_id'],
                'categorys_id' => $product['categorys_id'],
                'key' => $product['key']
            ]);
        }
    }
}
