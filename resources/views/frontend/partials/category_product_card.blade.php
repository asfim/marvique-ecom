@include('frontend.partials.product_card', ['product' => $product, 'cardStyle' => 'catalog', 'loopIndex' => $loopIndex ?? $product->id])
