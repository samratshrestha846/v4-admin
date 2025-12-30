<?php

namespace App\Concerns\Database\Model;

use Illuminate\Database\Eloquent\Model;

trait Createable
{
    public function create(array $attributes = [], array $options = []): Model
    {
        return parent::originalCreate($attributes, $options);
    }

    public function save(array $options = []): bool
    {
        return $this->parent()->save($options);
    }
}
