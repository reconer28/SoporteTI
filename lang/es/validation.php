<?php

return [
    'required' => 'El campo :attribute es obligatorio.',
    'email' => 'El campo :attribute debe ser un correo válido.',
    'unique' => 'El :attribute ya está registrado.',
    'confirmed' => 'La confirmación de :attribute no coincide.',
    'in' => 'El valor de :attribute no es válido.',
    'string' => 'El campo :attribute debe ser texto.',
    'min' => ['string' => 'El campo :attribute debe tener al menos :min caracteres.'],
    'max' => ['string' => 'El campo :attribute no debe superar :max caracteres.'],
    'attributes' => [
        'name' => 'nombre',
        'email' => 'correo',
        'password' => 'contraseña',
        'title' => 'título',
        'description' => 'descripción',
        'category' => 'categoría',
        'priority' => 'prioridad',
        'status' => 'estado',
    ],
];
