<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\account\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;

/**
 * Ticket de suporte (tabela mucrm_tickets).
 *
 * Status: open, answered ou closed. As mensagens ficam em ticket_message.
 */
class ticket extends schema
{
    use has_uuids;

    protected string $table = "mucrm_tickets";

    protected bool $timestamps = true;

    protected string $primaryKey = "id";

    protected $fillable = [
        'memb___id',
        'subject',
        'department',
        'status',
        'image',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongs_to(user::class, 'memb___id', 'memb___id');
    }

    public function messages()
    {
        return $this->has_many(ticket_message::class, 'ticket_id', 'id');
    }
}
