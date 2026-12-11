<?php

// mensajes de validación en español (solo las reglas usadas en el proyecto)
return [
    'required' => 'El campo :attribute es obligatorio.',
    'string' => 'El campo :attribute debe ser un texto.',
    'email' => 'El campo :attribute debe ser una dirección de email válida.',
    'unique' => 'Este :attribute ya está registrado.',
    'confirmed' => 'La confirmación de :attribute no coincide.',
    'numeric' => 'El campo :attribute debe ser un número.',
    'exists' => 'El :attribute seleccionado no es válido.',
    'min' => [
        'numeric' => 'El campo :attribute debe ser al menos :min.',
        'string' => 'El campo :attribute debe tener al menos :min caracteres.',
    ],
    'max' => [
        'numeric' => 'El campo :attribute no puede superar :max.',
        'string' => 'El campo :attribute no puede superar :max caracteres.',
    ],

    // nombres "humanos" de los campos
    'attributes' => [
        'name' => 'nombre',
        'email' => 'email',
        'password' => 'contraseña',
        'title' => 'título',
        'description' => 'descripción',
        'price' => 'precio',
        'category' => 'categoría',
    ],
];
