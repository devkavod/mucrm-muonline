/**
 * MUCRM Studio — ponto de entrada do frontend.
 *
 * Liga explorador (backend PHP), abas + Monaco, layout redimensionável, painel inferior,
 * busca rápida, paleta de comandos, barra de status e atalhos. Salvamento ainda não existe.
 */
import '@fontsource-variable/geist';
import { monaco, userOptions, whenFontReady } from './monaco.js';
import { fetchFile, saveFile } from './api.js';
import { createCodeMap } from './codemap.js';
import { createExplorer } from './explorer.js';
import { createFileIndex } from './file-index.js';
import { fileIcon, hydrateIcons, uiIcon } from './icons.js';
import { createLayout } from './layout.js';
import { showMenu } from './menu.js';
import { createPalette } from './palette.js';
import { createPanel } from './panel.js';
import { createTerminal } from './terminal.js';
import { FONT_SIZE, openSettingsDialog, setFontSize, settings } from './settings.js';
import { createWorkspace } from './workspace.js';
import '../css/studio.css';

const WELCOME = `<?php

/**
 * MUCRM Editor
 *
 * Ctrl+S           salvar
 * Ctrl+P           busca rápida de arquivos
 * Ctrl+Shift+P     paleta de comandos
 * Ctrl+B / Ctrl+J  barra lateral / painel inferior
 * Ctrl+W           fechar aba
 *
 * O explorador mostra apenas o que pode ser acessado.
 * Cada salvamento guarda um backup da versão anterior no servidor.
 */
`;

const $ = (selector) => document.querySelector(selector);
const MAX_RECENT = 12;

function boot() {
    const root = $('[data-studio]');

    if (!root || !$('[data-studio-editor]')) {
        return;
    }

    hydrateIcons(root);

    const recent = [];
    const loading = new Set();
    let activeFile = null;

    const layout = createLayout(root);
    const index = createFileIndex(root.dataset.apiTree);

    let terminal = null;

    const panel = createPanel(root, {
        onShow(name) {
            layout.setPanelVisible(true);

            if (name === 'terminal') {
                terminal?.activate();
            }
        },
        onClear: (name) => name === 'terminal' && terminal?.clear(),
        onRevealMarker(marker) {
            const editor = workspace.editor;
            editor.setSelection(new monaco.Selection(marker.startLineNumber, marker.startColumn, marker.endLineNumber, marker.endColumn));
            editor.revealRangeInCenterIfOutsideViewport(editor.getSelection());
            editor.focus();
        },
    });

    /* ----- Utilidades ----- */

    async function copyPath(path) {
        try {
            if (navigator.clipboard && window.isSecureContext) {
                await navigator.clipboard.writeText(path);
            } else {
                // HTTP sem TLS: a API de área de transferência não está disponível.
                const field = Object.assign(document.createElement('textarea'), { value: path });
                document.body.append(field);
                field.select();
                document.execCommand('copy');
                field.remove();
            }

            panel.log(`Caminho copiado: ${path}`);
        } catch {
            panel.log(`Não foi possível copiar o caminho: ${path}`, 'warning');
        }
    }

    const saveButton = root.querySelector('[data-action="save"]');

    function updateSaveButton() {
        saveButton.disabled = !workspace.canSave();
    }

    /** Salva a aba ativa pelo endpoint PHP (Ctrl+S / botão Salvar). */
    async function save() {
        const path = workspace.activePath();

        if (!path || !workspace.canSave()) {
            return;
        }

        try {
            const result = await workspace.saveActive((filePath, content, hash) =>
                saveFile(root.dataset.apiSave, filePath, content, hash));

            if (result) {
                panel.log(`Salvo: ${result.path} (${(result.size / 1024).toFixed(1)} KB)`);
            }
        } catch (error) {
            panel.log(`Não foi possível salvar ${path}: ${error.message}`, 'error');
        }
    }

    /* ----- Barra de status e breadcrumb ----- */

    const status = (name) => root.querySelector(`[data-status="${name}"]`);

    function updateCursor() {
        const editor = workspace.editor;
        const position = editor.getPosition();
        const selection = editor.getSelection();
        const selected = selection && !selection.isEmpty() ? editor.getModel()?.getValueInRange(selection).length : 0;

        status('cursor').textContent = position
            ? `Ln ${position.lineNumber}, Col ${position.column}${selected ? ` (${selected} selecionados)` : ''}`
            : '';
    }

    function updateStatus(model) {
        const options = model?.getOptions();
        const languageId = model?.getLanguageId();
        const language = monaco.languages.getLanguages().find((lang) => lang.id === languageId);

        status('indent').textContent = activeFile && options ? `${options.insertSpaces ? 'Espaços' : 'Tab'}: ${options.tabSize}` : '';
        status('encoding').textContent = activeFile ? 'UTF-8' : '';
        status('eol').textContent = activeFile && model ? (model.getEOL() === '\r\n' ? 'CRLF' : 'LF') : '';
        status('language').textContent = activeFile ? (language?.aliases?.[0] ?? languageId ?? '') : '';
        updateCursor();
    }

    function updateProblems(model) {
        const { errors, warnings } = panel.renderProblems(model);
        status('errors').textContent = String(errors);
        status('warnings').textContent = String(warnings);
    }

    function renderBreadcrumbs(file) {
        const nav = $('[data-studio-breadcrumbs]');

        if (!file) {
            nav.replaceChildren(Object.assign(document.createElement('span'), { className: 'studio-crumb is-muted', textContent: 'Bem-vindo' }));
            return;
        }

        const parts = file.path.split('/');
        const crumbs = [];

        parts.forEach((part, i) => {
            if (i > 0) {
                crumbs.push(uiIcon('chevron', 12));
            }

            const isFile = i === parts.length - 1;
            const crumb = document.createElement(isFile ? 'span' : 'button');

            crumb.className = isFile ? 'studio-crumb is-current' : 'studio-crumb';

            if (isFile) {
                crumb.append(fileIcon(file.path));
            } else {
                const dir = parts.slice(0, i + 1).join('/');
                crumb.type = 'button';
                crumb.title = `Mostrar ${dir} no explorador`;
                crumb.addEventListener('click', () => {
                    layout.toggleSidebar(true);
                    explorer.reveal(dir);
                });
            }

            crumb.append(document.createTextNode(part));
            crumbs.push(crumb);
        });

        nav.replaceChildren(...crumbs);
    }

    /* ----- Editor e abas ----- */

    const workspace = createWorkspace({
        editorEl: $('[data-studio-editor]'),
        tabsEl: $('[data-studio-tabs]'),
        welcome: WELCOME,
        options: userOptions(settings.all()),
        onCopyPath: copyPath,
        onDirtyChange: () => updateSaveButton(),
        onActiveChange(file, model) {
            activeFile = file;
            updateSaveButton();
            renderBreadcrumbs(file);
            updateStatus(model);
            updateProblems(model);

            if (file) {
                explorer.reveal(file.path);
            }
        },
    });

    whenFontReady();

    const codemap = createCodeMap($('[data-studio-codemap]'), workspace.editor, {
        size: settings.get('minimapScale'),
        visible: settings.get('minimap'),
    });

    workspace.editor.onDidChangeCursorSelection(updateCursor);
    workspace.editor.onDidChangeModelOptions(() => updateStatus(workspace.editor.getModel()));
    monaco.editor.onDidChangeMarkers((uris) => {
        const model = workspace.editor.getModel();

        if (model && uris.some((uri) => uri.toString() === model.uri.toString())) {
            updateProblems(model);
        }
    });

    settings.onChange((changes, state) => {
        if (['fontSize', 'editorFont', 'wordWrap', 'ligatures'].some((key) => key in changes)) {
            workspace.applyOptions(userOptions(state));
        }

        if ('minimap' in changes) {
            codemap.setVisible(state.minimap);
        }

        if ('minimapScale' in changes) {
            codemap.setSize(state.minimapScale);
        }
    });

    async function openFile(entry) {
        if (workspace.isOpen(entry.path)) {
            workspace.activate(entry.path);
            return;
        }

        if (loading.has(entry.path)) {
            return;
        }

        loading.add(entry.path);

        try {
            const file = await fetchFile(root.dataset.apiFile, entry.path);

            workspace.open(file);
            recent.splice(0, recent.length, file.path, ...recent.filter((p) => p !== file.path).slice(0, MAX_RECENT - 1));
            panel.log(`Aberto: ${file.path} (${(file.size / 1024).toFixed(1)} KB)`);

            if (layout.isCompact()) {
                layout.toggleSidebar(false);
            }
        } catch (error) {
            panel.log(`${entry.path}: ${error.message}`, 'error');
        } finally {
            loading.delete(entry.path);
        }
    }

    /* ----- Explorador ----- */

    const soon = (label, icon) => ({ label, icon, disabled: true, hint: 'Em breve' });

    const explorer = createExplorer($('[data-studio-explorer]'), {
        apiUrl: root.dataset.apiTree,
        onOpen: openFile,
        onContextMenu(event, entry) {
            const isDir = entry.type === 'dir';

            showMenu(event.clientX, event.clientY, isDir
                ? [
                    { label: explorer.isExpanded(entry.path) ? 'Recolher' : 'Expandir', action: () => explorer.toggle(entry.path) },
                    { label: 'Atualizar pasta', icon: 'refresh', action: () => explorer.refresh(entry.path) },
                    { label: 'Copiar caminho relativo', icon: 'copy', action: () => copyPath(entry.path) },
                    'separator',
                    soon('Novo arquivo…', 'file-plus'),
                    soon('Nova pasta…', 'folder-plus'),
                    soon('Renomear…', 'pencil'),
                    soon('Excluir', 'trash'),
                ]
                : [
                    { label: 'Abrir', shortcut: 'Enter', action: () => openFile(entry) },
                    { label: 'Copiar caminho relativo', icon: 'copy', action: () => copyPath(entry.path) },
                    'separator',
                    soon('Renomear…', 'pencil'),
                    soon('Excluir', 'trash'),
                ]);
        },
    });

    function refreshExplorer() {
        index.invalidate();
        explorer.refresh();
        panel.log('Explorador atualizado.');
    }

    $('[data-studio-explorer]').addEventListener('contextmenu', (event) => {
        event.preventDefault();
        showMenu(event.clientX, event.clientY, [
            { label: 'Atualizar explorador', icon: 'refresh', action: refreshExplorer },
            { label: 'Recolher pastas', icon: 'collapse', action: () => explorer.collapseAll() },
            'separator',
            soon('Novo arquivo…', 'file-plus'),
            soon('Nova pasta…', 'folder-plus'),
        ]);
    });

    /* ----- Comandos (apenas o que existe de fato) ----- */

    function editorAction(id) {
        workspace.editor.focus();
        workspace.editor.getAction(id)?.run();
    }

    function getCommands() {
        const hasFile = Boolean(workspace.activePath());
        const format = workspace.editor.getAction('editor.action.formatDocument');

        return [
            { label: 'Arquivo: Busca rápida de arquivos', shortcut: 'Ctrl+P', icon: 'search', run: () => palette.open('') },
            hasFile && { label: 'Arquivo: Fechar aba', shortcut: 'Ctrl+W', icon: 'close', run: () => workspace.closeActive() },
            hasFile && { label: 'Arquivo: Fechar todas as abas', icon: 'close', run: () => workspace.closeAll() },
            hasFile && { label: 'Arquivo: Copiar caminho relativo', icon: 'copy', run: () => copyPath(workspace.activePath()) },
            hasFile && { label: 'Explorador: Revelar arquivo ativo', icon: 'files', run: () => { layout.toggleSidebar(true); explorer.reveal(workspace.activePath()); } },
            { label: 'Explorador: Atualizar', icon: 'refresh', run: refreshExplorer },
            { label: 'Explorador: Recolher pastas', icon: 'collapse', run: () => explorer.collapseAll() },
            { label: 'Exibir: Alternar barra lateral', shortcut: 'Ctrl+B', icon: 'panel-left', run: () => layout.toggleSidebar() },
            { label: 'Exibir: Alternar painel inferior', shortcut: 'Ctrl+J', icon: 'panel-bottom', run: () => layout.togglePanel() },
            { label: 'Exibir: Problemas', icon: 'warning', run: () => panel.show('problems') },
            { label: 'Exibir: Saída', icon: 'info', run: () => panel.show('output') },
            { label: 'Exibir: Terminal do MUCRM', icon: 'command', run: () => panel.show('terminal') },
            hasFile && workspace.canSave() && { label: 'Arquivo: Salvar', shortcut: 'Ctrl+S', icon: 'save', run: save },
            { label: `Exibir: ${settings.get('minimap') ? 'Ocultar' : 'Mostrar'} mapa de código`, icon: 'settings', run: () => settings.set({ minimap: !settings.get('minimap') }) },
            { label: `Exibir: ${settings.get('wordWrap') ? 'Desativar' : 'Ativar'} quebra de linha`, icon: 'settings', run: () => settings.set({ wordWrap: !settings.get('wordWrap') }) },
            { label: 'Exibir: Aumentar fonte', icon: 'settings', run: () => setFontSize(settings.get('fontSize') + 1) },
            { label: 'Exibir: Diminuir fonte', icon: 'settings', run: () => setFontSize(settings.get('fontSize') - 1) },
            { label: 'Exibir: Restaurar tamanho da fonte', icon: 'settings', run: () => setFontSize(FONT_SIZE.default) },
            hasFile && { label: 'Editor: Localizar', shortcut: 'Ctrl+F', icon: 'search', run: () => editorAction('actions.find') },
            hasFile && { label: 'Editor: Substituir', shortcut: 'Ctrl+H', icon: 'search', run: () => editorAction('editor.action.startFindReplaceAction') },
            hasFile && { label: 'Editor: Ir para linha', shortcut: 'Ctrl+G', icon: 'enter', run: () => editorAction('editor.action.gotoLine') },
            hasFile && format?.isSupported() && { label: 'Editor: Formatar documento', shortcut: 'Shift+Alt+F', icon: 'settings', run: () => editorAction('editor.action.formatDocument') },
            { label: 'Editor: Comandos do editor (Monaco)', shortcut: 'F1', icon: 'command', run: () => editorAction('editor.action.quickCommand') },
            { label: 'Painel: Limpar saída', icon: 'eraser', run: () => root.querySelector('[data-action="output-clear"]').click() },
            { label: 'Preferências: Configurações do editor', icon: 'settings', run: openSettingsDialog },
        ].filter(Boolean);
    }

    const palette = createPalette({
        index,
        getCommands,
        getRecent: () => recent.filter((path) => path !== workspace.activePath()),
        openFile,
    });

    index.onChange((state) => {
        status('index').textContent = state.done || state.scanned === 0 ? '' : `Indexando arquivos… ${state.scanned} pastas`;
    });

    /* ----- Botões com data-action ----- */

    const actions = {
        'quick-open': () => palette.open(''),
        'command-palette': () => palette.open('>'),
        save,
        'toggle-sidebar': () => layout.toggleSidebar(),
        'toggle-panel': () => layout.togglePanel(),
        settings: openSettingsDialog,
        'explorer-refresh': refreshExplorer,
        'explorer-collapse': () => explorer.collapseAll(),
        'show-problems': () => panel.show('problems'),
    };

    root.addEventListener('click', (event) => {
        const button = event.target.closest('[data-action]');

        if (button && actions[button.dataset.action]) {
            actions[button.dataset.action]();
        }
    });

    /* ----- Atalhos -----
     * Registrados na fase de captura para valer também com o foco no Monaco. Nenhum
     * deles é usado pelo Monaco. Ctrl+Alt (AltGr em teclados ABNT2) é ignorado.
     * Observação: em uma aba comum, o navegador não deixa a página interceptar Ctrl+W.
     */
    const shortcuts = {
        s: save,
        p: () => palette.open(''),
        'shift+p': () => palette.open('>'),
        w: () => workspace.closeActive(),
        b: () => layout.toggleSidebar(),
        j: () => layout.togglePanel(),
    };

    window.addEventListener('keydown', (event) => {
        if (!(event.ctrlKey || event.metaKey) || event.altKey || document.querySelector('dialog[open]')) {
            return;
        }

        const handler = shortcuts[`${event.shiftKey ? 'shift+' : ''}${event.key.toLowerCase()}`];

        if (handler) {
            event.preventDefault();
            event.stopPropagation();
            handler();
        }
    }, true);

    renderBreadcrumbs(null);
    updateStatus(null);
    updateProblems(null);
    /* ----- Terminal do MUCRM (aba do painel inferior) ----- */

    const busy = root.querySelector('[data-terminal-busy]');

    terminal = createTerminal(root.querySelector('[data-panel-view="terminal"]'), {
        commandsUrl: root.dataset.apiTerminalCommands,
        runUrl: root.dataset.apiTerminalRun,
        onRunningChange(running) {
            busy.hidden = !running;
        },
    });

    if (settings.get('panelView') === 'terminal') {
        terminal.activate();
    }

    panel.log('MUCRM Editor iniciado.');
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
} else {
    boot();
}
