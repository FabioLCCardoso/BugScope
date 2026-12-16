<?php

return [
    'required' => 'Preencha o campo :attribute.', 'string' => 'O campo :attribute precisa ser texto.',
    'email' => 'Informe um e-mail válido.', 'unique' => 'Este valor de :attribute já está em uso.',
    'confirmed' => 'A confirmação de :attribute não confere.', 'min' => ['string' => 'O campo :attribute deve ter ao menos :min caracteres.', 'numeric' => 'O campo :attribute precisa ser no mínimo :min.'],
    'max' => ['string' => 'O campo :attribute aceita até :max caracteres.', 'numeric' => 'O campo :attribute aceita até :max.'],
    'integer' => 'O campo :attribute exige um número inteiro.', 'enum' => 'Escolha uma opção válida de :attribute.',
    'in' => 'Escolha uma opção válida de :attribute.', 'exists' => 'O campo :attribute contém um registro inválido.',
    'prohibited' => 'O campo :attribute não pode ser alterado.',
    'attributes' => ['title' => 'título', 'name' => 'nome', 'email' => 'e-mail', 'password' => 'senha', 'description' => 'descrição',
        'priority' => 'prioridade', 'severity' => 'severidade', 'status' => 'status', 'project_id' => 'projeto', 'project' => 'projeto', 'q' => 'busca',
        'assignee_id' => 'responsável', 'assigned' => 'responsável', 'content' => 'comentário', 'period' => 'período'],
];
