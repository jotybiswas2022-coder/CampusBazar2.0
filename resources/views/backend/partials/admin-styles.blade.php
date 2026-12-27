<style>
    /* ========== Campus Bazar admin UI ========== */
    .ad-page { padding: 1.75rem; color: #e2e8f0; font-family: 'Inter', sans-serif; }
    .ad-head {
        display: flex; align-items: flex-end; justify-content: space-between;
        gap: 1rem; flex-wrap: wrap; margin-bottom: 1.5rem;
    }
    .ad-title { font-size: 1.5rem; font-weight: 800; color: #f8fafc; margin: 0; letter-spacing: -0.02em; }
    .ad-sub { color: #94a3b8; font-size: 0.85rem; margin: 0.3rem 0 0; }

    .ad-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 1rem; }
    .ad-stat {
        background: linear-gradient(160deg, #16213c, #111a2e);
        border: 1px solid rgba(255,255,255,0.07);
        border-radius: 14px; padding: 1.1rem 1.2rem;
    }
    .ad-stat-label {
        font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.08em;
        color: #94a3b8; font-weight: 700; margin-bottom: 0.4rem;
    }
    .ad-stat-value { font-size: 1.55rem; font-weight: 800; color: #f8fafc; line-height: 1.1; }
    .ad-stat-note { font-size: 0.75rem; color: #64748b; margin-top: 0.3rem; }
    .ad-stat i { color: #2DD4BF; }

    .ad-card {
        background: #111a2e;
        border: 1px solid rgba(255,255,255,0.07);
        border-radius: 14px; padding: 1.25rem;
        margin-bottom: 1.25rem;
    }
    .ad-card-head {
        display: flex; align-items: center; justify-content: space-between;
        gap: 1rem; margin-bottom: 1rem; flex-wrap: wrap;
    }
    .ad-card-title { font-size: 0.95rem; font-weight: 700; color: #f1f5f9; margin: 0; }
    .ad-card-sub { font-size: 0.78rem; color: #94a3b8; margin: 0.15rem 0 0; }

    .ad-table { width: 100%; border-collapse: collapse; font-size: 0.84rem; }
    .ad-table th {
        text-align: left; font-size: 0.7rem; letter-spacing: 0.07em; text-transform: uppercase;
        color: #94a3b8; font-weight: 700; padding: 0.65rem 0.7rem;
        border-bottom: 1px solid rgba(255,255,255,0.08); white-space: nowrap;
    }
    .ad-table td {
        padding: 0.7rem; border-bottom: 1px solid rgba(255,255,255,0.05);
        color: #cbd5e1; vertical-align: middle;
    }
    .ad-table tr:last-child td { border-bottom: 0; }
    .ad-table a { color: #5EEAD4; text-decoration: none; }
    .ad-table a:hover { text-decoration: underline; }
    .ad-table-wrap { overflow-x: auto; }

    .ad-btn {
        display: inline-flex; align-items: center; gap: 0.4rem;
        padding: 0.5rem 0.9rem; border-radius: 9px; font-size: 0.8rem; font-weight: 600;
        border: 1px solid rgba(255,255,255,0.12); background: rgba(255,255,255,0.04);
        color: #e2e8f0; cursor: pointer; text-decoration: none; transition: all 0.15s ease;
    }
    .ad-btn:hover { background: rgba(15,118,110,0.16); border-color: rgba(96,165,250,0.5); color: #CCFBF1; }
    .ad-btn-primary {
        background: linear-gradient(135deg, #0F766E, #0D5F5A); border-color: transparent; color: #fff;
    }
    .ad-btn-primary:hover { color: #fff; filter: brightness(1.1); }
    .ad-btn-danger { color: #fca5a5; border-color: rgba(248,113,113,0.35); background: rgba(248,113,113,0.08); }
    .ad-btn-danger:hover { background: rgba(248,113,113,0.18); color: #fecaca; }
    .ad-btn-sm { padding: 0.32rem 0.6rem; font-size: 0.72rem; border-radius: 7px; }

    .ad-pill {
        display: inline-block; font-size: 0.7rem; font-weight: 700;
        padding: 0.2rem 0.55rem; border-radius: 999px;
        background: rgba(148,163,184,0.15); color: #cbd5e1; text-transform: capitalize;
    }
    .ad-pill-pending { background: rgba(251,191,36,0.15); color: #F59E0B; }
    .ad-pill-active, .ad-pill-delivered { background: rgba(34,197,94,0.15); color: #4ade80; }
    .ad-pill-confirmed { background: rgba(59,130,246,0.18); color: #5EEAD4; }
    .ad-pill-shipped { background: rgba(99,102,241,0.18); color: #a5b4fc; }
    .ad-pill-cancelled { background: rgba(239,68,68,0.15); color: #f87171; }
    .ad-pill-inactive, .ad-pill-sold { background: rgba(148,163,184,0.15); color: #94a3b8; }

    .ad-input, .ad-select, .ad-textarea {
        width: 100%; background: rgba(15,23,42,0.8);
        border: 1px solid rgba(255,255,255,0.12); border-radius: 9px;
        padding: 0.5rem 0.7rem; color: #e2e8f0; font-size: 0.84rem; font-family: inherit;
    }
    .ad-input:focus, .ad-select:focus, .ad-textarea:focus {
        outline: none; border-color: #14B8A6; box-shadow: 0 0 0 3px rgba(59,130,246,0.15);
    }
    .ad-label { display: block; font-size: 0.76rem; font-weight: 600; color: #94a3b8; margin-bottom: 0.3rem; }

    .ad-flash {
        display: flex; align-items: center; gap: 0.5rem;
        padding: 0.7rem 0.95rem; border-radius: 10px; font-size: 0.83rem; margin-bottom: 1rem;
    }
    .ad-flash-success { background: rgba(34,197,94,0.12); border: 1px solid rgba(34,197,94,0.3); color: #86efac; }
    .ad-flash-error { background: rgba(239,68,68,0.12); border: 1px solid rgba(239,68,68,0.3); color: #fca5a5; }

    .ad-empty { text-align: center; padding: 2.5rem 1rem; color: #94a3b8; }
    .ad-empty i { font-size: 2rem; display: block; margin-bottom: 0.5rem; color: #475569; }

    .ad-avatar {
        width: 32px; height: 32px; border-radius: 50%;
        display: inline-grid; place-items: center;
        background: linear-gradient(135deg, #0F766E, #0D5F5A);
        color: #fff; font-size: 0.72rem; font-weight: 700; flex-shrink: 0;
    }
    .ad-chat-list { display: grid; gap: 0.5rem; }
    .ad-chat-row {
        display: flex; align-items: center; gap: 0.65rem;
        padding: 0.75rem 0.85rem; border-radius: 10px;
        border: 1px solid rgba(255,255,255,0.07);
        background: rgba(255,255,255,0.02);
        text-decoration: none; color: inherit;
    }
    .ad-chat-row:hover { border-color: rgba(96,165,250,0.4); background: rgba(15,118,110,0.08); }

    @media (max-width: 767.98px) {
        .ad-page { padding: 1rem; }
        .ad-title { font-size: 1.2rem; }
        .ad-head { flex-direction: column; align-items: flex-start; gap: 0.75rem; }
        .ad-card { padding: 1rem; border-radius: 12px; }
        .ad-card-head { flex-direction: column; align-items: flex-start; gap: 0.5rem; }
        .ad-table { font-size: 0.78rem; }
        .ad-table th, .ad-table td { padding: 0.55rem 0.5rem; }
        .ad-grid { grid-template-columns: 1fr; gap: 0.75rem; }
        .ad-btn { font-size: 0.78rem; }
    }
    @media (max-width: 480px) {
        .ad-page { padding: 0.75rem; }
        .ad-stat-value { font-size: 1.3rem; }
    }
</style>
