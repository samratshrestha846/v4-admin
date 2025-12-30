<?php

namespace Modules\Horticulture\Http\Requests\Cropable;

use Modules\Horticulture\Models\Block;
use Modules\Horticulture\Models\SubBlock;

class SubBlockCropableRequest extends CropableRequest
{
    public function getCropableRelation(): Block|SubBlock
    {
        return SubBlock::findOrFail($this->route('subblock_id'));
    }
}
