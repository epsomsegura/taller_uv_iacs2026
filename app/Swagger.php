<?php

namespace App;

use OpenApi\Attributes as OA;

#[OA\Info(
    title: "Gestión de Productos API",
    version: "1.0.0",
    description: "API REST para gestionar proveedores, categorías y productos"
)]
#[OA\Server(url: "http://localhost:8000/api/v1", description: "API MVC Original")]
#[OA\Server(url: "http://localhost:8000/api/v1/clean-architecture", description: "API Clean Architecture")]
class Swagger
{
}
