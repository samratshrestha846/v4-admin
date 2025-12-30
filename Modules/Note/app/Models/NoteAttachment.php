<?php

namespace Modules\Note\Models;

use App\Enums\DatabaseConnection;
use Illuminate\Database\Eloquent\Model;

class NoteAttachment extends Model
{
    protected $table = 'note_attachments';

    protected $connection = DatabaseConnection::DIT_CONNECT->value;
}
