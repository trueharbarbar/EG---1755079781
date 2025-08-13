// Ensure DOM is fully loaded before executing scripts
document.addEventListener('DOMContentLoaded', function() {
    // Bootstrap Tabs Initialization for Features Section
    // Select all tab buttons
    var triggerTabList = [].slice.call(document.querySelectorAll('#featureTabs button'));
    if (triggerTabList.length > 0) {
        triggerTabList.forEach(function(triggerEl) {
            var tabTrigger = new bootstrap.Tab(triggerEl);

            triggerEl.addEventListener('click', function(event) {
                event.preventDefault(); // Prevent default anchor behavior
                tabTrigger.show(); // Show the tab
            });
        });
    }

    // FAQ Section Logic
    var faqFilterRadios = document.querySelectorAll('.faq-filter-radio');
    var faqItems = document.querySelectorAll('.faq-item');

    if (faqFilterRadios.length > 0 && faqItems.length > 0) {
        faqFilterRadios.forEach(function(radio) {
            radio.addEventListener('change', function() {
                var selectedCategory = this.value;
                faqItems.forEach(function(item) {
                    // Check if item has the class corresponding to the selected category
                    if (item.classList.contains(selectedCategory + '-faq')) {
                        item.classList.remove('d-none');
                    } else {
                        item.classList.add('d-none');
                        // Collapse any open accordion item that is hidden
                        var collapseElement = item.querySelector('.accordion-collapse');
                        if (collapseElement && collapseElement.classList.contains('show')) {
                            var bsCollapse = new bootstrap.Collapse(collapseElement, {
                                toggle: false
                            });
                            bsCollapse.hide();
                        }
                    }
                });
            });
        });
    }

    // Form Validation for Contact Form
    var form = document.getElementById('developmentRequestForm');
    if (form) {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }

            // Custom validation for email
            var emailInput = document.getElementById('email');
            if (emailInput) {
                var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailPattern.test(emailInput.value)) {
                    emailInput.classList.add('is-invalid');
                } else {
                    emailInput.classList.remove('is-invalid');
                }
            }

            // Custom validation for phone (optional, but if entered, validate format)
            var phoneInput = document.getElementById('phone');
            if (phoneInput && phoneInput.value !== '') {
                // Simple regex for phone numbers, allowing + and digits
                var phonePattern = /^\+?[0-9\s-()]+$/;
                if (!phonePattern.test(phoneInput.value)) {
                    phoneInput.classList.add('is-invalid');
                } else {
                    phoneInput.classList.remove('is-invalid');
                }
            }

            form.classList.add('was-validated');
        }, false);
    }

    // Cookie Consent Modal Logic
    var cookieConsentModal = document.getElementById('cookieConsentModal');
    if (cookieConsentModal) {
        var bsCookieConsentModal = new bootstrap.Modal(cookieConsentModal);
        var acceptAllBtn = document.getElementById('acceptAllCookiesBtn');
        var rejectBtn = document.getElementById('rejectCookiesBtn');
        var customizeBtn = document.getElementById('customizeCookiesBtn');
        var saveCustomBtn = document.getElementById('saveCustomCookiesBtn');
        var cookieCategories = document.getElementById('cookieCategories'); // Not directly used for visibility, but good to have reference
        var analyticsCookies = document.getElementById('analyticsCookies');
        var marketingCookies = document.getElementById('marketingCookies');

        // Check if consent has been given previously
        var consent = localStorage.getItem('cookieConsent');

        if (!consent) {
            bsCookieConsentModal.show();
            // Initially hide customize save button
            if (saveCustomBtn) saveCustomBtn.classList.add('d-none');
            if (acceptAllBtn) acceptAllBtn.classList.remove('d-none');
            if (rejectBtn) rejectBtn.classList.remove('d-none');
            if (customizeBtn) customizeBtn.classList.remove('d-none');
        } else {
            // If consent exists, apply saved preferences (optional, but good practice)
            var preferences = JSON.parse(consent);
            if (analyticsCookies) analyticsCookies.checked = preferences.analytics;
            if (marketingCookies) marketingCookies.checked = preferences.marketing;
        }

        // Function to save consent preferences
        function saveConsent(analytics, marketing) {
            var preferences = {
                mandatory: true,
                analytics: analytics,
                marketing: marketing,
                timestamp: new Date().toISOString()
            };
            localStorage.setItem('cookieConsent', JSON.stringify(preferences));
        }

        // Event Listeners for buttons
        if (acceptAllBtn) {
            acceptAllBtn.addEventListener('click', function() {
                if (analyticsCookies) analyticsCookies.checked = true;
                if (marketingCookies) marketingCookies.checked = true;
                saveConsent(true, true);
                bsCookieConsentModal.hide();
            });
        }

        if (rejectBtn) {
            rejectBtn.addEventListener('click', function() {
                if (analyticsCookies) analyticsCookies.checked = false;
                if (marketingCookies) marketingCookies.checked = false;
                saveConsent(false, false);
                bsCookieConsentModal.hide();
            });
        }

        if (customizeBtn) {
            customizeBtn.addEventListener('click', function() {
                // Show categories and save button, hide others
                if (acceptAllBtn) acceptAllBtn.classList.add('d-none');
                if (rejectBtn) rejectBtn.classList.add('d-none');
                if (customizeBtn) customizeBtn.classList.add('d-none');
                if (saveCustomBtn) saveCustomBtn.classList.remove('d-none');
                // No need to hide/show cookieCategories as it's always visible in this modal design
            });
        }

        if (saveCustomBtn) {
            saveCustomBtn.addEventListener('click', function() {
                var analyticsEnabled = analyticsCookies ? analyticsCookies.checked : false;
                var marketingEnabled = marketingCookies ? marketingCookies.checked : false;
                saveConsent(analyticsEnabled, marketingEnabled);
                bsCookieConsentModal.hide();
            });
        }
    }
});