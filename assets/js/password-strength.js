/**
 * Password Strength Meter
 * Real-time password validation with visual feedback
 */

class PasswordStrength {
    constructor(inputSelector, options = {}) {
        this.input = document.querySelector(inputSelector);
        if (!this.input) {
            console.warn(`Password input not found: ${inputSelector}`);
            return;
        }

        this.options = {
            minLength: options.minLength || 8,
            requireUppercase: options.requireUppercase !== false,
            requireLowercase: options.requireLowercase !== false,
            requireNumber: options.requireNumber !== false,
            requireSpecial: options.requireSpecial !== false,
            showRequirements: options.showRequirements !== false,
            ...options
        };

        this.init();
    }

    /**
     * Initialize password strength meter
     */
    init() {
        this.createMeter();
        this.attachListeners();
    }

    /**
     * Create strength meter UI
     */
    createMeter() {
        const container = document.createElement('div');
        container.className = 'password-strength-container';
        container.innerHTML = `
            <div class="password-strength-meter">
                <div class="strength-bar">
                    <div class="strength-fill" id="strength-fill-${this.getUniqueId()}"></div>
                </div>
                <div class="strength-text" id="strength-text-${this.getUniqueId()}">
                    <span class="strength-label">Password strength:</span>
                    <span class="strength-value">Enter password</span>
                </div>
            </div>
            ${this.options.showRequirements ? this.createRequirementsList() : ''}
        `;

        // Insert after input
        this.input.parentNode.insertBefore(container, this.input.nextSibling);

        // Store references
        this.fillElement = container.querySelector(`#strength-fill-${this.getUniqueId()}`);
        this.textElement = container.querySelector(`#strength-text-${this.getUniqueId()} .strength-value`);
    }

    /**
     * Create requirements list HTML
     */
    createRequirementsList() {
        return `
            <ul class="password-requirements">
                <li class="requirement" data-req="length">
                    <i class="fas fa-circle"></i>
                    <span>At least ${this.options.minLength} characters</span>
                </li>
                ${this.options.requireUppercase ? `
                <li class="requirement" data-req="uppercase">
                    <i class="fas fa-circle"></i>
                    <span>One uppercase letter (A-Z)</span>
                </li>
                ` : ''}
                ${this.options.requireLowercase ? `
                <li class="requirement" data-req="lowercase">
                    <i class="fas fa-circle"></i>
                    <span>One lowercase letter (a-z)</span>
                </li>
                ` : ''}
                ${this.options.requireNumber ? `
                <li class="requirement" data-req="number">
                    <i class="fas fa-circle"></i>
                    <span>One number (0-9)</span>
                </li>
                ` : ''}
                ${this.options.requireSpecial ? `
                <li class="requirement" data-req="special">
                    <i class="fas fa-circle"></i>
                    <span>One special character (!@#$%^&*)</span>
                </li>
                ` : ''}
            </ul>
        `;
    }

    /**
     * Check password strength
     */
    checkStrength(password) {
        if (!password) {
            return { score: 0, requirements: {}, level: null };
        }

        const requirements = {
            length: password.length >= this.options.minLength,
            uppercase: !this.options.requireUppercase || /[A-Z]/.test(password),
            lowercase: !this.options.requireLowercase || /[a-z]/.test(password),
            number: !this.options.requireNumber || /[0-9]/.test(password),
            special: !this.options.requireSpecial || /[^A-Za-z0-9]/.test(password)
        };

        // Calculate score
        let score = 0;
        Object.values(requirements).forEach(met => {
            if (met) score++;
        });

        // Determine strength level
        const level = this.getStrengthLevel(score, Object.keys(requirements).length);

        return { score, requirements, level };
    }

    /**
     * Get strength level based on score
     */
    getStrengthLevel(score, maxScore) {
        const percentage = (score / maxScore) * 100;

        if (percentage === 0) return null;
        if (percentage <= 20) return { label: 'Very Weak', color: '#ef4444', width: '20%' };
        if (percentage <= 40) return { label: 'Weak', color: '#f59e0b', width: '40%' };
        if (percentage <= 60) return { label: 'Fair', color: '#eab308', width: '60%' };
        if (percentage <= 80) return { label: 'Good', color: '#22c55e', width: '80%' };
        return { label: 'Strong', color: '#10b981', width: '100%' };
    }

    /**
     * Update meter display
     */
    updateMeter(password) {
        const { score, requirements, level } = this.checkStrength(password);

        // Update requirements indicators
        if (this.options.showRequirements) {
            Object.keys(requirements).forEach(req => {
                const element = this.input.parentNode.querySelector(`[data-req="${req}"]`);
                if (element) {
                    if (requirements[req]) {
                        element.classList.add('met');
                        element.querySelector('i').className = 'fas fa-check-circle';
                    } else {
                        element.classList.remove('met');
                        element.querySelector('i').className = 'fas fa-circle';
                    }
                }
            });
        }

        // Update strength bar and text
        if (level) {
            this.fillElement.style.width = level.width;
            this.fillElement.style.backgroundColor = level.color;
            this.textElement.textContent = level.label;
            this.textElement.style.color = level.color;
        } else {
            this.fillElement.style.width = '0%';
            this.textElement.textContent = 'Enter password';
            this.textElement.style.color = 'var(--text-secondary)';
        }

        // Dispatch custom event
        this.input.dispatchEvent(new CustomEvent('passwordstrength', {
            detail: { score, requirements, level }
        }));
    }

    /**
     * Attach event listeners
     */
    attachListeners() {
        this.input.addEventListener('input', (e) => {
            this.updateMeter(e.target.value);
        });

        this.input.addEventListener('focus', () => {
            const container = this.input.parentNode.querySelector('.password-strength-container');
            if (container) {
                container.classList.add('focused');
            }
        });

        this.input.addEventListener('blur', () => {
            const container = this.input.parentNode.querySelector('.password-strength-container');
            if (container) {
                container.classList.remove('focused');
            }
        });
    }

    /**
     * Get unique ID for this instance
     */
    getUniqueId() {
        if (!this.uniqueId) {
            this.uniqueId = Math.random().toString(36).substr(2, 9);
        }
        return this.uniqueId;
    }

    /**
     * Validate password meets all requirements
     */
    isValid(password = null) {
        const pwd = password || this.input.value;
        const { requirements } = this.checkStrength(pwd);
        return Object.values(requirements).every(met => met);
    }

    /**
     * Get current strength
     */
    getStrength() {
        return this.checkStrength(this.input.value);
    }

    /**
     * Destroy meter
     */
    destroy() {
        const container = this.input.parentNode.querySelector('.password-strength-container');
        if (container) {
            container.remove();
        }
    }
}

// Auto-initialize on common password fields
document.addEventListener('DOMContentLoaded', () => {
    // Registration page
    const registerPassword = document.querySelector('#password');
    if (registerPassword && !registerPassword.dataset.strengthInitialized) {
        registerPassword.dataset.strengthInitialized = 'true';
        window.passwordStrength = new PasswordStrength('#password');
    }

    // Password reset page
    const newPassword = document.querySelector('#new_password');
    if (newPassword && !newPassword.dataset.strengthInitialized) {
        newPassword.dataset.strengthInitialized = 'true';
        window.newPasswordStrength = new PasswordStrength('#new_password');
    }

    // Change password page
    const changePassword = document.querySelector('#new-password');
    if (changePassword && !changePassword.dataset.strengthInitialized) {
        changePassword.dataset.strengthInitialized = 'true';
        window.changePasswordStrength = new PasswordStrength('#new-password');
    }
});

// Export for use in other scripts
if (typeof module !== 'undefined' && module.exports) {
    module.exports = PasswordStrength;
}
