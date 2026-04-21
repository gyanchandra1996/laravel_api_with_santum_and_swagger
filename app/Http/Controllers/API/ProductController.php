<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class ProductController extends Controller
{
    #[OA\Get(
        path: "/products",
        operationId: "getProducts",
        tags: ["Products"],
        summary: "Get all products",
        description: "Retrieve all products",
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Products retrieved successfully",
                content: new OA\JsonContent(
                    type: "array",
                    items: new OA\Items(
                        properties: [
                            new OA\Property(property: "id", type: "integer"),
                            new OA\Property(property: "name", type: "string"),
                            new OA\Property(property: "description", type: "string"),
                            new OA\Property(property: "price", type: "number"),
                            new OA\Property(property: "quantity", type: "integer")
                        ]
                    )
                )
            )
        ]
    )]
    public function index()
    {
        return Product::latest()->get();
    }

    #[OA\Post(
        path: "/products",
        operationId: "storeProduct",
        tags: ["Products"],
        summary: "Create a new product",
        description: "Add a new product",
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            description: "Product details",
            content: new OA\JsonContent(
                required: ["name", "price", "quantity"],
                properties: [
                    new OA\Property(property: "name", type: "string", example: "Laptop"),
                    new OA\Property(property: "description", type: "string", example: "High-performance laptop"),
                    new OA\Property(property: "price", type: "number", example: 999.99),
                    new OA\Property(property: "quantity", type: "integer", example: 10)
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Product created successfully")
        ]
    )]
    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'price'=>'required|numeric',
            'quantity'=>'required|integer'
        ]);

        $product = Product::create([
            'name'=>$request->name,
            'description'=>$request->description,
            'price'=>$request->price,
            'quantity'=>$request->quantity
        ]);

        return response()->json($product,201);
    }

    #[OA\Get(
        path: "/products/{id}",
        operationId: "getProduct",
        tags: ["Products"],
        summary: "Get product by ID",
        description: "Retrieve a specific product",
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                description: "Product ID",
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Product retrieved successfully")
        ]
    )]
    public function show($id)
    {
        return Product::findOrFail($id);
    }

    #[OA\Put(
        path: "/products/{id}",
        operationId: "updateProduct",
        tags: ["Products"],
        summary: "Update product",
        description: "Update product details",
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                description: "Product ID",
                schema: new OA\Schema(type: "integer")
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            description: "Updated product details",
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "name", type: "string"),
                    new OA\Property(property: "description", type: "string"),
                    new OA\Property(property: "price", type: "number"),
                    new OA\Property(property: "quantity", type: "integer")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Product updated successfully")
        ]
    )]
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $product->update($request->only([
            'name','description','price','quantity'
        ]));

        return response()->json($product);
    }

    #[OA\Delete(
        path: "/products/{id}",
        operationId: "deleteProduct",
        tags: ["Products"],
        summary: "Delete product",
        description: "Remove a product",
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                description: "Product ID",
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Product deleted successfully")
        ]
    )]
    public function destroy($id)
    {
        Product::findOrFail($id)->delete();

        return response()->json(['message'=>'Deleted']);
    }
}
