<?php

namespace Modules\Horticulture\Models;

use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Auth\Models\User;

class UdoseAgSiteActivity extends Model
{
    protected $fillable = ['udose_ag_id', 'user_id', 'udose_ag_session_command_id', 'forward_message_id', 'type', 'detail', 'status', 'message_id'];

    protected $casts = [
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    protected $connection = DatabaseConnection::MYSQL->value;

    protected $table = DBTables::UDOSE_AG_SITE_ACTIVITIES;

    public function udoseAg(): BelongsTo
    {
        return $this->belongsTo(UDoseAg::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function udoseAgSessionCommands(): BelongsTo
    {
        return $this->belongsTo(UDoseAgSessionCommand::class, 'udose_ag_session_command_id');
    }
}
