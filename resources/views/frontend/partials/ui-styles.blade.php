<style>
    /* ============ Shared shop UI (Campus Bazar) ============ */
    .cb-page {
        --cb-ink: #0B1220;
        --cb-text: #1E293B;
        --cb-muted: #64748B;
        --cb-line: #E2E8F0;
        --cb-primary: #0F766E;
        --cb-primary-dark: #0D5F5A;
        --cb-green: #16A34A;
        font-family: 'Inter', sans-serif;
        color: var(--cb-text);
        background: #F8FAFC;
        padding: 2.25rem 0 4rem;
        min-height: 60vh;
    }
    .cb-page h1, .cb-page h2, .cb-page h3, .cb-page h4, .cb-page h5 {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        color: var(--cb-ink);
        letter-spacing: -0.02em;
    }
    .cb-page a { color: var(--cb-primary); }

    .cb-crumb {
        display: flex;
        flex-wrap: wrap;
        gap: 0.4rem;
        align-items: center;
        font-size: 0.78rem;
        color: var(--cb-muted);
        margin-bottom: 0.6rem;
    }
    .cb-crumb a { color: var(--cb-muted); text-decoration: none; }
    .cb-crumb a:hover { color: var(--cb-primary); }

    .cb-page-title {
        font-size: clamp(1.5rem, 2.6vw, 2rem);
        font-weight: 800;
        margin: 0;
    }
    .cb-page-sub {
        color: var(--cb-muted);
        font-size: 0.92rem;
        margin: 0.4rem 0 0;
    }
    .cb-page-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
        margin-bottom: 1.5rem;
    }

    .cb-panel {
        background: #fff;
        border: 1px solid var(--cb-line);
        border-radius: 16px;
        padding: 1.5rem;
    }
    .cb-panel-title {
        font-size: 1rem;
        font-weight: 700;
        margin: 0 0 1rem;
        color: var(--cb-ink);
    }

    /* Buttons */
    .cb-btn,
    .cb-page .cb-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        padding: 0.65rem 1.15rem;
        border-radius: 11px;
        font-weight: 600;
        font-size: 0.87rem;
        text-decoration: none;
        border: 0;
        cursor: pointer;
        transition: transform 0.15s ease, filter 0.15s ease, background 0.15s ease;
    }
    .cb-btn:hover { transform: translateY(-1px); }
    .cb-btn-primary {
        background: linear-gradient(135deg, var(--cb-primary), var(--cb-primary-dark));
        color: #fff;
    }
    .cb-btn-primary:hover { color: #fff; filter: brightness(1.07); }
    .cb-btn-dark {
        background: #0B1220;
        color: #fff;
    }
    .cb-btn-dark:hover { color: #fff; background: #1E293B; }
    .cb-btn-soft {
        background: #F0FDFA;
        color: var(--cb-primary-dark);
    }
    .cb-btn-soft:hover { background: #CCFBF1; }
    .cb-btn-line {
        background: #fff;
        color: var(--cb-ink);
        border: 1px solid var(--cb-line);
    }
    .cb-btn-line:hover { border-color: #99F6E4; color: var(--cb-primary); }
    .cb-btn-danger {
        background: #FEF2F2;
        color: #B91C1C;
    }
    .cb-btn-danger:hover { background: #FEE2E2; }
    .cb-btn-amber {
        background: #F59E0B;
        color: #1E293B;
    }
    .cb-btn-sm {
        padding: 0.42rem 0.8rem;
        font-size: 0.78rem;
        border-radius: 9px;
    }

    /* Alerts */
    .cb-alert {
        display: flex;
        align-items: flex-start;
        gap: 0.6rem;
        border-radius: 12px;
        padding: 0.85rem 1rem;
        font-size: 0.87rem;
        margin-bottom: 1.25rem;
        border: 1px solid transparent;
    }
    .cb-alert-success { background: #ECFDF5; border-color: #A7F3D0; color: #065F46; }
    .cb-alert-error { background: #FEF2F2; border-color: #FECACA; color: #991B1B; }

    /* Forms */
    .cb-field { margin-bottom: 1rem; }
    .cb-field label {
        display: block;
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--cb-ink);
        margin-bottom: 0.35rem;
    }
    .cb-page .cb-field input,
    .cb-page .cb-field select,
    .cb-page .cb-field textarea {
        width: 100%;
        border: 1px solid var(--cb-line);
        border-radius: 10px;
        padding: 0.62rem 0.8rem;
        font-size: 0.9rem;
        color: var(--cb-text);
        background: #fff;
        font-family: inherit;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .cb-page .cb-field input:focus,
    .cb-page .cb-field select:focus,
    .cb-page .cb-field textarea:focus {
        outline: none;
        border-color: #5EEAD4;
        box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.12);
    }
    .cb-page .cb-field textarea { resize: vertical; min-height: 100px; }
    .cb-error {
        font-size: 0.76rem;
        color: #B91C1C;
        margin-top: 0.3rem;
    }

    /* Tables */
    .cb-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.86rem;
    }
    .cb-table th {
        text-align: left;
        font-size: 0.72rem;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: var(--cb-muted);
        font-weight: 700;
        padding: 0.7rem 0.75rem;
        border-bottom: 1px solid var(--cb-line);
        white-space: nowrap;
    }
    .cb-table td {
        padding: 0.8rem 0.75rem;
        border-bottom: 1px solid #F1F5F9;
        vertical-align: middle;
        color: var(--cb-text);
    }
    .cb-table tr:last-child td { border-bottom: 0; }
    .cb-table-wrap {
        overflow-x: auto;
        background: #fff;
        border: 1px solid var(--cb-line);
        border-radius: 16px;
    }
    .cb-table-wrap .cb-table th:first-child,
    .cb-table-wrap .cb-table td:first-child { padding-left: 1.25rem; }
    .cb-table-wrap .cb-table th:last-child,
    .cb-table-wrap .cb-table td:last-child { padding-right: 1.25rem; }

    /* Status pills */
    .cb-pill {
        display: inline-block;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 0.25rem 0.6rem;
        border-radius: 999px;
        background: #F1F5F9;
        color: #475569;
        text-transform: capitalize;
    }
    .cb-pill-pending { background: #FEF3C7; color: #92400E; }
    .cb-pill-active { background: #DCFCE7; color: #15803D; }
    .cb-pill-confirmed { background: #CCFBF1; color: #0F766E; }
    .cb-pill-shipped { background: #E0E7FF; color: #4338CA; }
    .cb-pill-delivered { background: #DCFCE7; color: #15803D; }
    .cb-pill-cancelled { background: #FEE2E2; color: #B91C1C; }
    .cb-pill-inactive, .cb-pill-sold { background: #E2E8F0; color: #475569; }

    /* Empty state */
    .cb-empty {
        text-align: center;
        background: #fff;
        border: 1px dashed var(--cb-line);
        border-radius: 16px;
        padding: 3rem 1.5rem;
    }
    .cb-empty i {
        font-size: 2rem;
        color: #94A3B8;
        display: block;
        margin-bottom: 0.6rem;
    }
    .cb-empty h3 { font-size: 1.05rem; margin: 0 0 0.35rem; }
    .cb-empty p { font-size: 0.88rem; color: var(--cb-muted); margin-bottom: 1rem; }

    /* Product grid card (reused on shop pages) */
    .cb-card-grid { display: grid; gap: 1rem; }
    .cb-item {
        display: flex;
        flex-direction: column;
        background: #fff;
        border: 1px solid var(--cb-line);
        border-radius: 16px;
        overflow: hidden;
        height: 100%;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        text-decoration: none;
    }
    .cb-item:hover { transform: translateY(-4px); box-shadow: 0 16px 34px rgba(15, 23, 42, 0.09); }
    .cb-item-media {
        aspect-ratio: 4 / 3;
        display: grid;
        place-items: center;
        background: linear-gradient(140deg, #F0FDFA, #CCFBF1);
        color: #0F766E;
        font-size: 2.6rem;
        position: relative;
        overflow: hidden;
    }
    .cb-item-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .cb-item-media     .cb-item-badge {
        position: absolute;
        top: 0.6rem;
        left: 0.6rem;
        background: #F59E0B;
        color: #0F172A;
        font-size: 0.64rem;
        font-weight: 700;
        padding: 0.22rem 0.5rem;
        border-radius: 6px;
        text-transform: capitalize;
    }
    .cb-item-body { padding: 0.85rem 1rem 1rem; display: flex; flex-direction: column; flex: 1; }
    .cb-item-cat {
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        color: var(--cb-primary);
        margin-bottom: 0.2rem;
    }
    .cb-item-title {
        font-size: 0.9rem;
        font-weight: 700;
        color: var(--cb-ink);
        line-height: 1.4;
        margin: 0 0 0.45rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .cb-item-price {
        margin-top: auto;
        display: flex;
        align-items: baseline;
        gap: 0.4rem;
    }
    .cb-item-price strong {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 1rem;
        color: var(--cb-ink);
    }
    .cb-item-price s { font-size: 0.74rem; color: #94A3B8; }
    .cb-item-meta {
        font-size: 0.74rem;
        color: var(--cb-muted);
        margin-bottom: 0.5rem;
    }

    /* Pager */
    .cb-page .pagination { gap: 4px; }
    .cb-page .page-link {
        border: 1px solid var(--cb-line);
        border-radius: 9px;
        color: var(--cb-muted);
        font-size: 0.82rem;
        padding: 0.4rem 0.7rem;
        background: #fff;
    }
    .cb-page .page-link:hover { color: var(--cb-primary); border-color: #99F6E4; }
    .cb-page .page-item.active .page-link {
        background: var(--cb-primary);
        border-color: var(--cb-primary);
        color: #fff;
    }
    .cb-page .page-item.disabled .page-link { opacity: 0.45; }

    /* Chat */
    .cb-chat-wrap {
        display: grid;
        grid-template-columns: 320px 1fr;
        gap: 1rem;
        align-items: start;
    }
    .cb-chat-list, .cb-chat-thread {
        background: #fff;
        border: 1px solid var(--cb-line);
        border-radius: 16px;
        overflow: hidden;
    }
    .cb-chat-item {
        display: flex;
        gap: 0.7rem;
        padding: 0.85rem 1rem;
        border-bottom: 1px solid #F1F5F9;
        text-decoration: none;
        color: inherit;
        transition: background 0.15s ease;
    }
    .cb-chat-item:hover { background: #F8FAFC; }
    .cb-chat-item.is-active { background: #F0FDFA; }
    .cb-avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: linear-gradient(135deg, #14B8A6, #0D5F5A);
        color: #fff;
        display: grid;
        place-items: center;
        font-weight: 700;
        font-size: 0.8rem;
        flex-shrink: 0;
    }
    .cb-chat-item strong { font-size: 0.86rem; color: var(--cb-ink); display: block; }
    .cb-chat-item small { font-size: 0.74rem; color: var(--cb-muted); }
    .cb-chat-thread {
        display: flex;
        flex-direction: column;
        min-height: 520px;
    }
    .cb-chat-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 0.9rem 1.1rem;
        border-bottom: 1px solid var(--cb-line);
    }
    .cb-chat-body {
        flex: 1;
        padding: 1.1rem;
        background: #F8FAFC;
        display: flex;
        flex-direction: column;
        gap: 0.55rem;
        max-height: 460px;
        overflow-y: auto;
    }
    .cb-msg {
        max-width: 78%;
        padding: 0.6rem 0.85rem;
        border-radius: 14px;
        font-size: 0.87rem;
        line-height: 1.5;
        background: #fff;
        border: 1px solid var(--cb-line);
        align-self: flex-start;
    }
    .cb-msg-mine {
        align-self: flex-end;
        background: linear-gradient(135deg, #0F766E, #0D5F5A);
        border-color: transparent;
        color: #fff;
    }
    .cb-msg-time {
        display: block;
        font-size: 0.66rem;
        opacity: 0.7;
        margin-top: 0.2rem;
    }
    .cb-chat-form {
        display: flex;
        gap: 0.5rem;
        padding: 0.85rem;
        border-top: 1px solid var(--cb-line);
    }
    .cb-page .cb-chat-form input {
        flex: 1;
        border: 1px solid var(--cb-line);
        border-radius: 10px;
        padding: 0.6rem 0.85rem;
        font-size: 0.88rem;
        outline: none;
    }
    .cb-chat-form input:focus { border-color: #5EEAD4; }

    @media (max-width: 991.98px) {
        .cb-chat-wrap { grid-template-columns: 1fr; }
        .cb-chat-thread { min-height: 420px; }
    }
</style>
