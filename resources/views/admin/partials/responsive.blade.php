<style>
    .table-scroll:focus-visible {
        outline: 2px solid var(--teal);
        outline-offset: -2px;
    }

    @media (max-width: 980px) {
        .app { flex-direction: column; }
        .sidebar {
            position: sticky;
            top: 0;
            left: 0;
            width: 100%;
            height: auto;
            z-index: 40;
            flex-direction: row;
            align-items: center;
            gap: 10px;
            padding: 8px 12px;
            overflow: visible;
            box-shadow: none;
            transition: none;
        }
        .sidebar .brand { padding: 0; margin: 0; border: none; flex-shrink: 0; }
        .sidebar .brand .name, .sidebar .nav-section, .sidebar .sidebar-foot { display: none; }
        .sidebar .nav {
            flex: 1;
            flex-direction: row;
            min-width: 0;
            gap: 4px;
            padding: 2px;
            overflow-x: auto;
            scrollbar-width: thin;
        }
        .sidebar .nav-item { flex-shrink: 0; white-space: nowrap; min-height: 44px; padding: 8px 11px; font-size: 13px; }
        .sidebar .nav-item.active::before { display: none; }
        .topbar { position: static; flex-wrap: wrap; }
        .table-scroll { scrollbar-width: thin; }
        .table-scroll::-webkit-scrollbar { display: block; height: 8px; }
        .table-scroll td.actions-cell, .table-scroll thead th:last-child { box-shadow: -1px 0 0 var(--line); }
    }

    @media (max-width: 600px) {
        .topbar { padding: 10px 14px; gap: 10px; }
        .topbar .crumb > :not(.cur) { display: none; }
        .topbar-right { gap: 8px; min-width: 0; flex: 1; justify-content: flex-end; flex-wrap: wrap; }
        .topbar .search { min-width: 0; flex: 1 1 120px; }
        .topbar .search input { width: 100%; min-width: 0; }
        .content { padding-inline: 14px; }
        .page-head { flex-wrap: wrap; gap: 12px; }
        .page-head .titles { flex-basis: 100%; }
        .page-head h1 { font-size: 22px; }
        .filters .field { flex: 1 1 100%; min-width: 0; }
        .filters input, .filters select { width: 100%; min-width: 0; }
        .tabs, .pager .pages, .pager .pgs, .modal-foot { flex-wrap: wrap; }
        .table-scroll td.actions-cell, .table-scroll thead th:last-child {
            position: static;
            white-space: nowrap;
            box-shadow: none;
        }
        .overlay { padding: 8px; }
        .overlay .modal { display: flex; flex-direction: column; max-height: calc(100dvh - 16px); }
        .modal-head, .modal-foot { flex-shrink: 0; padding: 12px; }
        .modal-body { min-height: 0; max-height: none; padding: 12px; }
        .inbox, .inbox .pane { min-width: 0; }
        .pane.thread { min-height: 0; }
        .thread-head, .thread-head .acts { flex-wrap: wrap; }
        .thread-head .who { flex-basis: 100%; }
        .thread-scroll { max-height: 55dvh; }
        .composer textarea { min-width: 0; font-size: 16px; }
        .thread-head .subj, .thread-scroll, .modal-body { overflow-wrap: anywhere; }
    }
</style>
