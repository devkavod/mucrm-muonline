<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\account\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;

/**
 * Mensagem de um ticket (tabela mucrm_ticket_messages), do jogador ou da equipe (sender_type).
 */
class ticket_message extends schema
{
    use has_uuids;

    protected string $table = "mucrm_ticket_messages";

    protected bool $timestamps = true;

    protected string $primaryKey = "id";

    protected $fillable = [
        'ticket_id',
        'sender_id',
        'sender_type',
        'message',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /** Conta que enviou a mensagem; null quando foi a equipe. */
    public function user()
    {
        if ($this->sender_type != 'admin') {
            return $this->belongs_to(user::class, 'sender_id', 'memb___id');
        } else {
            return null;
        }
    }

    public function ticket()
    {
        return $this->belongs_to(ticket::class, 'ticket_id', 'id');
    }
}
