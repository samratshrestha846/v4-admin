<?php

namespace App\Concerns\Database\Model;

trait Updateable
{
    public function update(array $attributes = [], array $options = [])
    {
        parent::originalUpdate($attributes, $options);
    }
}
