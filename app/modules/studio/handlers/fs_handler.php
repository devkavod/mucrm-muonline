<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\studio\handlers;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\studio\support\{studio_exception, studio_filesystem};

/**
 * Endpoints JSON do explorador de arquivos.
 * Não acessa o disco diretamente: tudo passa por studio_filesystem.
 */
class fs_handler extends handler
{
    /**
     * Lista um diretório do projeto (?path= relativo à raiz; vazio = raiz).
     *
     * @param request $req
     * @param responder $res
     * @return mixed
     */
    public function tree(request $req, responder $res)
    {
        return $this->respond($req, $res, static fn (studio_filesystem $fs, string $path) => $fs->list($path));
    }

    /**
     * Lê o conteúdo de um arquivo do projeto (?path= relativo à raiz).
     *
     * @param request $req
     * @param responder $res
     * @return mixed
     */
    public function file(request $req, responder $res)
    {
        return $this->respond($req, $res, static fn (studio_filesystem $fs, string $path) => $fs->read($path));
    }

    /**
     * Salva um arquivo existente. Corpo JSON: { path, content, base_hash }.
     * CSRF validado pelo dispatcher do engine (header X-CSRF-Token).
     *
     * @param request $req
     * @param responder $res
     * @return mixed
     */
    public function save(request $req, responder $res)
    {
        $data = $req->all();

        return $this->respond($req, $res, static function (studio_filesystem $fs, string $path) use ($data) {
            if (!is_string($data['content'] ?? null) || !is_string($data['base_hash'] ?? null)) {
                throw studio_exception::denied();
            }

            return $fs->write($path, $data['content'], $data['base_hash']);
        });
    }

    /**
     * Executa a operação e responde em JSON ({ok: true, ...} ou {ok: false, error}).
     *
     * @param callable(studio_filesystem, string): array<string, mixed> $operation
     */
    private function respond(request $req, responder $res, callable $operation)
    {
        // Valor bruto: request::input() aplica trim(), o que alteraria o caminho.
        $path = $req->all()['path'] ?? '';

        $res->header('Cache-Control', 'no-store');

        try {
            if (!is_string($path)) {
                throw studio_exception::denied();
            }

            return $res->json(['ok' => true] + $operation(new studio_filesystem(), $path));
        } catch (studio_exception $e) {
            return $res->json(['ok' => false, 'error' => $e->getMessage()], $e->getCode() ?: 403);
        }
    }
}
