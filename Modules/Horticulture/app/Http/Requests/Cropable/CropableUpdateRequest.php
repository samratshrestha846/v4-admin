<?php

namespace Modules\Horticulture\Http\Requests\Cropable;

use Modules\Horticulture\Models\Block;
use Modules\Horticulture\Models\BlockCrop;
use Modules\Horticulture\Models\SubBlock;

class CropableUpdateRequest extends CropableRequest
{
    public function getCropableRelation(): Block|SubBlock
    {
        /** @var BlockCrop $blockCrop */
        $blockCrop = BlockCrop::find($this->route('id'));
        if ($blockCrop->cropable_type === 'subblock') {
            return SubBlock::findOrFail($blockCrop->cropable_id);
        }

        return Block::findOrFail($blockCrop->cropable_id);
    }
}
