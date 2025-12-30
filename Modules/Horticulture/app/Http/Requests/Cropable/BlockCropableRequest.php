<?php

namespace Modules\Horticulture\Http\Requests\Cropable;

use Modules\Horticulture\Models\Block;
use Modules\Horticulture\Models\SubBlock;

class BlockCropableRequest extends CropableRequest
{
    public function getCropableRelation(): Block|SubBlock
    {
        return Block::findOrFail($this->route('block_id'));
    }
}
