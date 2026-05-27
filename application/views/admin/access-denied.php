<main id="main" class="main">
    <section class="section">
        <div class="na-error-layout">
            <div class="na-error-main">
                <span class="na-error-icon warning"><i class="bi bi-shield-lock"></i></span>
                <h2 class="na-error-title">403 - Access Denied</h2>
                <p class="na-error-text">Sorry, but you don't have permission to access this page. If you believe this is an error, please reach out to the Super Admin.</p>
                <div class="na-error-actions">
                    <a href="tel:+919962210810" class="btn btn-primary"><i class="bi bi-telephone me-1"></i> Call Admin</a>
                </div>
            </div>
            <aside class="na-error-side">
                <h6>Contact Super Admin</h6>
                <div class="na-error-step active"><i class="bi bi-person-badge"></i> <strong>Manobharathi</strong></div>
                <div class="na-error-step"><i class="bi bi-phone"></i> +91 99622 10810</div>

                <p class="mt-3 small text-muted">Request access to proceed to the secure dashboard.</p>
            </aside>
        </div>
    </section>
</main>
<style>
    .na-error-layout {
        display: flex;
        flex-wrap: wrap;
        gap: 2rem;
        max-width: 900px;
        margin: 40px auto;
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        align-items: center;
    }

    .na-error-main {
        flex: 1;
        min-width: 300px;
        text-align: center;
        border-right: 1px solid #eee;
        padding-right: 20px;
    }

    .na-error-icon {
        font-size: 4rem;
        display: block;
        margin-bottom: 1rem;
    }

    .na-error-icon.warning {
        color: #dc3545;
    }

    .na-error-title {
        font-weight: 700;
        color: #333;
        margin-bottom: 10px;
    }

    .na-error-text {
        color: #6c757d;
        margin-bottom: 25px;
    }

    .na-error-actions {
        display: flex;
        gap: 10px;
        justify-content: center;
    }

    .na-error-side {
        flex: 0 0 280px;
        padding-left: 10px;
    }

    .na-error-side h6 {
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 1px;
        color: #999;
        margin-bottom: 15px;
    }

    .na-error-step {
        padding: 12px;
        border-radius: 8px;
        background: #f8f9fa;
        margin-bottom: 10px;
        font-size: 0.95rem;
        color: #444;
    }

    .na-error-step.active {
        border-left: 4px solid #0d6efd;
        background: #e7f1ff;
    }

    .na-error-step i {
        margin-right: 10px;
        color: #0d6efd;
    }

    .na-error-social a {
        font-size: 1.2rem;
        margin-right: 15px;
        color: #adb5bd;
        transition: color 0.2s;
    }

    .na-error-social a:hover {
        color: #0d6efd;
    }

    @media (max-width: 768px) {
        .na-error-main {
            border-right: none;
            border-bottom: 1px solid #eee;
            padding-right: 0;
            padding-bottom: 30px;
        }

        .na-error-side {
            flex: 1 1 100%;
            padding-left: 0;
            text-align: center;
        }

        .na-error-actions {
            flex-direction: column;
        }
    }
</style>