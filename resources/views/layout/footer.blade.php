<footer class="footer-crm">
    <div class="container-fluid">
        <div class="row">
            
        
            <div class="col-sm-6 text-center footer-copy">
                <span class="text-muted">
                    © {{ date('Y') }} <span class="text-dark fw-bold">ProjexaCon</span>. All rights reserved.
                </span>
            </div>


            <div class="col-sm-6 text-center footer-links">
                <a href="#" class="text-muted hover-link">Privacy Policy</a>
                <a href="#" class="text-muted hover-link">Terms of Service</a>
                <a href="#" class="text-muted hover-link">Support</a>
            </div>

        </div>
    </div>
</footer>

<style>
    .footer-crm {
        background: #f8f9fa;
        border-top: 1px solid #e5e7eb;
        padding: 18px 0;
        margin-top: 20px;
    }
    .footer-copy {
        margin-bottom: 8px;
    }
    .footer-links a {
        display: inline-block;
        margin-left: 15px;
        text-decoration: none;
    }
    .footer-links a:first-child {
        margin-left: 0;
    }
    .hover-link:hover {
        color: #337ab7 !important;
        text-decoration: underline;
    }
    @media (min-width: 768px) {
        .footer-copy {
            margin-bottom: 0;
            text-align: left;
        }
        .footer-links {
            text-align: right;
        }
    }
    @media (max-width: 767px) {
        .footer-links a {
            margin: 0 8px 6px;
        }
    }
</style>
