/**
 * Authentication utility functions
 * Replaces localStorage-based authentication with Laravel session-based auth
 */

document.addEventListener('DOMContentLoaded', function() {
    // Authentication status is now handled by Laravel's built-in Auth system
    // This file provides client-side utilities for enhanced UX
    
    /**
     * Check if user is authenticated (from Laravel blade template)
     */
    window.isAuthenticated = function() {
        // This would be set by Laravel in the blade template
        return document.querySelector('meta[name="auth-user"]') !== null;
    };

    /**
     * Get current user data (from Laravel blade template)
     */
    window.getCurrentUser = function() {
        const authMeta = document.querySelector('meta[name="auth-user"]');
        if (authMeta) {
            try {
                return JSON.parse(authMeta.content);
            } catch (e) {
                console.error('Error parsing user data:', e);
                return null;
            }
        }
        return null;
    };

    /**
     * Logout function (submits Laravel logout form)
     */
    window.logout = function() {
        const logoutForm = document.querySelector('form[action*="logout"]');
        if (logoutForm) {
            logoutForm.submit();
        } else {
            // Fallback: redirect to logout URL
            window.location.href = '/logout';
        }
    };

    /**
     * Redirect to login if not authenticated
     */
    window.requireAuth = function(redirectUrl = '/login') {
        if (!isAuthenticated()) {
            window.location.href = redirectUrl;
            return false;
        }
        return true;
    };

    /**
     * Show success messages with auto-dismiss
     */
    window.showSuccessMessage = function(message, duration = 5000) {
        // Check if there's already a success alert
        const existingAlert = document.querySelector('.alert-success');
        if (existingAlert) {
            existingAlert.remove();
        }

        const alertHtml = `
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;

        // Insert at the top of the page
        const container = document.querySelector('.container') || document.body;
        container.insertAdjacentHTML('afterbegin', alertHtml);

        // Auto-dismiss after duration
        if (duration > 0) {
            setTimeout(() => {
                const alert = document.querySelector('.alert-success');
                if (alert) {
                    alert.remove();
                }
            }, duration);
        }
    };

    /**
     * Show error messages with auto-dismiss
     */
    window.showErrorMessage = function(message, duration = 7000) {
        const existingAlert = document.querySelector('.alert-danger');
        if (existingAlert) {
            existingAlert.remove();
        }

        const alertHtml = `
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;

        const container = document.querySelector('.container') || document.body;
        container.insertAdjacentHTML('afterbegin', alertHtml);

        if (duration > 0) {
            setTimeout(() => {
                const alert = document.querySelector('.alert-danger');
                if (alert) {
                    alert.remove();
                }
            }, duration);
        }
    };
});