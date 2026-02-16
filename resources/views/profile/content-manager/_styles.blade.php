<style>
    :root {
        --primary: #2c3e50;
        --secondary: #3498db;
        --success: #27ae60;
        --accent: #e74c3c;
        --dark: #2c3e50;
        --light-bg: #f8f9fa;
    }

    body { font-family: 'Montserrat', sans-serif; background-color: var(--light-bg); }

    .stat-card { transition: transform 0.3s; border: none; box-shadow: 0 2px 15px rgba(0,0,0,0.08); border-radius: 12px; }
    .stat-card:hover { transform: translateY(-5px); }
    .stat-card .card-icon {
        width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center;
        font-size: 1.5rem; background: rgba(52, 152, 219, 0.1); color: var(--secondary);
    }

    .card { border: none; box-shadow: 0 2px 15px rgba(0,0,0,0.08); border-radius: 12px; }
    .card-header { background: white; border-bottom: 1px solid #e9ecef; padding: 1.25rem; }
    .card-title { font-weight: 600; color: var(--dark); margin-bottom: 0; }
    .btn { font-weight: 500; border-radius: 8px; padding: 8px 16px; }
    .btn-primary { background: var(--secondary); border-color: var(--secondary); }
    .btn-success { background: var(--success); border-color: var(--success); }
    .table th { font-weight: 600; color: var(--dark); border-bottom: 2px solid #dee2e6; }
    .status-badge { font-size: 0.75rem; padding: 6px 12px; font-weight: 500; min-width: 120px; text-align: center; }

    .content-card { transition: transform 0.3s; border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.08); border-radius: 12px; margin-bottom: 20px; }
    .content-card:hover { transform: translateY(-5px); }
    .image-preview { width: 100%; height: 200px; border-radius: 8px; overflow: hidden; margin-bottom: 15px; }
    .image-preview img { width: 100%; height: 100%; object-fit: cover; }

    .upload-preview { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 15px; }
    .upload-item { position: relative; width: 120px; height: 120px; border-radius: 8px; overflow: hidden; border: 1px solid #e9ecef; }
    .upload-item img { width: 100%; height: 100%; object-fit: cover; }
    .upload-item .remove-btn { position: absolute; top: 5px; right: 5px; background: rgba(0,0,0,0.5); color: white; border: none; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; cursor: pointer; }

    .advantage-item { background: #f8f9fa; border-radius: 8px; padding: 20px; margin-bottom: 15px; border: 1px solid #e9ecef; display: flex; align-items: center; }
    .advantage-icon { width: 60px; height: 60px; border-radius: 8px; background: var(--secondary); color: white; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-right: 15px; flex-shrink: 0; }
    .advantage-content { flex: 1; }
    .advantage-actions { display: flex; gap: 10px; }

    .modal-content { border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.15); }
    .modal-header, .modal-footer { border-color: #e9ecef; padding: 1.25rem; }
    .modal-header { border-bottom: 1px solid; }
    .modal-footer { border-top: 1px solid; }
    .form-control { border-radius: 8px; border: 1px solid #e9ecef; padding: 10px 15px; }
    .form-label { font-weight: 500; color: var(--dark); margin-bottom: 8px; }

    .breadcrumb { background-color: transparent; padding: 0.75rem 0; margin-bottom: 1rem; }
    .breadcrumb-item a { color: var(--secondary); text-decoration: none; }
    .breadcrumb-item.active { color: var(--dark); }

    .nav-tabs .nav-link { border: none; color: var(--dark); font-weight: 500; padding: 10px 20px; }
    .nav-tabs .nav-link.active { border-bottom: 2px solid var(--secondary); color: var(--secondary); background: transparent; }

    .review-item { background: #f8f9fa; border-radius: 8px; padding: 15px; margin-bottom: 12px; border: 1px solid #e9ecef; }
    .review-header { display: flex; justify-content: space-between; margin-bottom: 8px; }
    .review-author { font-weight: 600; color: var(--dark); }
    .review-date { color: #6c757d; font-size: 0.85rem; }
    .review-text { margin-bottom: 10px; }
    .review-rating { color: #ffc107; margin-bottom: 10px; }

    .contact-map { height: 300px; background: #e9ecef; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #6c757d; margin-bottom: 20px; }
    .service-card { transition: transform 0.3s; border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.08); border-radius: 12px; margin-bottom: 20px; }
    .service-card:hover { transform: translateY(-5px); }

    .avatar-preview { width: 120px; height: 120px; border-radius: 50%; overflow: hidden; border: 3px solid #e9ecef; position: relative; }
    .avatar-preview img { width: 100%; height: 100%; object-fit: cover; }
    .avatar-edit { position: absolute; bottom: 0; right: 0; background: rgba(0,0,0,0.5); color: white; border-radius: 50%; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; cursor: pointer; }

    @media (max-width: 768px) {
        .stat-card .card-icon { width: 50px; height: 50px; font-size: 1.3rem; }
        .upload-item { width: 100px; height: 100px; }
        .advantage-item { flex-direction: column; align-items: flex-start; }
        .advantage-icon { margin-right: 0; margin-bottom: 15px; }
        .advantage-actions { width: 100%; justify-content: flex-end; margin-top: 15px; }
    }
</style>
