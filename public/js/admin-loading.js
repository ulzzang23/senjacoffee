/**
 * Admin Form Loading and Validation System
 * Provides loading animations and enhanced validation for admin forms
 */

class AdminFormLoader {
    constructor() {
        this.overlay = null;
        this.progressBar = null;
        this.init();
    }

    init() {
        this.createOverlay();
        this.createProgressBar();
        this.bindFormEvents();
        this.enhanceValidation();
    }

    createOverlay() {
        this.overlay = document.createElement('div');
        this.overlay.className = 'form-loading-overlay';
        this.overlay.innerHTML = `
            <div class="loading-content">
                <div class="loading-spinner"></div>
                <div class="loading-spinner-dots">
                    <div class="dot"></div>
                    <div class="dot"></div>
                    <div class="dot"></div>
                </div>
                <p class="loading-text">Processing your request...</p>
            </div>
        `;
        document.body.appendChild(this.overlay);
    }

    createProgressBar() {
        this.progressBar = document.createElement('div');
        this.progressBar.className = 'form-progress';
        document.body.appendChild(this.progressBar);
    }

    bindFormEvents() {
        // Only bind to forms that don't already have custom handlers
        const forms = document.querySelectorAll('form[action*="update"], form[method="POST"]');
        
        forms.forEach(form => {
            // Skip if form already has our custom handler
            if (form.hasAttribute('data-loading-bound')) {
                return;
            }
            
            form.setAttribute('data-loading-bound', 'true');
            
            form.addEventListener('submit', (e) => {
                // Don't interfere if form has custom validation
                if (form.hasAttribute('data-custom-validation')) {
                    return;
                }
                
                e.preventDefault();
                
                if (this.validateForm(form)) {
                    this.showLoading();
                    this.startProgress();
                    this.disableForm(form);
                    
                    // Submit form immediately, don't wait
                    form.submit();
                } else {
                    this.showValidationErrors(form);
                }
            });
        });
    }

    validateForm(form) {
        let isValid = true;
        const requiredFields = form.querySelectorAll('[required]');
        
        requiredFields.forEach(field => {
            const value = field.value.trim();
            const fieldGroup = field.closest('.form-group');
            
            // Remove previous validation classes
            field.classList.remove('is-invalid', 'is-valid');
            
            if (!value) {
                field.classList.add('is-invalid');
                this.showFieldError(field, 'This field is required');
                isValid = false;
            } else if (field.type === 'email' && !this.isValidEmail(value)) {
                field.classList.add('is-invalid');
                this.showFieldError(field, 'Please enter a valid email address');
                isValid = false;
            } else if (field.type === 'url' && !this.isValidUrl(value)) {
                field.classList.add('is-invalid');
                this.showFieldError(field, 'Please enter a valid URL');
                isValid = false;
            } else if (field.type === 'number' && (isNaN(value) || value < 0)) {
                field.classList.add('is-invalid');
                this.showFieldError(field, 'Please enter a valid positive number');
                isValid = false;
            } else {
                field.classList.add('is-valid');
                this.hideFieldError(field);
            }
        });

        return isValid;
    }

    showFieldError(field, message) {
        const existingError = field.parentNode.querySelector('.validation-error');
        if (existingError) {
            existingError.textContent = message;
        } else {
            const errorDiv = document.createElement('div');
            errorDiv.className = 'validation-error text-danger mt-1';
            errorDiv.style.fontSize = '0.875em';
            errorDiv.textContent = message;
            field.parentNode.appendChild(errorDiv);
        }
    }

    hideFieldError(field) {
        const existingError = field.parentNode.querySelector('.validation-error');
        if (existingError) {
            existingError.remove();
        }
    }

    showValidationErrors(form) {
        const firstInvalidField = form.querySelector('.is-invalid');
        if (firstInvalidField) {
            firstInvalidField.focus();
            firstInvalidField.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }

    showLoading(message = 'Processing your request...', spinnerType = 'default') {
        const loadingText = this.overlay.querySelector('.loading-text');
        loadingText.textContent = message;
        
        // Update spinner based on type
        const loadingContent = this.overlay.querySelector('.loading-content');
        let spinnerHTML = '';
        
        switch(spinnerType) {
            case 'pulse':
                spinnerHTML = `
                    <div class="loading-spinner-pulse"></div>
                    <p class="loading-text">${message}</p>
                `;
                break;
            case 'dots':
                spinnerHTML = `
                    <div class="loading-spinner-dots">
                        <div class="dot"></div>
                        <div class="dot"></div>
                        <div class="dot"></div>
                    </div>
                    <p class="loading-text">${message}</p>
                `;
                break;
            default:
                spinnerHTML = `
                    <div class="loading-spinner"></div>
                    <div class="loading-spinner-dots">
                        <div class="dot"></div>
                        <div class="dot"></div>
                        <div class="dot"></div>
                    </div>
                    <p class="loading-text">${message}</p>
                `;
        }
        
        loadingContent.innerHTML = spinnerHTML;
        this.overlay.classList.add('active');
    }

    hideLoading() {
        this.overlay.classList.remove('active');
        this.progressBar.style.width = '0%';
    }

    startProgress() {
        let progress = 0;
        const interval = setInterval(() => {
            progress += Math.random() * 10;
            if (progress > 85) {
                progress = 85;
                clearInterval(interval);
            }
            this.progressBar.style.width = progress + '%';
        }, 100);

        // Complete progress quickly
        setTimeout(() => {
            clearInterval(interval);
            this.progressBar.style.width = '100%';
        }, 800);
    }

    disableForm(form) {
        const submitBtn = form.querySelector('button[type="submit"]');
        const inputs = form.querySelectorAll('input, textarea, select');
        
        if (submitBtn) {
            submitBtn.classList.add('btn-loading');
            submitBtn.disabled = true;
            const btnText = submitBtn.querySelector('.btn-text') || submitBtn;
            if (!submitBtn.querySelector('.btn-text')) {
                submitBtn.innerHTML = `<span class="btn-text">${submitBtn.innerHTML}</span>`;
            }
        }

        inputs.forEach(input => {
            input.disabled = true;
        });
    }

    showSuccess(message = 'Data updated successfully!') {
        this.overlay.innerHTML = `
            <div class="loading-content">
                <svg class="success-checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
                    <circle class="success-checkmark__circle" cx="26" cy="26" r="25" fill="none"/>
                    <path class="success-checkmark__check" fill="none" d="m14.1 27.2l7.1 7.2 16.7-16.8"/>
                </svg>
                <p class="loading-text text-success">${message}</p>
            </div>
        `;
        
        setTimeout(() => {
            this.hideLoading();
        }, 2000);
    }

    showError(message = 'An error occurred. Please try again.') {
        this.overlay.innerHTML = `
            <div class="loading-content">
                <div class="error-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <p class="loading-text text-danger">${message}</p>
                <button class="btn btn-secondary btn-sm mt-2" onclick="adminFormLoader.hideLoading()">
                    Close
                </button>
            </div>
        `;
    }

    enhanceValidation() {
        // Real-time validation
        document.addEventListener('input', (e) => {
            if (e.target.matches('input[required], textarea[required]')) {
                const field = e.target;
                const value = field.value.trim();
                
                field.classList.remove('is-invalid', 'is-valid');
                this.hideFieldError(field);
                
                if (value) {
                    if (field.type === 'email' && !this.isValidEmail(value)) {
                        field.classList.add('is-invalid');
                        this.showFieldError(field, 'Please enter a valid email address');
                    } else if (field.type === 'url' && !this.isValidUrl(value)) {
                        field.classList.add('is-invalid');
                        this.showFieldError(field, 'Please enter a valid URL');
                    } else if (field.type === 'number' && (isNaN(value) || value < 0)) {
                        field.classList.add('is-invalid');
                        this.showFieldError(field, 'Please enter a valid positive number');
                    } else {
                        field.classList.add('is-valid');
                    }
                }
            }
        });

        // Image preview for URL fields
        document.addEventListener('input', (e) => {
            if (e.target.matches('input[type="url"][name*="gambar"], input[type="url"][name*="image"]')) {
                this.handleImagePreview(e.target);
            }
        });
    }

    handleImagePreview(input) {
        const url = input.value.trim();
        let previewContainer = input.parentNode.querySelector('.image-preview');
        
        if (!previewContainer) {
            previewContainer = document.createElement('div');
            previewContainer.className = 'image-preview mt-2';
            input.parentNode.appendChild(previewContainer);
        }

        if (url && this.isValidUrl(url)) {
            previewContainer.innerHTML = `
                <div class="d-flex align-items-center">
                    <div class="spinner-border spinner-border-sm me-2" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <small class="text-muted">Loading image preview...</small>
                </div>
            `;

            const img = new Image();
            img.onload = () => {
                previewContainer.innerHTML = `
                    <img src="${url}" alt="Preview" class="img-thumbnail" 
                         style="width: 150px; height: 150px; object-fit: cover;">
                    <small class="d-block text-success mt-1">
                        <i class="fas fa-check"></i> Image loaded successfully
                    </small>
                `;
            };
            img.onerror = () => {
                previewContainer.innerHTML = `
                    <small class="text-danger">
                        <i class="fas fa-exclamation-triangle"></i> Unable to load image from this URL
                    </small>
                `;
            };
            img.src = url;
        } else {
            previewContainer.innerHTML = '';
        }
    }

    isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    isValidUrl(url) {
        try {
            new URL(url);
            return true;
        } catch {
            return false;
        }
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.adminFormLoader = new AdminFormLoader();
});

// Handle form submission responses
window.addEventListener('beforeunload', (e) => {
    if (document.querySelector('.form-loading-overlay.active')) {
        e.preventDefault();
        e.returnValue = 'Your form is being processed. Are you sure you want to leave?';
    }
});
