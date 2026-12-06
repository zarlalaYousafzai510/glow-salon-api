<?php
namespace App\OpenApi;

use OpenApi\Attributes as OA;

class Bookings
{
    #[OA\Get(
        path: "/api/bookings",
        summary: "Get all bookings",
        responses: [
            new OA\Response(response: 200, description: "Bookings retrieved successfully")
        ]
    )]
    public function index() {}

    #[OA\Post(
        path: "/api/bookings",
        summary: "Create a new booking",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: [
                    "service_id",
                    "staff_id",
                    "customer_name",
                    "customer_email",
                    "booking_date",
                    "start_time"
                ],
                properties: [
                    new OA\Property(property: "service_id", type: "integer", example: 1),
                    new OA\Property(property: "staff_id", type: "integer", example: 1),
                    new OA\Property(property: "customer_name", type: "string", example: "Ali Khan"),
                    new OA\Property(property: "customer_email", type: "string", example: "ali@example.com"),
                    new OA\Property(property: "customer_phone", type: "string", example: "03001234567", nullable: true),
                    new OA\Property(property: "booking_date", type: "string", format: "date", example: "2026-12-07"),
                    new OA\Property(property: "start_time", type: "string", example: "10:00")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Booking created successfully"),
            new OA\Response(response: 422, description: "Validation error")
        ]
    )]
    public function store() {}

    #[OA\Get(
        path: "/api/bookings/{booking}",
        summary: "Get a booking by ID",
        parameters: [
            new OA\Parameter(
                name: "booking",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Booking found"),
            new OA\Response(response: 404, description: "Booking not found")
        ]
    )]
    public function show() {}

    #[OA\Put(
        path: "/api/bookings/{booking}",
        summary: "Update a booking",
        parameters: [
            new OA\Parameter(
                name: "booking",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: [
                    "service_id",
                    "staff_id",
                    "customer_name",
                    "customer_email",
                    "booking_date",
                    "start_time"
                ],
                properties: [
                    new OA\Property(property: "service_id", type: "integer", example: 1),
                    new OA\Property(property: "staff_id", type: "integer", example: 1),
                    new OA\Property(property: "customer_name", type: "string", example: "Ali Khan"),
                    new OA\Property(property: "customer_email", type: "string", example: "ali@example.com"),
                    new OA\Property(property: "customer_phone", type: "string", example: "03001234567", nullable: true),
                    new OA\Property(property: "booking_date", type: "string", format: "date", example: "2026-12-07"),
                    new OA\Property(property: "start_time", type: "string", example: "10:00"),
                    new OA\Property(property: "status", type: "string", enum: ["pending", "confirmed", "cancelled", "completed"], example: "confirmed")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Booking updated successfully"),
            new OA\Response(response: 404, description: "Booking not found"),
            new OA\Response(response: 422, description: "Validation error")
        ]
    )]
    public function update() {}

    #[OA\Delete(
        path: "/api/bookings/{booking}",
        summary: "Delete a booking",
        parameters: [
            new OA\Parameter(
                name: "booking",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Booking deleted successfully"),
            new OA\Response(response: 404, description: "Booking not found")
        ]
    )]
    public function destroy() {}
}
