@if(!isset($hideFooter) || !$hideFooter)
<footer class="bg-dark text-white py-3 border-top">
    <div class="container-fluid px-3 px-md-4">
        <div class="row align-items-center justify-content-between text-center text-md-start">
            <div class="col-12 col-md-6 mb-3 mb-md-0">
                <p class="mb-0" style="font-size: 0.85rem;">
                    {{ __('حقوق الطبع والنشر') }} &copy; {{ date('Y') }}
                    <a href="https://www.2metech.net" target="_blank" rel="noopener noreferrer" 
                       class="text-white text-decoration-none fw-bold hover-opacity">
                        <strong>2me Tec</strong>
                    </a>
                    . {{ __('جميع الحقوق محفوظة') }}
                </p>
            </div>
            <div class="col-12 col-md-6 text-center text-md-end">
                <span class="me-2 d-block d-md-inline mb-2 mb-md-0" style="font-size: 0.85rem;">{{ __('تابعنا على') }}</span>
                <div class="d-inline-block">
                    <a href="https://www.facebook.com/profile.php?id=61573099116284" class="text-white me-2" target="_blank" aria-label="Facebook">
                        <i class="fab fa-facebook fa-lg"></i>
                    </a>
                    <a href="#" class="text-white me-2" target="_blank" aria-label="Twitter">
                        <i class="fab fa-twitter fa-lg"></i>
                    </a>
                    <a href="#" class="text-white me-2" target="_blank" aria-label="Instagram">
                        <i class="fab fa-instagram fa-lg"></i>
                    </a>
                    <a href="#" class="text-white" target="_blank" aria-label="LinkedIn">
                        <i class="fab fa-linkedin fa-lg"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
    .hover-opacity:hover {
        opacity: 0.8;
        transition: opacity 0.2s;
        text-decoration: underline !important;
    }
    @media (max-width: 767.98px) {
        footer .container-fluid {
            padding-left: 15px;
            padding-right: 15px;
        }
        footer .row > div {
            text-align: center !important;
        }
        footer .d-inline-block {
            margin-top: 5px;
        }
    }
</style>

<script>
    // كود إدارة الروابط الموجود (يمكن تركه كما هو)
    document.addEventListener("DOMContentLoaded", function () {
        let links = document.querySelectorAll('.nav-link');
        let currentLang = document.documentElement.lang;
        links.forEach(link => {
            let href = link.getAttribute("href");
            if (href && href.includes("MainDashboard")) {
                let newHref = href.replace(/lang=\w+/, "lang=" + currentLang);
                link.setAttribute("href", newHref);
            }
        });
    });
</script>
@endif