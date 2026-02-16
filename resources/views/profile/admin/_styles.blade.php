<style>
    :root {
        --primary: #2c3e50;
        --secondary: #3498db;
        --success: #27ae60;
        --warning: #f39c12;
        --danger: #e74c3c;
        --dark: #2c3e50;
        --light-bg: #f8f9fa;
    }
    body { font-family: 'Montserrat', sans-serif; background-color: var(--light-bg); }
    .sidebar { background: var(--primary); min-height: 100vh; transition: all 0.3s; }
    .sidebar .nav-link {
        color: rgba(255,255,255,0.8); padding: 12px 20px; border-left: 3px solid transparent;
        font-weight: 500; display: flex; align-items: center;
    }
    .sidebar .nav-link:hover, .sidebar .nav-link.active {
        color: white; background: rgba(255,255,255,0.1); border-left-color: var(--secondary);
    }
    .sidebar .nav-link i { width: 20px; margin-right: 12px; font-size: 1.1rem; flex-shrink: 0; }
    .sidebar .nav-link-text { flex: 1; min-width: 0; word-wrap: break-word; }
    .user-avatar {
        width: 50px; height: 50px; background: var(--danger); border-radius: 50%;
        display: flex; align-items: center; justify-content: center; font-weight: 600; color: white;
        font-size: 0.9rem; overflow: hidden; position: relative; flex-shrink: 0;
    }
    .user-avatar img { width: 100%; height: 100%; object-fit: cover; }
    .user-info { display: flex; flex-direction: column; }
    .user-name { font-size: 0.9rem; line-height: 1.2; }
    .user-role { font-size: 0.75rem; opacity: 0.8; }
    .stat-card { transition: transform 0.3s; border: none; box-shadow: 0 2px 15px rgba(0,0,0,0.08); border-radius: 12px; }
    .stat-card:hover { transform: translateY(-5px); }
    .stat-card .card-icon {
        width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;
    }
    .stat-card.users .card-icon { background: rgba(52, 152, 219, 0.1); color: var(--secondary); }
    .stat-card.backup .card-icon { background: rgba(39, 174, 96, 0.1); color: var(--success); }
    .stat-card.logs .card-icon { background: rgba(243, 156, 18, 0.1); color: var(--warning); }
    .stat-card.system .card-icon { background: rgba(231, 76, 60, 0.1); color: var(--danger); }
    .status-badge { font-size: 0.75rem; padding: 6px 12px; font-weight: 500; text-align: center; min-width: 100px; }
    .backup-type-badge { font-size: 0.75rem; padding: 6px 12px; font-weight: 500; text-align: center; min-width: 120px; display: inline-block; }
    .table th { font-weight: 600; color: var(--dark); border-bottom: 2px solid #dee2e6; }
    .card { border: none; box-shadow: 0 2px 15px rgba(0,0,0,0.08); border-radius: 12px; }
    .card-header { background: white; border-bottom: 1px solid #e9ecef; padding: 1.25rem; }
    .card-title { font-weight: 600; color: var(--dark); margin-bottom: 0; }
    .btn { font-weight: 500; border-radius: 8px; padding: 8px 16px; }
    .btn-primary { background: var(--secondary); border-color: var(--secondary); }
    .btn-success { background: var(--success); border-color: var(--success); }
    .btn-warning { background: var(--warning); border-color: var(--warning); }
    .btn-danger { background: var(--danger); border-color: var(--danger); }
    .form-control { border-radius: 8px; border: 1px solid #e9ecef; padding: 10px 15px; }
    .form-label { font-weight: 500; color: var(--dark); margin-bottom: 8px; }
    .nav-tabs .nav-link { border: none; color: var(--dark); font-weight: 500; padding: 10px 20px; }
    .nav-tabs .nav-link.active { border-bottom: 2px solid var(--secondary); color: var(--secondary); background: transparent; }
    .modal-content { border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.15); }
    .modal-header, .modal-footer { border-color: #e9ecef; padding: 1.25rem; }
    .modal-header { border-bottom: 1px solid; }
    .modal-footer { border-top: 1px solid; }
    .breadcrumb { background-color: transparent; padding: 0.75rem 0; margin-bottom: 1rem; }
    .breadcrumb-item a { color: var(--secondary); text-decoration: none; }
    .breadcrumb-item.active { color: var(--dark); }
    .log-entry { padding: 12px 0; border-bottom: 1px solid #f0f0f0; }
    .log-entry:last-child { border-bottom: none; }
    .log-level { font-size: 0.75rem; padding: 4px 8px; border-radius: 4px; font-weight: 600; text-align: center; min-width: 110px; display: inline-block; }
    .log-level.info { background: rgba(52, 152, 219, 0.1); color: var(--secondary); }
    .log-level.warning { background: rgba(243, 156, 18, 0.1); color: var(--warning); }
    .log-level.error { background: rgba(231, 76, 60, 0.1); color: var(--danger); }
    .log-level.security { background: rgba(155, 89, 182, 0.1); color: #9b59b6; }
    .backup-item { background: #f8f9fa; border-radius: 8px; padding: 15px; margin-bottom: 12px; border: 1px solid #e9ecef; }
    .specialization-tag { display: inline-block; background: rgba(52, 152, 219, 0.1); color: var(--secondary); padding: 4px 8px; border-radius: 4px; font-size: 0.75rem; margin: 2px; }
    .password-field { font-family: monospace; }
    .system-health { height: 10px; border-radius: 5px; }
    .employee-actions { white-space: nowrap; }
    @media (max-width: 768px) {
        .sidebar { min-height: auto; }
        .stat-card .card-icon { width: 50px; height: 50px; font-size: 1.3rem; }
        .sidebar .nav-link { padding: 10px 15px; }
        .user-info { display: none; }
    }
</style>
