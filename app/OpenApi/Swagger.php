<?php
namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Info(
    title: "Glow Salon Booking API",
    version: "1.0.0",
    description: "API documentation for the Glow Beauty Salon Booking System."
)]
#[OA\Server(
    url: "http://127.0.0.1:8000",
    description: "Local Laravel Server"
)]
class Swagger
{
}
