<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\ProductService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ProductController extends AbstractController
{
    private ProductService $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    #[Route('/products', name: 'products', methods: ['GET'])]
    public function getProducts(Request $request): JsonResponse
    {
        try {
            $category = $request->query->get('category');
            $priceLessThan = $request->query->get('priceLessThan');

            if ($priceLessThan !== null) {
                $priceLessThan = $this->validatePriceLessThan($priceLessThan);
            }

            $products = $this->productService->getProducts($category, $priceLessThan);

            $responseData = array_map(fn($product) => $product->toArray(), $products);

            return new JsonResponse($responseData);
        } catch (\InvalidArgumentException $e) {
            return new JsonResponse(['error' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        } catch (\Exception $e) {
            return new JsonResponse(['error' => 'Internal server error'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    private function validatePriceLessThan(mixed $priceLessThan): int
    {
        if (!is_numeric($priceLessThan)) {
            throw new \InvalidArgumentException('priceLessThan must be a numeric value');
        }

        $price = (int) $priceLessThan;
        if ($price < 0) {
            throw new \InvalidArgumentException('priceLessThan must be a positive value');
        }

        return $price;
    }
}
