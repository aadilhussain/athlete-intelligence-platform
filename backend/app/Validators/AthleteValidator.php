<?php

namespace App\Validators;

class AthleteValidator
{
    public function validate(array $data): array
    {
        $errors = [];

        foreach (['name', 'sport', 'position', 'team'] as $field) {
            if (!isset($data[$field]) || trim((string) $data[$field]) === '') {
                $errors[$field][] = 'This field is required.';
            }
        }

        if (!isset($data['performance_score'])) {
            $errors['performance_score'][] = 'This field is required.';
        } elseif (!is_numeric($data['performance_score'])) {
            $errors['performance_score'][] = 'This field must be a number.';
        } elseif ((int) $data['performance_score'] < 0 || (int) $data['performance_score'] > 100) {
            $errors['performance_score'][] = 'This field must be between 0 and 100.';
        }

        return $errors;
    }
}
