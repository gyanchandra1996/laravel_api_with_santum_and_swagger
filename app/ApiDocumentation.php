<?php

namespace App;

use OpenApi\Attributes as OA;

#[OA\Info(
    title: "Product API",
    version: "1.0.0",
    description: "API for managing products and authentication"
)]
#[OA\Server(
    url: "http://localhost:8000/api",
    description: "Development"
)]
#[OA\SecurityScheme(
    type: "http",
    name: "bearerAuth",
    scheme: "bearer",
    bearerFormat: "JWT",
    securityScheme: "bearerAuth"
)]
class ApiDocumentation
{
}
