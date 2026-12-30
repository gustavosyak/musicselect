<?php
require_once __DIR__ . '/config.php';
if (empty($_SESSION['mp3_csrf'])) {
    $_SESSION['mp3_csrf'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['mp3_csrf'];
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#10151d">
    <meta name="description" content="Biblioteca de músicas MP3 com links diretos e reprodução online.">
    <title>MP3 Vault — Biblioteca de músicas</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            color-scheme: dark;
            --bg: #0c1118;
            --panel: rgba(21, 29, 40, .88);
            --panel-2: #182230;
            --line: rgba(183, 202, 225, .11);
            --text: #f3f6fb;
            --muted: #8c9bad;
            --accent: #53c6dc;
            --accent-2: #2f9fbd;
            --green: #62d6a6;
            --danger: #ff7b83;
            --radius: 20px;
            font-family: 'DM Sans', sans-serif;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            color: var(--text);
            background:
                radial-gradient(ellipse at 82% 0%, rgba(44, 134, 164, .14), transparent 36%),
                radial-gradient(ellipse at 0% 35%, rgba(48, 76, 117, .12), transparent 34%),
                var(--bg);
        }
        button, input { font: inherit; }
        button { cursor: pointer; }
        .shell { width: min(1120px, calc(100% - 40px)); margin: 0 auto; }
        .topbar { height: 82px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid var(--line); }
        .brand { display: flex; align-items: center; gap: 12px; text-decoration: none; color: var(--text); }
        .brand-mark { width: 40px; height: 40px; display: grid; place-items: center; border-radius: 13px; color: #071319; background: linear-gradient(145deg, #72e0e8, #36a9c8); box-shadow: 0 8px 24px rgba(51, 177, 204, .18); }
        .brand-name { font-family: Manrope, sans-serif; font-size: 17px; font-weight: 800; letter-spacing: -.6px; }
        .brand-name span { color: var(--accent); }
        .top-status { display: inline-flex; align-items: center; gap: 8px; color: #a7b6c7; font-size: 12px; border: 1px solid var(--line); border-radius: 99px; padding: 8px 12px; background: rgba(255,255,255,.025); }
        .live-dot { width: 7px; height: 7px; border-radius: 50%; background: var(--green); box-shadow: 0 0 12px rgba(98,214,166,.8); }
        .hero { padding: 54px 0 30px; }
        .eyebrow { display: inline-flex; align-items: center; gap: 8px; color: var(--accent); font-size: 11px; font-weight: 700; letter-spacing: 1.7px; text-transform: uppercase; }
        h1 { margin: 14px 0 12px; max-width: 740px; font-family: Manrope, sans-serif; font-size: clamp(32px, 5vw, 51px); line-height: 1.12; letter-spacing: -2px; }
        h1 span { color: var(--accent); }
        .hero-copy { margin: 0; max-width: 600px; color: var(--muted); font-size: 15px; line-height: 1.75; }
        .stats { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 26px; }
        .stat { display: flex; align-items: center; gap: 9px; padding: 9px 12px; border: 1px solid var(--line); border-radius: 12px; background: rgba(255,255,255,.025); color: #aebccd; font-size: 12px; }
        .stat strong { color: var(--text); font-size: 13px; }
        .layout { display: grid; grid-template-columns: 345px minmax(0, 1fr); gap: 20px; align-items: start; padding: 12px 0 70px; }
        .panel { border: 1px solid var(--line); border-radius: var(--radius); background: var(--panel); box-shadow: 0 20px 55px rgba(0,0,0,.15); backdrop-filter: blur(14px); }
        .upload-panel { padding: 22px; position: sticky; top: 20px; }
        .section-heading { display: flex; align-items: center; gap: 10px; margin-bottom: 7px; font-family: Manrope, sans-serif; font-weight: 800; font-size: 16px; }
        .heading-icon { width: 32px; height: 32px; display: grid; place-items: center; border-radius: 10px; background: rgba(83,198,220,.12); color: var(--accent); }
        .subcopy { margin: 0 0 18px; color: var(--muted); font-size: 12px; line-height: 1.6; }
        .dropzone { min-height: 190px; display: flex; flex-direction: column; justify-content: center; align-items: center; gap: 11px; padding: 20px; text-align: center; border: 1px dashed rgba(83,198,220,.43); border-radius: 16px; background: rgba(83,198,220,.045); transition: .2s ease; }
        .dropzone.dragover { border-color: var(--accent); background: rgba(83,198,220,.12); transform: translateY(-2px); }
        .upload-symbol { width: 48px; height: 48px; display: grid; place-items: center; border-radius: 15px; color: var(--accent); background: rgba(83,198,220,.12); }
        .drop-title { font-size: 13px; font-weight: 700; }
        .drop-hint { color: var(--muted); font-size: 11px; }
        .browse-btn, .primary-btn { border: 0; border-radius: 11px; color: #07151a; font-size: 12px; font-weight: 800; background: linear-gradient(135deg, #76e1e8, #43b9d2); box-shadow: 0 8px 20px rgba(56,175,202,.15); transition: transform .18s, filter .18s; }
        .browse-btn { padding: 10px 15px; }
        .primary-btn { width: 100%; padding: 13px 16px; margin-top: 14px; }
        .browse-btn:hover, .primary-btn:hover { filter: brightness(1.06); transform: translateY(-1px); }
        .browse-btn:disabled, .primary-btn:disabled { opacity: .45; cursor: not-allowed; transform: none; }
        .file-input { display: none; }
        .selected-files { margin-top: 12px; color: #a9b8c8; font-size: 11px; line-height: 1.6; overflow-wrap: anywhere; }
        .password-wrap { margin-top: 13px; }
        .password-wrap label { display: block; color: #a9b8c8; margin-bottom: 7px; font-size: 11px; }
        .password-wrap input { width: 100%; padding: 11px 12px; color: var(--text); background: #111a25; border: 1px solid var(--line); border-radius: 10px; outline: none; }
        .password-wrap input:focus, .search-input:focus { border-color: rgba(83,198,220,.6); box-shadow: 0 0 0 3px rgba(83,198,220,.08); }
        .progress-wrap { display: none; height: 5px; margin-top: 14px; overflow: hidden; border-radius: 99px; background: rgba(255,255,255,.08); }
        .progress-bar { width: 0; height: 100%; background: linear-gradient(90deg, #4abbd2, #78e0db); transition: width .15s; }
        .message { display: none; margin-top: 12px; padding: 10px 12px; border-radius: 10px; font-size: 11px; line-height: 1.5; }
        .message.success { display: block; color: #a9f2d2; border: 1px solid rgba(98,214,166,.2); background: rgba(98,214,166,.08); }
        .message.error { display: block; color: #ffb7bc; border: 1px solid rgba(255,123,131,.2); background: rgba(255,123,131,.08); }
        .upload-note { display: flex; gap: 8px; margin-top: 18px; color: #788a9d; font-size: 10px; line-height: 1.55; }
        .library { min-width: 0; }
        .library-head { display: flex; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 15px; }
        .library-title { margin: 0; font-family: Manrope, sans-serif; font-size: 19px; letter-spacing: -.5px; }
        .library-count { margin-top: 4px; color: var(--muted); font-size: 11px; }
        .search-box { position: relative; width: min(310px, 50%); }
        .search-box svg { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: #718398; pointer-events: none; }
        .search-input { width: 100%; padding: 12px 13px 12px 40px; color: var(--text); outline: none; border: 1px solid var(--line); border-radius: 12px; background: rgba(21,29,40,.86); font-size: 12px; }
        .track-list { display: flex; flex-direction: column; gap: 9px; }
        .track { display: flex; align-items: center; gap: 13px; padding: 14px; border: 1px solid var(--line); border-radius: 15px; background: rgba(21,29,40,.76); transition: border-color .18s, background .18s; }
        .track:hover { border-color: rgba(83,198,220,.25); background: rgba(25,37,51,.92); }
        .track-art { flex: 0 0 42px; width: 42px; height: 42px; display: grid; place-items: center; border-radius: 12px; color: var(--accent); background: rgba(83,198,220,.10); }
        .track-info { flex: 1; min-width: 0; }
        .track-name { overflow: hidden; color: #edf3f9; font-size: 12px; font-weight: 700; text-overflow: ellipsis; white-space: nowrap; }
        .track-meta { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 5px; color: #8293a6; font-size: 10px; }
        .track-actions { display: flex; align-items: center; gap: 7px; }
        .icon-btn, .copy-btn { display: inline-flex; align-items: center; justify-content: center; gap: 7px; height: 34px; border: 1px solid var(--line); border-radius: 10px; color: #aebdce; background: rgba(255,255,255,.025); transition: .18s; }
        .icon-btn { width: 35px; }
        .copy-btn { padding: 0 11px; font-size: 10px; font-weight: 700; }
        .icon-btn:hover, .copy-btn:hover { color: var(--accent); border-color: rgba(83,198,220,.4); background: rgba(83,198,220,.07); }
        .direct-link { color: #8fa5ba; text-decoration: none; font-size: 10px; font-weight: 600; padding: 6px 3px; white-space: nowrap; }
        .direct-link:hover { color: var(--accent); }
        .empty-state { display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 260px; padding: 32px 20px; text-align: center; border: 1px dashed rgba(183,202,225,.16); border-radius: 17px; background: rgba(255,255,255,.015); }
        .empty-icon { width: 54px; height: 54px; display: grid; place-items: center; border-radius: 17px; color: #7890a8; background: rgba(132,157,184,.08); }
        .empty-title { margin: 15px 0 6px; font-size: 13px; font-weight: 700; }
        .empty-copy { max-width: 330px; margin: 0; color: var(--muted); font-size: 11px; line-height: 1.65; }
        .player { display: none; margin-top: 17px; padding: 17px; border: 1px solid rgba(83,198,220,.2); border-radius: 16px; background: linear-gradient(130deg, rgba(43,117,137,.14), rgba(21,29,40,.88)); }
        .player-top { display: flex; align-items: center; gap: 10px; margin-bottom: 12px; }
        .player-label { color: var(--accent); font-size: 9px; font-weight: 800; letter-spacing: 1.4px; text-transform: uppercase; }
        .player-name { margin-top: 3px; overflow: hidden; font-size: 12px; font-weight: 700; text-overflow: ellipsis; white-space: nowrap; }
        audio { display: block; width: 100%; height: 38px; }
        .footer { display: flex; justify-content: space-between; gap: 15px; padding: 21px 0 28px; border-top: 1px solid var(--line); color: #66788c; font-size: 10px; }
        .toast { position: fixed; z-index: 20; right: 22px; bottom: 22px; padding: 12px 16px; border: 1px solid rgba(98,214,166,.23); border-radius: 12px; color: #b6f5d9; background: #172a2a; box-shadow: 0 12px 35px rgba(0,0,0,.35); font-size: 12px; opacity: 0; transform: translateY(10px); pointer-events: none; transition: .22s; }
        .toast.show { opacity: 1; transform: translateY(0); }
        @media (max-width: 850px) { .layout { grid-template-columns: 1fr; } .upload-panel { position: static; } .upload-panel .dropzone { min-height: 150px; } }
        @media (max-width: 560px) {
            .shell { width: min(100% - 28px, 1120px); }
            .topbar { height: 68px; }
            .top-status { font-size: 10px; padding: 7px 9px; }
            .hero { padding: 38px 0 23px; }
            h1 { letter-spacing: -1.3px; }
            .layout { padding-top: 8px; }
            .library-head { align-items: stretch; flex-direction: column; }
            .search-box { width: 100%; }
            .track { flex-wrap: wrap; gap: 10px; }
            .track-info { min-width: calc(100% - 58px); }
            .track-actions { width: 100%; justify-content: flex-end; padding-left: 52px; }
            .direct-link { margin-right: auto; }
            .footer { flex-direction: column; }
        }
    </style>
</head>
<body>
<div class="shell">
    <header class="topbar">
        <a class="brand" href="./" aria-label="MP3 Vault início">
            <span class="brand-mark">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M9 18V5l11-2v13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><circle cx="6" cy="18" r="3" stroke="currentColor" stroke-width="2"/><circle cx="17" cy="16" r="3" stroke="currentColor" stroke-width="2"/></svg>
            </span>
            <span class="brand-name">MP3 <span>VAULT</span></span>
        </a>
        <div class="top-status"><span class="live-dot"></span> Biblioteca online</div>
    </header>

    <section class="hero">
        <div class="eyebrow"><span>◆</span> Sua central de áudio</div>
        <h1>Suas músicas, com <span>links prontos</span> para tocar.</h1>
        <p class="hero-copy">Envie seus arquivos MP3, encontre qualquer música pelo nome e copie um endereço direto para compartilhar ou reproduzir no seu projeto.</p>
        <div class="stats">
            <div class="stat"><strong id="totalSongs">0</strong> músicas na biblioteca</div>
            <div class="stat"><strong>.MP3</strong> links diretos</div>
            <div class="stat"><strong>24/7</strong> acesso online</div>
        </div>
    </section>

    <main class="layout">
        <aside class="panel upload-panel">
            <div class="section-heading"><span class="heading-icon">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 16V4m0 0L7 9m5-5 5 5M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span> Enviar músicas</div>
            <p class="subcopy">Adicione uma ou várias músicas de uma vez. Elas aparecerão automaticamente na biblioteca.</p>
            <form id="uploadForm" enctype="multipart/form-data">
                <div class="dropzone" id="dropzone">
                    <div class="upload-symbol"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 16V4m0 0L7 9m5-5 5 5M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
                    <div class="drop-title">Arraste seus arquivos MP3 para cá</div>
                    <div class="drop-hint">ou selecione no seu dispositivo</div>
                    <button class="browse-btn" type="button" id="browseBtn">Selecionar músicas</button>
                    <input class="file-input" id="musicFiles" name="music[]" type="file" accept=".mp3,audio/mpeg" multiple>
                </div>
                <div class="selected-files" id="selectedFiles">Nenhum arquivo selecionado.</div>
                <?php if (UPLOAD_PASSWORD !== ''): ?>
                <div class="password-wrap">
                    <label for="uploadPassword">Chave de envio</label>
                    <input id="uploadPassword" type="password" autocomplete="current-password" placeholder="Digite a chave de administrador">
                </div>
                <?php endif; ?>
                <div class="progress-wrap" id="progressWrap"><div class="progress-bar" id="progressBar"></div></div>
                <button class="primary-btn" type="submit" id="sendBtn" disabled>Enviar para a biblioteca</button>
                <div class="message" id="uploadMessage" role="status"></div>
            </form>
            <div class="upload-note"><span>ⓘ</span><span>Somente arquivos MP3 são aceitos. Limite configurado no sistema: <?php echo (int) MAX_UPLOAD_MB; ?> MB por arquivo (a hospedagem também precisa permitir esse tamanho).</span></div>
        </aside>

        <section class="library">
            <div class="library-head">
                <div>
                    <h2 class="library-title">Biblioteca de músicas</h2>
                    <div class="library-count" id="libraryCount">Carregando arquivos...</div>
                </div>
                <div class="search-box">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="1.8"/><path d="m16 16 4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                    <input class="search-input" id="searchInput" type="search" placeholder="Pesquisar pelo nome da música..." autocomplete="off">
                </div>
            </div>
            <div class="track-list" id="trackList">
                <div class="empty-state"><div class="empty-icon">♫</div><div class="empty-title">Carregando biblioteca</div><p class="empty-copy">Estamos procurando os arquivos MP3 disponíveis.</p></div>
            </div>
            <div class="player" id="player">
                <div class="player-top">
                    <div class="heading-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M9 18V5l11-2v13" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><circle cx="6" cy="18" r="3" stroke="currentColor" stroke-width="1.8"/><circle cx="17" cy="16" r="3" stroke="currentColor" stroke-width="1.8"/></svg></div>
                    <div style="min-width:0"><div class="player-label">Reproduzindo agora</div><div class="player-name" id="playerName">—</div></div>
                </div>
                <audio id="audioPlayer" controls preload="none">Seu navegador não suporta reprodução de áudio.</audio>
            </div>
        </section>
    </main>

    <footer class="footer"><span>© <?php echo date('Y'); ?> MP3 Vault. Sua biblioteca de áudio.</span><span>Links diretos • Reprodução online • Busca instantânea</span></footer>
</div>
<div class="toast" id="toast" role="status"></div>
<script>
(function () {
    'use strict';
    const csrfToken = <?php echo json_encode($csrfToken); ?>;
    const requirePassword = <?php echo UPLOAD_PASSWORD !== '' ? 'true' : 'false'; ?>;
    const musicFiles = document.getElementById('musicFiles');
    const browseBtn = document.getElementById('browseBtn');
    const dropzone = document.getElementById('dropzone');
    const selectedFiles = document.getElementById('selectedFiles');
    const sendBtn = document.getElementById('sendBtn');
    const uploadForm = document.getElementById('uploadForm');
    const uploadMessage = document.getElementById('uploadMessage');
    const progressWrap = document.getElementById('progressWrap');
    const progressBar = document.getElementById('progressBar');
    const trackList = document.getElementById('trackList');
    const searchInput = document.getElementById('searchInput');
    const audioPlayer = document.getElementById('audioPlayer');
    const player = document.getElementById('player');
    const playerName = document.getElementById('playerName');
    let songs = [];
    let toastTimer = null;

    function escapeSearch(value) {
        return String(value || '').normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLocaleLowerCase('pt-BR');
    }
    function formatBytes(bytes) {
        if (!bytes) return '0 KB';
        const units = ['B', 'KB', 'MB', 'GB'];
        const index = Math.min(Math.floor(Math.log(bytes) / Math.log(1024)), units.length - 1);
        const amount = bytes / Math.pow(1024, index);
        return amount.toLocaleString('pt-BR', { maximumFractionDigits: index === 0 ? 0 : 1 }) + ' ' + units[index];
    }
    function formatDate(timestamp) {
        if (!timestamp) return 'Data indisponível';
        return new Date(timestamp * 1000).toLocaleDateString('pt-BR');
    }
    function showToast(message) {
        const toast = document.getElementById('toast');
        toast.textContent = message;
        toast.classList.add('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('show'), 2600);
    }
    function setMessage(message, type) {
        uploadMessage.textContent = message;
        uploadMessage.className = 'message ' + type;
    }
    function clearMessage() {
        uploadMessage.textContent = '';
        uploadMessage.className = 'message';
    }
    function makeSvg(pathMarkup) {
        const ns = 'http://www.w3.org/2000/svg';
        const svg = document.createElementNS(ns, 'svg');
        svg.setAttribute('width', '16'); svg.setAttribute('height', '16'); svg.setAttribute('viewBox', '0 0 24 24');
        svg.setAttribute('fill', 'none'); svg.setAttribute('stroke', 'currentColor'); svg.setAttribute('stroke-width', '1.8');
        svg.setAttribute('stroke-linecap', 'round'); svg.setAttribute('stroke-linejoin', 'round');
        const path = document.createElementNS(ns, 'path');
        path.setAttribute('d', pathMarkup);
        svg.appendChild(path);
        return svg;
    }
    function renderSongs() {
        const query = escapeSearch(searchInput.value.trim());
        const filtered = songs.filter(song => escapeSearch(song.name).includes(query));
        document.getElementById('totalSongs').textContent = songs.length;
        document.getElementById('libraryCount').textContent = filtered.length + (filtered.length === 1 ? ' música encontrada' : ' músicas encontradas') + (query ? ' para sua pesquisa' : ' na pasta upload');
        trackList.replaceChildren();

        if (filtered.length === 0) {
            const empty = document.createElement('div');
            empty.className = 'empty-state';
            const icon = document.createElement('div'); icon.className = 'empty-icon'; icon.textContent = '♫';
            const title = document.createElement('div'); title.className = 'empty-title';
            const copy = document.createElement('p'); copy.className = 'empty-copy';
            if (query) {
                title.textContent = 'Nenhuma música encontrada';
                copy.textContent = 'Não encontramos arquivos com esse nome. Tente outro termo de pesquisa.';
            } else {
                title.textContent = 'Sua biblioteca está vazia';
                copy.textContent = 'Envie uma música pelo painel ao lado ou coloque arquivos .mp3 diretamente na pasta upload do site.';
            }
            empty.append(icon, title, copy); trackList.appendChild(empty); return;
        }

        filtered.forEach(song => {
            const row = document.createElement('article'); row.className = 'track';
            const art = document.createElement('div'); art.className = 'track-art';
            art.appendChild(makeSvg('M9 18V5l11-2v13M6 21a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm11-2a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z'));
            const info = document.createElement('div'); info.className = 'track-info';
            const name = document.createElement('div'); name.className = 'track-name'; name.textContent = song.name; name.title = song.name;
            const meta = document.createElement('div'); meta.className = 'track-meta';
            const size = document.createElement('span'); size.textContent = formatBytes(song.size);
            const date = document.createElement('span'); date.textContent = 'Adicionada em ' + formatDate(song.modified);
            meta.append(size, date); info.append(name, meta);

            const actions = document.createElement('div'); actions.className = 'track-actions';
            const direct = document.createElement('a'); direct.className = 'direct-link'; direct.href = song.url; direct.target = '_blank'; direct.rel = 'noopener'; direct.textContent = 'Abrir link .mp3'; direct.title = 'Abrir arquivo MP3 em uma nova aba';
            const play = document.createElement('button'); play.type = 'button'; play.className = 'icon-btn'; play.title = 'Reproduzir música'; play.setAttribute('aria-label', 'Reproduzir ' + song.name);
            play.appendChild(makeSvg('M8 5v14l11-7-11-7Z'));
            play.addEventListener('click', () => playSong(song));
            const copy = document.createElement('button'); copy.type = 'button'; copy.className = 'copy-btn';
            copy.appendChild(makeSvg('M8 8h11a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2V10a2 2 0 0 1 2-2Z M16 8V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h3'));
            const copyLabel = document.createElement('span'); copyLabel.textContent = 'Copiar link'; copy.appendChild(copyLabel);
            copy.addEventListener('click', () => copyLink(song.url));
            actions.append(direct, play, copy);
            row.append(art, info, actions);
            trackList.appendChild(row);
        });
    }
    function playSong(song) {
        audioPlayer.src = song.url;
        playerName.textContent = song.name;
        player.style.display = 'block';
        audioPlayer.play().catch(() => showToast('Pressione reproduzir no player para iniciar a música.'));
        player.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
    async function copyLink(url) {
        try {
            if (navigator.clipboard && window.isSecureContext) {
                await navigator.clipboard.writeText(url);
            } else {
                const helper = document.createElement('textarea');
                helper.value = url; helper.style.position = 'fixed'; helper.style.opacity = '0';
                document.body.appendChild(helper); helper.select();
                const copied = document.execCommand('copy'); helper.remove();
                if (!copied) throw new Error('Falha ao copiar');
            }
            showToast('Link .mp3 copiado para a área de transferência.');
        } catch (error) {
            window.prompt('Copie o link MP3:', url);
        }
    }
    async function loadSongs() {
        try {
            const response = await fetch('api.php', { cache: 'no-store' });
            const data = await response.json();
            if (!response.ok || !data.success) throw new Error(data.message || 'Não foi possível carregar a biblioteca.');
            songs = Array.isArray(data.songs) ? data.songs : [];
            renderSongs();
        } catch (error) {
            document.getElementById('libraryCount').textContent = 'Não foi possível carregar os arquivos';
            trackList.innerHTML = '<div class="empty-state"><div class="empty-title">Falha ao acessar a biblioteca</div><p class="empty-copy">Verifique se o PHP está ativo e se a pasta upload existe e tem permissão de leitura.</p></div>';
        }
    }
    function updateSelectedFiles() {
        const files = Array.from(musicFiles.files || []);
        selectedFiles.textContent = files.length ? files.map(file => file.name + ' (' + formatBytes(file.size) + ')').join(' • ') : 'Nenhum arquivo selecionado.';
        sendBtn.disabled = files.length === 0;
        clearMessage();
    }

    browseBtn.addEventListener('click', () => musicFiles.click());
    musicFiles.addEventListener('change', updateSelectedFiles);
    ['dragenter', 'dragover'].forEach(eventName => dropzone.addEventListener(eventName, event => { event.preventDefault(); dropzone.classList.add('dragover'); }));
    ['dragleave', 'drop'].forEach(eventName => dropzone.addEventListener(eventName, event => { event.preventDefault(); dropzone.classList.remove('dragover'); }));
    dropzone.addEventListener('drop', event => {
        const files = Array.from(event.dataTransfer.files || []).filter(file => file.name.toLowerCase().endsWith('.mp3'));
        if (!files.length) { setMessage('Selecione arquivos com extensão .mp3.', 'error'); return; }
        const transfer = new DataTransfer(); files.forEach(file => transfer.items.add(file)); musicFiles.files = transfer.files; updateSelectedFiles();
    });
    searchInput.addEventListener('input', renderSongs);

    uploadForm.addEventListener('submit', event => {
        event.preventDefault();
        const files = Array.from(musicFiles.files || []);
        if (!files.length) return;
        const invalid = files.find(file => !file.name.toLowerCase().endsWith('.mp3'));
        if (invalid) { setMessage('O arquivo "' + invalid.name + '" não possui extensão .mp3.', 'error'); return; }

        const body = new FormData();
        files.forEach(file => body.append('music[]', file));
        body.append('csrf_token', csrfToken);
        if (requirePassword) {
            const passwordInput = document.getElementById('uploadPassword');
            body.append('upload_password', passwordInput ? passwordInput.value : '');
        }

        sendBtn.disabled = true; browseBtn.disabled = true; progressWrap.style.display = 'block'; progressBar.style.width = '0%';
        setMessage('Enviando arquivos...', 'success');
        const xhr = new XMLHttpRequest();
        xhr.open('POST', 'upload.php', true);
        xhr.upload.addEventListener('progress', event => {
            if (event.lengthComputable) progressBar.style.width = Math.round((event.loaded / event.total) * 100) + '%';
        });
        xhr.onload = async () => {
            let result;
            try { result = JSON.parse(xhr.responseText); } catch (error) { result = null; }
            progressWrap.style.display = 'none'; browseBtn.disabled = false; sendBtn.disabled = false;
            if (xhr.status >= 200 && xhr.status < 300 && result && result.success) {
                setMessage(result.message || 'Envio concluído.', 'success');
                musicFiles.value = ''; updateSelectedFiles();
                if (result.message) setMessage(result.message, 'success');
                await loadSongs();
            } else {
                const message = result && result.message ? result.message : 'Não foi possível concluir o envio. Verifique os limites da hospedagem.';
                setMessage(message, 'error');
            }
        };
        xhr.onerror = () => { progressWrap.style.display = 'none'; browseBtn.disabled = false; sendBtn.disabled = false; setMessage('Falha de conexão durante o envio. Tente novamente.', 'error'); };
        xhr.send(body);
    });

    loadSongs();
})();
</script>
</body>
</html>
