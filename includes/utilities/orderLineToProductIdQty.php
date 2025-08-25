<?php
function orderlinesToProductSummary($orderlines, $limit = 10) {
    $summariseProductData = [];
    $productTotalOrderTime = [];

    // Aggregate quantities by PRODUCTID
    foreach ($orderlines as $line) {
        $productId = $line['PRODUCTID'];
        $productQty = $line['PRODUCTQTY'];

        if (!isset($summariseProductData[$productId])) {    //new product
            $summariseProductData[$productId] = 0;
            $productTotalOrderTime[$productId] = 0;
        }
        $summariseProductData[$productId] += $productQty;
        $productTotalOrderTime[$productId]++;
    }

    // Convert to array and sort by quantity in descending order
    $result = [];
    foreach ($summariseProductData as $productId => $quantity) {
        $result[] = ['PRODUCTID' => $productId, 'TOTALQTY' => $quantity, 'TOTALORDEREDTIME' => $productTotalOrderTime[$productId]];
    }
    usort($result, function ($a, $b) {
        return $b['TOTALQTY'] <=> $a['TOTALQTY'];
    });

    // Limit to the top results
    return array_slice($result, 0, $limit);
}

function productIdQtyToProducts($processedOrderlines) {
    require_once(__DIR__ . '/../../includes/database/productDA.php');
    $productDA = new ProductDA();
    $products = [];

    foreach ($processedOrderlines as $orderline) {
        $productId = $orderline['PRODUCTID'];

        // Assuming getProductById function fetches product details by ID
        $product = $productDA->getProductById($productId);

        if ($product) {
            $products[] = $product;
        }
    }

    return $products;
}

function productIdQtyToCustomProducts($processedOrderlines) {
    require_once(__DIR__ . '/../../includes/database/productDA.php');
    require_once(__DIR__ . '/../../includes/database/categoryDA.php');

    $productDA = new ProductDA();
    $categoryDA = new CategoryDA();
    $products = [];

    foreach ($processedOrderlines as $orderline) {
        $productId = $orderline['PRODUCTID'];

        // Fetch product details by ID
        $product = $productDA->getProductById($productId);

        if ($product) {
            // Fetch category details
            $category = $categoryDA->getSuppliesAndPetTypeByCategoryId($product['CATEGORYID']);

            // Combine all relevant information
            $products[] = [
                'PRODUCTID' => $productId,
                'NAME' => $product['NAME'],
                'CATEGORYID' => $product['CATEGORYID'],
                'pet_type' => $category['pet_type'] ?? '',
                'supplies_type' => $category['supplies_type'] ?? '',
                'TOTALORDEREDTIME' => $orderline['TOTALORDEREDTIME'],
                'TOTALQTY' => $orderline['TOTALQTY']
            ];
        }
    }

    return $products;
}

function sortProducts(&$products, $sortBy = 'TOTALQTY', $order = 'DESC'): array {
    usort($products, function ($a, $b) use ($sortBy, $order) {
        if (!isset($a[$sortBy]) || !isset($b[$sortBy])) {
            return 0; // Skip sorting if the key doesn't exist
        }

        if ($a[$sortBy] == $b[$sortBy]) {
            return 0; // Equal values
        }

        // Handle ascending or descending order
        if ($order === 'ASC') {
            return ($a[$sortBy] < $b[$sortBy]) ? -1 : 1;
        } else {
            return ($a[$sortBy] > $b[$sortBy]) ? -1 : 1;
        }
    });

    return $products; // Explicitly return the sorted array
}




?>