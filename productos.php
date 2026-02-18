<?php
$productos = [
    [
        "id" => 1,
        "categoria" => "Cafés",
        "nombre" => "Capuccino",
        "descripcion" => "Café espresso con leche vaporizada y espuma.",
        "precio" => 2.50,
        "imagen" => "https://images.unsplash.com/photo-1509042239860-f550ce710b93",
        "personalizacion" => [
            "Leche" => ["Entera", "Deslactosada", "Almendra"],
            "Azúcar" => ["Sin azúcar", "Normal", "Extra"],
            "Tamaño" => ["Pequeño", "Mediano", "Grande"],
            "Extras" => ["Crema", "Jarabe de Vainilla", "Caramelo"]
        ]
    ],
    [
        "id" => 2,
        "categoria" => "Postres",
        "nombre" => "Cheesecake",
        "descripcion" => "Delicioso pastel de queso con topping de fresa.",
        "precio" => 3.00,
        "imagen" => "https://images.unsplash.com/photo-1551024506-0bccd828d307",
        "personalizacion" => [
            "Base" => ["Tradicional de galleta", "Galleta de chocolate", "Base de brownie", "Base sin gluten", "Base de avena"],
            "Tipo de Cheesecake / Sabor" => ["Chocolate", "Fresa", "Maracuyá", "Limón", "Oreo", "Nutella"],
            "Tamaño" => ["Pequeño", "Mediano", "Grande", "Familiar / entero"],
            "Extras" => ["Crema batida", "Helado", "Chispas de chocolate", "Nueces / almendras"]

        ]
    ],
    [
        "id" => 3,
        "categoria" => "Salado",
        "nombre" => "Lasaña",
        "descripcion" => "Rica lasaña de pollo con extra queso",
        "precio" => 5.50,
        "imagen" => "https://newmansown.com/wp-content/uploads/2022/03/Homemade-lasagna-1200x675.png",
        "personalizacion" => [
            "Tipo de carne" => ["Res", "Pollo", "Mixta (res y cerdo)", "Vegetariana", "Vegana", "Sin carne"],
            "Tipo de pasta" => ["Tradicional", "Integral", "Sin gluten", "Espinaca"],
            "Queso" => ["Mozzarella", "Mozzarella extra", "Parmesano", "Cuatro quesos", "Sin queso", "Queso vegano"],
            "Tamaño" => ["Individual", "Mediana", "Familiar", "Bandeja grande"]
        ]
    ],
    [
        "id" => 4,
        "categoria" => "Salado",
        "nombre" => "Pizza",
        "descripcion" => "Deliciosa pizza de queso y pepperoni",
        "precio" => 5.50,
        "imagen" => "https://wp-cdn.typhur.com/wp-content/uploads/2025/01/homemade-pizza-in-air-fryer.jpg",
        "personalizacion" => [
            "Tipo de masa" => ["Delgada", "Tradicional", "Gruesa", "Integral", "Sin gluten", "Borde relleno de queso"],
            "Tipo de salsa" => ["Salsa de tomate clásica", "Salsa blanca", "BBQ", "Pesto", "Picante"],
            "Queso" => ["Mozzarella", "Mozzarella extra", "Cuatro quesos", "Cheddar", "Sin queso", "Queso vegano"],
            "Ingredientes" => ["Pepperoni", "Jamón", "Tocino", "Pollo", "Carne molida", "Champiñones", "Aceitunas", "Pimientos", "Cebolla", "Piña"]
        ]
    ]
];
