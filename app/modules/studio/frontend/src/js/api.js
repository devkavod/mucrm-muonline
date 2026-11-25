/**
 * Chamadas HTTP do Studio.
 *
 * As URLs vêm da view (geradas por to() no PHP), então funcionam na raiz do domínio
 * ou em subpastas. Toda leitura do disco e toda autorização acontecem no backend PHP.
 */

async function requestJson(url, { method = 'GET', body } = {}) {
    const headers = {
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
    };

    if (body !== undefined) {
        headers['Content-Type'] = 'application/json';
        // O dispatcher do MUCRM valida o CSRF de toda requisição que altera dados.
        headers['X-CSRF-Token'] = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
    }

    let response;

    try {
        response = await fetch(url, {
            method,
            headers,
            body: body === undefined ? undefined : JSON.stringify(body),
            credentials: 'same-origin',
            cache: 'no-store',
        });
    } catch {
        throw new Error('Falha de conexão com o servidor.');
    }

    if (response.status === 419) {
        throw new Error('Token de segurança expirado. Recarregue a página (as alterações abertas serão perdidas, copie-as antes).');
    }

    // Sem sessão, o admin_auth redireciona para a tela de login (HTML).
    if (!(response.headers.get('content-type') || '').includes('application/json')) {
        throw new Error('Sessão expirada. Faça login novamente.');
    }

    const data = await response.json();

    if (!response.ok || !data.ok) {
        throw new Error(data.error || 'Não foi possível concluir a operação.');
    }

    return data;
}

function withPath(apiUrl, path) {
    const url = new URL(apiUrl, window.location.href);
    url.searchParams.set('path', path);

    return url;
}

/**
 * Lista um diretório do projeto ('' = raiz).
 * Resposta: { path, entries: [{ name, path, type: 'dir' | 'file' }], truncated }
 * Só vem o que o usuário pode acessar.
 */
export function fetchTree(apiUrl, path) {
    return requestJson(withPath(apiUrl, path));
}

/**
 * Lê um arquivo do projeto.
 * Resposta: { path, name, content, size, modified, hash }
 * O hash será enviado de volta no salvamento (bloqueio otimista).
 */
export function fetchFile(apiUrl, path) {
    return requestJson(withPath(apiUrl, path));
}

/**
 * Salva um arquivo pelo PHP.
 * baseHash: hash recebido na leitura (ou no último salvamento); se o arquivo mudou no
 * servidor nesse meio-tempo, o backend recusa com 409.
 * Resposta: { path, size, modified, hash }
 */
export function saveFile(apiUrl, path, content, baseHash) {
    return requestJson(new URL(apiUrl, window.location.href), {
        method: 'POST',
        body: { path, content, base_hash: baseHash },
    });
}
