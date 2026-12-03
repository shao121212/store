<?php

class InventoryConsumptionConfigurationException extends RuntimeException
{
}

class InventoryStockException extends RuntimeException
{
}

function normalizeInventoryText(string $value): string
{
    $value = strtr($value, [
        'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n',
        'Á' => 'a', 'É' => 'e', 'Í' => 'i', 'Ó' => 'o', 'Ú' => 'u', 'Ü' => 'u', 'Ñ' => 'n',
    ]);
    $value = strtolower(trim($value));
    return trim((string) preg_replace('/[^a-z0-9]+/', ' ', $value));
}

function getRecipeConsumptionData(): array
{
    static $recipes = null;
    if ($recipes !== null) {
        return $recipes;
    }

    $contents = file_get_contents(__DIR__ . '/recetas_consumo.json');
    if ($contents === false) {
        throw new InventoryConsumptionConfigurationException('No se pudo leer el recetario de consumo.');
    }

    try {
        $decoded = json_decode($contents, true, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException $exception) {
        throw new InventoryConsumptionConfigurationException('El recetario de consumo no tiene un formato válido.', 0, $exception);
    }
    if (!is_array($decoded)) {
        throw new InventoryConsumptionConfigurationException('El recetario de consumo no tiene un formato válido.');
    }

    return $recipes = $decoded;
}

function getRecipeForMenuProduct(array $product): ?array
{
    $row = $product['source_row'] ?? null;
    if (!is_array($row) || !isset($product['category']) || !is_string($product['category'])) {
        throw new InventoryConsumptionConfigurationException('No se pudo identificar la variante del producto vendido.');
    }

    $fieldSets = [
        'Bebidas' => ['Bebida', 'Sabor'],
        'Cupcakes' => ['Sabor pan', 'Diseño', 'Relleno'],
        'Donas' => ['Sabor Pan', 'Diseño', 'Relleno'],
        'Galletas' => ['Sabor', 'Diseño', 'Relleno'],
        'Panes' => ['Sabor pan', 'Diseño', 'Relleno'],
        'Pasteles' => ['Sabor pan', 'Diseño', 'Relleno'],
        'Pays' => ['Sabor pan', 'Diseño', 'Relleno'],
    ];
    $fields = $fieldSets[$product['category']] ?? null;
    if ($fields === null) {
        return null;
    }

    $parts = [];
    foreach ($fields as $field) {
        $parts[] = normalizeInventoryText(trim((string) ($row[$field] ?? '')));
    }
    $signature = implode('|', $parts);

    $recipeByProduct = [
        'Bebidas' => [
            'frappe|chocolate' => 'Frappé de Chocolate',
            'frappe|fresa' => 'Frappé de Fresa',
            'malteada|vainilla' => 'Malteada de Vainilla',
            'malteada|chocolate' => 'Malteada de Chocolate',
            'cafe frio|caramelo' => 'Café Frío de Caramelo',
            'chocolate caliente|chocolate' => 'Chocolate Caliente',
            'limonada|limon' => 'Limonada',
            'te helado|durazno' => 'Té Helado de Durazno',
            'smoothie|mango' => 'Smoothie de Mango',
            'cafe|vainilla' => 'Café de Vainilla',
        ],
        'Cupcakes' => [
            'vainilla|flores|fresa' => 'Cupcake de Vainilla con Relleno de Fresa',
            'chocolate|chocolate|chocolate' => 'Cupcake de Chocolate con Relleno de Chocolate',
            'limon|flores|limon' => 'Cupcake de Limón con Relleno de Limón',
            'fresa|rosa|fresa' => 'Cupcake de Fresa con Relleno de Fresa',
            'vainilla|unicornio|cajeta' => 'Cupcake de Vainilla (Unicornio) con Relleno de Cajeta',
            'chocolate|cumpleanos|queso crema' => 'Cupcake de Chocolate (Cumpleaños) con Relleno de Queso Crema',
            'zanahoria|rustico|cocolate' => 'Cupcake de Zanahoria Rústico',
            'coco|tropical|coco' => 'Cupcake de Coco Tropical',
            'oreo|decorado|oreo' => 'Cupcake de Oreo Decorado',
        ],
        'Donas' => [
            'chocolate|glaseado|chocolate' => 'Dona de Chocolate Glaseada con Relleno de Chocolate',
            'vainilla|decorado|vainilla' => 'Dona de Vainilla Decorada con Relleno de Vainilla',
            'fresa|rosa|fresa' => 'Dona de Fresa Rosa con Relleno de Fresa',
            'chocolate|rellena|crema de chocolate' => 'Dona de Chocolate Rellena de Crema de Chocolate',
            'canela|azucarada|cajeta' => 'Dona de Canela Azucarada con Relleno de Cajeta',
            'oreo|decorada|crema' => 'Dona de Oreo Decorada con Relleno de Crema',
            'limon|glaseda|limon' => 'Dona de Limón Glaseada con Relleno de Limón',
            'cajeta|rellena|cajeta' => 'Dona de Cajeta Rellena de Cajeta',
            'coco|decorada|coco' => 'Dona de Coco Decorada con Relleno de Coco',
            'red velvet|decorada|queso crema' => 'Dona Red Velvet Decorada con Relleno de Queso Crema',
        ],
        'Galletas' => [
            'chocolate|decorado|chocolate' => 'Galleta de Chocolate Decorada',
            'vainilla|corazon|mermelada' => 'Galleta de Vainilla con Flor',
            'mantequilla|flor|sin relleno' => 'Galleta de Mantequilla',
            'chispas|clasico|chocolate' => 'Galleta Clásica con Chispas',
            'ret velvet|corazon|queso crema' => 'Galleta Red Velvet',
            'limon|estrella|limon' => 'Galleta de Limón',
            'avena|rustica|sin relleno' => 'Galleta de Avena',
            'coco|decorado|coco' => 'Galleta de Coco Decorada',
            'canela|carros|canela' => 'Galleta de Canela',
            'fresa|decorado|fresa' => 'Galleta de Fresa Decorada',
        ],
        'Panes' => [
            'vainilla|clasico|crema' => 'Pan de Vainilla con Relleno de Crema',
            'chocolate|trenzado|chocolate' => 'Pan de Chocolate Trenzado con Relleno de Chocolate',
            'canela|espiral|chocolate' => 'Pan de Canela Espiral con Relleno de Canela',
            'nuez|rustico|nuez' => 'Pan de Nuez Rústico con Relleno de Nuez',
            'leche|clasico|crema' => 'Pan de Leche con Relleno de Crema',
            'coco|clasico|coco' => 'Pan de Coco con Relleno de Coco',
            'chocolate|clasico|nutella' => 'Pan de Chocolate con Relleno de Nutella',
            'fresa|glaseado|fresa' => 'Pan de Fresa Glaseado con Relleno de Fresa',
            'elote|casero|sin relleno' => 'Pan de Elote Casero',
            'platano|rustico|cajeta' => 'Pan de Plátano Rústico',
        ],
        'Pasteles' => [
            'vainilla|flores rosas|fresa' => 'Pastel de Vainilla con Relleno de Fresa',
            'tres leches|elegante|durazno' => 'Pastel Tres Leches con Relleno de Durazno',
            'red velvet|corazones|frutos rojos' => 'Pastel Red Velvet con Relleno de Frutos Rojos',
            'chocolate|unicornio|durazno' => 'Pastel de Vainilla (Unicornio) con Relleno de Durazno',
            'zanaoria|dinosaurio|fresas' => 'Pastel de Zanahoria con Relleno de Fresa',
            'vainilla|cumplenos|queso crema' => 'Pastel de Chocolate (Cumpleaños) con Relleno de Chocolate',
            'limon|rustico|chocolate' => 'Pastel de Limón con Relleno de Cajeta',
            'chocolate|rustico|cajeta' => 'Pastel Moka con Relleno de Cajeta',
            'chocolate|drip|chocolate' => 'Pastel Choco-Vainilla Drip con Relleno de Chocofresa',
            'vainilla|princesa|queso crema' => 'Pastel de Vainilla (Princesa) con Relleno de Queso Crema',
        ],
        'Pays' => [
            'limon|clasico|limon' => 'Pay de Limón con Relleno de Limón',
            'manzana|rustico|manzana' => 'Pay de Manzana con Relleno de Manzana',
            'queso|elegante|queso crema' => 'Pay de Queso con Relleno de Queso Crema',
            'chocolate|frutal|chocolate' => 'Pay de Chocolate con Relleno de Chocolate',
            'fresa|decorado|fresa' => 'Pay de Fresa con Relleno de Fresa',
            'mango|tropical|mango' => 'Pay de Mango con Relleno de Mango',
            'oreo|chocolate|oreo' => 'Pay de Oreo con Relleno de Oreo',
            'cajeta|rustico|cajeta' => 'Pay de Cajeta con Relleno de Cajeta',
            'coco|tropical|coco' => 'Pay de Coco con Relleno de Coco',
            'durazno|frutal|durazno' => 'Pay de Durazno con Relleno de Durazno',
        ],
    ];

    $recipeTitle = $recipeByProduct[$product['category']][$signature] ?? null;
    if ($recipeTitle === null) {
        return null;
    }

    $recipes = getRecipeConsumptionData();
    if (!isset($recipes[$recipeTitle]) || !is_array($recipes[$recipeTitle])) {
        throw new InventoryConsumptionConfigurationException('Falta la receta de consumo: ' . $recipeTitle);
    }

    return $recipes[$recipeTitle];
}

function getInventoryIngredientIdentity(string $ingredient, string $unit): array
{
    $normalized = normalizeInventoryText($ingredient);
    $aliases = [
        'harina' => 'Harina para hornear',
        'harina red velvet' => 'Harina para hornear',
        'huevo' => 'Huevo',
        'huevos' => 'Huevo',
        'azucar' => 'Azúcar',
        'en azucar' => 'Azúcar',
        'azucar glass' => 'Azúcar glass',
        'azucar morena' => 'Azúcar morena',
        'vainilla' => 'Vainilla',
        'esencia de vainilla' => 'Vainilla',
        'cafe' => $unit === 'ml' ? 'Café líquido' : 'Café',
        'fruta durazno' => 'Fruta',
        'fruta limon' => 'Fruta',
        'fruta mango' => 'Fruta',
        'fresa' => 'Fruta',
        'fresas naturales' => 'Fruta',
        'frutos rojos' => 'Fruta',
        'limon' => 'Fruta',
        'manzana' => 'Fruta',
        'platano' => 'Fruta',
        'jugo de fruta limon' => 'Jugo de fruta',
        'chocolate tablilla' => 'Chocolate',
        'leche condensada caramelizada para cajeta' => 'Leche condensada',
        'coco rallado extra para decorar' => 'Coco rallado',
        'galleta oreo' => 'Galleta Oreo',
        'crema de avellana' => 'Crema de avellana',
        'liquido de fresa' => 'Líquido de fresa',
        'chocolate liquido' => 'Chocolate líquido',
        'cobertura de chocolate' => 'Cobertura chocolate',
        'esencia de fresa' => 'Esencia de fresa',
        'aceite de coco' => 'Aceite de coco',
        'durazno en almibar' => 'Durazno en almíbar',
        'crema de leche' => 'Crema de leche',
        'crema batida' => 'Crema batida',
        'polvo para hornear' => 'Polvo para hornear',
        'bicarbonato de sodio' => 'Bicarbonato de sodio',
        'cacao en polvo' => 'Cacao en polvo',
        'cajeta' => 'Cajeta',
        'canela en polvo' => 'Canela en polvo',
        'chispas de chocolate' => 'Chispas de chocolate',
        'chocolate' => 'Chocolate',
        'chocolate blanco' => 'Chocolate blanco',
        'coco rallado' => 'Coco rallado',
        'confeti comestible' => 'Confeti comestible',
        'elote' => 'Elote',
        'fondant comestible' => 'Fondant comestible',
        'media crema' => 'Media crema',
        'merengue' => 'Merengue',
        'mermelada de fresa' => 'Mermelada de fresa',
        'nueces' => 'Nueces',
        'perlas decorativas' => 'Perlas decorativas',
        'sal' => 'Sal',
        'sprinkles' => 'Sprinkles',
        'zanahoria' => 'Zanahoria',
        'zanahoria rallada' => 'Zanahoria rallada',
        'avena' => 'Avena',
        'aceite' => 'Aceite',
        'aceite en spray' => 'Aceite en spray',
        'agua' => 'Agua',
        'caramelo' => 'Caramelo',
        'leche' => 'Leche',
        'leche condensada' => 'Leche condensada',
        'leche evaporada' => 'Leche evaporada',
        'te' => 'Té',
        'mantequilla' => 'Mantequilla',
        'queso crema' => 'Queso crema',
    ];

    if (!isset($aliases[$normalized])) {
        throw new InventoryConsumptionConfigurationException('No se configuró el insumo de la receta: ' . $ingredient);
    }

    return [$aliases[$normalized], $unit];
}

function parseInventoryCapacity(string $capacity): ?array
{
    if (preg_match('/^\s*([0-9][0-9\s.,]*)\s*(g|ml|pz)\s*$/i', $capacity, $matches) !== 1) {
        return null;
    }

    $number = str_replace([' ', ','], '', $matches[1]);
    if (!is_numeric($number)) {
        throw new InventoryConsumptionConfigurationException('La capacidad del insumo no es numérica: ' . $capacity);
    }

    $milliUnits = (int) round((float) $number * 1000);
    if ($milliUnits <= 0) {
        throw new InventoryConsumptionConfigurationException('La capacidad del insumo debe ser mayor que cero: ' . $capacity);
    }

    return [$milliUnits, strtolower($matches[2])];
}

function parseInventoryStock(string $stock, string $ingredientName): int
{
    if (preg_match('/^\s*\d+\s*$/', $stock) !== 1) {
        throw new InventoryConsumptionConfigurationException('La existencia del insumo "' . $ingredientName . '" no es un número entero.');
    }

    return (int) trim($stock);
}

function ensureInventoryIngredient(
    PDO $database,
    array &$inventoryRows,
    string $ingredientName,
    string $unit
): array {
    $matchingRows = [];
    foreach ($inventoryRows as $row) {
        if (normalizeInventoryText((string) $row['Insumo']) !== normalizeInventoryText($ingredientName)) {
            continue;
        }
        $capacity = parseInventoryCapacity((string) $row['Capacidad']);
        if ($capacity !== null && $capacity[1] === $unit) {
            $matchingRows[] = $row;
        }
    }
    if ($matchingRows !== []) {
        return $matchingRows;
    }

    $findCode = $database->prepare('SELECT 1 FROM insumos WHERE Codigo = :code LIMIT 1');
    while (true) {
        $code = 'AUTO-' . strtoupper(bin2hex(random_bytes(6)));
        $findCode->execute(['code' => $code]);
        if ($findCode->fetchColumn() === false) {
            break;
        }
    }

    $insert = $database->prepare(
        'INSERT INTO insumos (Codigo, Insumo, Capacidad, Existencia, Minimo, Caducidad)
         VALUES (:code, :name, :capacity, :stock, :minimum, :expiration)'
    );
    $insert->execute([
        'code' => $code,
        'name' => $ingredientName,
        'capacity' => ($unit === 'pz' ? '1' : '5000') . ' ' . $unit,
        'stock' => '20',
        'minimum' => '4',
        'expiration' => '',
    ]);

    $row = [
        'inventario_id' => (int) $database->lastInsertId(),
        'Codigo' => $code,
        'Insumo' => $ingredientName,
        'Capacidad' => ($unit === 'pz' ? '1' : '5000') . ' ' . $unit,
        'Existencia' => '20',
    ];
    $inventoryRows[] = $row;
    return [$row];
}

function applyRecipeConsumption(PDO $database, array $saleItems): void
{
    $consumptionTotals = [];
    foreach ($saleItems as $item) {
        $recipe = getRecipeForMenuProduct($item['product']);
        if ($recipe === null) {
            continue;
        }

        foreach ($recipe as $component) {
            if (
                !isset($component['amount'], $component['unit'], $component['name'])
                || !is_numeric($component['amount'])
                || !in_array($component['unit'], ['g', 'ml', 'pz'], true)
                || !is_string($component['name'])
            ) {
                throw new InventoryConsumptionConfigurationException('La receta contiene una cantidad o unidad no válida.');
            }

            [$ingredientName, $unit] = getInventoryIngredientIdentity($component['name'], $component['unit']);
            $identity = normalizeInventoryText($ingredientName) . '|' . $unit;
            $milliUnits = (int) round((float) $component['amount'] * $item['quantity'] * 1000);
            if ($milliUnits < 0) {
                throw new InventoryConsumptionConfigurationException('La receta contiene una cantidad negativa.');
            }
            $consumptionTotals[$identity]['name'] = $ingredientName;
            $consumptionTotals[$identity]['unit'] = $unit;
            $consumptionTotals[$identity]['milli_units'] = ($consumptionTotals[$identity]['milli_units'] ?? 0) + $milliUnits;
        }
    }

    if ($consumptionTotals === []) {
        return;
    }

    $inventoryRows = $database->query('SELECT * FROM insumos ORDER BY inventario_id FOR UPDATE')->fetchAll();
    $findRemainder = $database->prepare(
        'SELECT remanente FROM insumo_consumos WHERE insumo_id = :ingredient_id FOR UPDATE'
    );
    $saveRemainder = $database->prepare(
        'INSERT INTO insumo_consumos (insumo_id, remanente)
         VALUES (:ingredient_id, :remainder)
         ON DUPLICATE KEY UPDATE remanente = VALUES(remanente)'
    );
    $updateStock = $database->prepare(
        'UPDATE insumos SET Existencia = :stock WHERE inventario_id = :ingredient_id'
    );

    foreach ($consumptionTotals as $consumption) {
        $remainingMilliUnits = $consumption['milli_units'];
        $rows = ensureInventoryIngredient(
            $database,
            $inventoryRows,
            $consumption['name'],
            $consumption['unit']
        );

        foreach ($rows as $row) {
            if ($remainingMilliUnits === 0) {
                break;
            }

            $capacity = parseInventoryCapacity((string) $row['Capacidad']);
            if ($capacity === null || $capacity[1] !== $consumption['unit']) {
                continue;
            }
            $capacityMilliUnits = $capacity[0];
            $stock = parseInventoryStock((string) $row['Existencia'], $consumption['name']);

            $findRemainder->execute(['ingredient_id' => (int) $row['inventario_id']]);
            $remainderValue = $findRemainder->fetchColumn();
            $remainderMilliUnits = $remainderValue === false
                ? 0
                : (int) round((float) $remainderValue * 1000);
            if ($remainderMilliUnits < 0 || $remainderMilliUnits >= $capacityMilliUnits) {
                throw new InventoryConsumptionConfigurationException('El remanente guardado para "' . $consumption['name'] . '" no es válido.');
            }

            $availableMilliUnits = $stock * $capacityMilliUnits - $remainderMilliUnits;
            if ($availableMilliUnits < 0) {
                throw new InventoryConsumptionConfigurationException('La existencia del insumo "' . $consumption['name'] . '" no coincide con su remanente.');
            }

            $portionMilliUnits = min($remainingMilliUnits, $availableMilliUnits);
            $usedMilliUnits = $remainderMilliUnits + $portionMilliUnits;
            $unitsToRemove = intdiv($usedMilliUnits, $capacityMilliUnits);
            $newRemainderMilliUnits = $usedMilliUnits % $capacityMilliUnits;
            $newStock = $stock - $unitsToRemove;
            if ($newStock < 0) {
                throw new InventoryConsumptionConfigurationException('El cálculo de existencia produjo un valor negativo.');
            }

            if ($unitsToRemove > 0) {
                $updateStock->execute([
                    'stock' => (string) $newStock,
                    'ingredient_id' => (int) $row['inventario_id'],
                ]);
            }
            $saveRemainder->execute([
                'ingredient_id' => (int) $row['inventario_id'],
                'remainder' => number_format($newRemainderMilliUnits / 1000, 3, '.', ''),
            ]);

            $remainingMilliUnits -= $portionMilliUnits;
        }

        if ($remainingMilliUnits > 0) {
            throw new InventoryStockException('No hay existencia suficiente de "' . $consumption['name'] . '" para completar el pedido.');
        }
    }
}
