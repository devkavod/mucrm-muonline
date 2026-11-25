/**
 * Explorador de arquivos do Studio.
 *
 * Carrega cada pasta sob demanda pelo endpoint PHP de listagem (uma requisição por pasta
 * aberta). O backend só devolve o que pode ser acessado; a interface não é a barreira de
 * segurança.
 */
import { fetchTree } from './api.js';
import { fileIcon, folderIcon, uiIcon } from './icons.js';

export function createExplorer(container, { apiUrl, onOpen, onContextMenu }) {
    const nodes = new Map(); // path → { entry, item, row, icon, list, depth, expanded, loaded }
    const rootList = document.createElement('ul');
    let selected = null;
    let focused = null;

    rootList.className = 'studio-tree';
    rootList.setAttribute('role', 'tree');
    rootList.setAttribute('aria-label', 'Arquivos do projeto');
    rootList.style.setProperty('--depth', 0);
    container.replaceChildren(rootList);

    function message(text, depth, isError = false) {
        const item = document.createElement('li');
        item.className = isError ? 'studio-tree__message is-error' : 'studio-tree__message';
        item.style.setProperty('--depth', depth);
        item.textContent = text;

        return item;
    }

    async function load(list, path, depth) {
        list.replaceChildren(message('Carregando…', depth));

        try {
            const data = await fetchTree(apiUrl, path);

            list.replaceChildren(...data.entries.map((entry) => renderEntry(entry, depth)));

            if (data.entries.length === 0) {
                list.append(message('Pasta vazia', depth));
            }

            if (data.truncated) {
                list.append(message('Lista parcial: a pasta tem itens demais.', depth));
            }

            return true;
        } catch (error) {
            list.replaceChildren(message(error.message, depth, true));

            return false;
        }
    }

    function setFocus(path) {
        nodes.get(focused)?.row.setAttribute('tabindex', '-1');
        focused = path;
        nodes.get(path)?.row.setAttribute('tabindex', '0');
    }

    function select(path) {
        nodes.get(selected)?.row.classList.remove('is-selected');
        selected = path;
        nodes.get(path)?.row.classList.add('is-selected');
        setFocus(path);
    }

    function renderEntry(entry, depth) {
        const isDir = entry.type === 'dir';
        const item = document.createElement('li');
        const row = document.createElement('button');
        const twisty = document.createElement('span');
        const label = document.createElement('span');
        const icon = isDir ? folderIcon(entry.name) : fileIcon(entry.path);
        const node = { entry, item, row, icon, list: null, depth, expanded: false, loaded: false };

        item.className = 'studio-tree__item';
        item.setAttribute('role', 'treeitem');

        row.type = 'button';
        row.className = `studio-tree__row is-${entry.type}`;
        row.title = entry.path;
        row.tabIndex = -1;
        row.dataset.path = entry.path;
        row.style.setProperty('--depth', depth);

        twisty.className = 'studio-tree__twisty';

        if (isDir) {
            twisty.append(uiIcon('chevron', 14));
            item.setAttribute('aria-expanded', 'false');
        }

        label.className = 'studio-tree__label';
        label.textContent = entry.name;

        row.append(twisty, icon, label);
        item.append(row);

        row.addEventListener('click', () => {
            select(entry.path);

            if (isDir) {
                toggle(entry.path);
            } else {
                onOpen?.(entry);
            }
        });

        row.addEventListener('contextmenu', (event) => {
            event.preventDefault();
            event.stopPropagation();
            select(entry.path);
            onContextMenu?.(event, entry);
        });

        nodes.set(entry.path, node);

        return item;
    }

    function setExpanded(node, expanded) {
        const icon = folderIcon(node.entry.name, expanded);

        node.expanded = expanded;
        node.item.setAttribute('aria-expanded', String(expanded));
        node.icon.replaceWith(icon);
        node.icon = icon;

        if (node.list) {
            node.list.hidden = !expanded;
        }
    }

    async function expand(path) {
        const node = nodes.get(path);

        if (!node || node.entry.type !== 'dir') {
            return false;
        }

        if (!node.list) {
            node.list = document.createElement('ul');
            node.list.className = 'studio-tree';
            node.list.setAttribute('role', 'group');
            node.list.style.setProperty('--depth', node.depth + 1);
            node.item.append(node.list);
        }

        if (!node.expanded) {
            setExpanded(node, true);
        }

        if (!node.loaded) {
            node.loaded = await load(node.list, path, node.depth + 1);
        }

        return node.loaded;
    }

    function collapse(path) {
        const node = nodes.get(path);

        if (node?.expanded) {
            setExpanded(node, false);
        }
    }

    function toggle(path) {
        return nodes.get(path)?.expanded ? collapse(path) : expand(path);
    }

    function collapseAll() {
        for (const node of nodes.values()) {
            if (node.expanded) {
                setExpanded(node, false);
            }
        }
    }

    /**
     * Recarrega uma pasta ('' = raiz) mantendo abertas as subpastas que já estavam abertas.
     */
    async function refresh(path = '') {
        const prefix = path === '' ? '' : `${path}/`;
        const reopen = [...nodes.values()]
            .filter((node) => node.expanded && node.entry.path.startsWith(prefix))
            .map((node) => node.entry.path)
            .sort((a, b) => a.split('/').length - b.split('/').length);

        for (const key of [...nodes.keys()]) {
            if (key.startsWith(prefix)) {
                nodes.delete(key);
            }
        }

        if (path === '') {
            await load(rootList, '', 0);
        } else {
            const node = nodes.get(path);

            if (!node) {
                return;
            }

            node.loaded = false;

            if (node.expanded) {
                node.loaded = await load(node.list, path, node.depth + 1);
            }
        }

        for (const dir of reopen) {
            if (nodes.has(dir)) {
                await expand(dir);
            }
        }

        if (selected && nodes.has(selected)) {
            select(selected);
        } else if (!nodes.has(focused)) {
            // Ponto de entrada do Tab na árvore.
            setFocus(rootList.querySelector('.studio-tree__row')?.dataset.path ?? null);
        }
    }

    /** Abre as pastas até o caminho e destaca o item. */
    async function reveal(path) {
        const parts = path.split('/');

        for (let i = 1; i < parts.length; i++) {
            if (!(await expand(parts.slice(0, i).join('/')))) {
                return;
            }
        }

        if (nodes.has(path)) {
            select(path);
            nodes.get(path).row.scrollIntoView({ block: 'nearest' });
        }
    }

    /* ----- Teclado: setas navegam, → abre pasta, ← fecha/sobe, Enter abre ----- */

    function visibleRows() {
        return [...rootList.querySelectorAll('.studio-tree__row')].filter((row) => row.offsetParent !== null);
    }

    function focusRow(row) {
        if (row) {
            setFocus(row.dataset.path);
            row.focus();
        }
    }

    container.addEventListener('keydown', (event) => {
        const rows = visibleRows();
        const index = rows.indexOf(document.activeElement);
        const node = nodes.get(document.activeElement?.dataset?.path);

        switch (event.key) {
            case 'ArrowDown':
                focusRow(rows[Math.min(index + 1, rows.length - 1)] ?? rows[0]);
                break;
            case 'ArrowUp':
                focusRow(rows[Math.max(index - 1, 0)]);
                break;
            case 'ArrowRight':
                if (node?.entry.type === 'dir') {
                    node.expanded ? focusRow(rows[index + 1]) : expand(node.entry.path);
                }
                break;
            case 'ArrowLeft':
                if (node?.expanded) {
                    collapse(node.entry.path);
                } else if (node) {
                    focusRow(nodes.get(node.entry.path.split('/').slice(0, -1).join('/'))?.row);
                }
                break;
            case 'Home':
                focusRow(rows[0]);
                break;
            case 'End':
                focusRow(rows[rows.length - 1]);
                break;
            default:
                return;
        }

        event.preventDefault();
    });

    refresh();

    return { refresh, reveal, expand, collapse, toggle, collapseAll, isExpanded: (path) => Boolean(nodes.get(path)?.expanded) };
}
