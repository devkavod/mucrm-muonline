<?php

namespace MUCRM\http\admin\handlers;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\account\models\ticket;

/**
 * Atendimento dos tickets de suporte no painel admin (/admin/tickets).
 *
 * Tabelas mucrm_tickets e mucrm_ticket_messages. Status: open (aguardando a equipe), answered
 * (respondido) e closed (encerrado).
 */
class ticket_handler extends handler
{
    protected string $layout = "panels.admin._layouts.app";

    /** GET /admin/tickets: lista tickets por status (padrão: abertos e respondidos), com busca. */
    public function index(request $req, responder $res)
    {
        $statusFilter = $req->input('status', 'pending');
        $searchFilter = $req->input('search');

        $query = ticket::query()->order_by('updated_at', 'DESC')->with_count('messages');

        if ($statusFilter === 'open') {
            $query->where('status', 'open');
        } elseif ($statusFilter === 'answered') {
            $query->where('status', 'answered');
        } elseif ($statusFilter === 'closed') {
            $query->where('status', 'closed');
        } else {
            $query->where_in('status', ['open', 'answered']);
        }

        if ($searchFilter) {
            $query->where('subject', 'like', "%$searchFilter%")->or_where('memb___id', 'like', "%$searchFilter%");
        }

        $tickets = $query->paginate(20);

        return $this->view("panels.admin.ticket.index", compact('tickets', 'statusFilter'))
            ->title('Criar Novo Chamado');
    }

    /** GET /admin/tickets/{ticket}: conversa do ticket. */
    public function show(ticket $ticket)
    {

        $messages = $ticket->messages()->order_by('created_at', 'ASC')->get();

        return $this->view("panels.admin.ticket.show", compact('ticket', 'messages'))->title($ticket->subject);
    }

    /** POST /admin/tickets/{ticket}/reply: responde como equipe e marca o ticket como answered. */
    public function reply(request $req, responder $res, ticket $ticket)
    {

        $req->check([
            'message' => 'required|string|max:5000',
        ], [
            'message.required' => 'Mensagem é obrigatória',
            'message.string'   => 'Mensagem deve ser texto',
            'message.max'      => 'Mensagem deve ter no máximo 5000 caracteres',
        ]);

        $ticket->update([
            'status' => 'answered',
        ]);

        $ticket->messages()->create([
            'sender_id'   => 'staff',
            'sender_type' => 'staff',
            'message'     => nl2br($req->message),
        ]);

        return $res->success('Ticket respondido com sucesso!')->back('admin.tickets.show', ['ticket' => $ticket->id]);
    }

    /** DELETE /admin/tickets/{ticket}/close: apaga o ticket e todas as mensagens (sem volta). */
    public function delete(request $req, responder $res, ticket $ticket)
    {
        $ticket->messages()->delete();
        $ticket->delete();

        return $res->success('Este ticket e todo o histórico foram excluídos permanentemente. Não é possível recuperar.')->back('admin.tickets.index');
    }

    /**
     * PUT /admin/tickets/{ticket}/close: encerra o ticket (status closed); o jogador não pode mais
     * responder.
     */
    public function close(request $req, responder $res, ticket $ticket)
    {

        $ticket->update([
            'status' => 'closed',
        ]);

        return $res->success('Este ticket foi encerrado.')->back('admin.tickets.show', ['ticket' => $ticket->id]);
    }
}
