<?php

namespace App\Concerns\Database\Model;

use App\Exceptions\CustomException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Response;

class OperationCustomizable extends Model
{
    public function defaultSave(array $options = [])
    {
        return parent::save($options);
    }

    public function save(array $options = [])
    {
        $this->exception('Save');
    }

    private function exception(string $operation)
    {
        throw new CustomException(
            sprintf("Operation '%s' is not allowed in this model.", $operation),
            Response::HTTP_FORBIDDEN
        );
    }

    public function defaultDelete(array $options = [])
    {
        parent::delete();
    }

    public function delete(array $options = [])
    {
        $this->exception('Delete');
    }

    public function defaultUpdate(array $attributes = [], array $options = [])
    {
        return parent::update($attributes, $options);
    }

    public function update(array $attributes = [], array $options = [])
    {
        $this->exception('Update');
    }

    public function parent(): object|string
    {
        return get_parent_class($this);
    }
}
