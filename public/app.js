// Frontend JavaScript for NIC Parser
class NICParser {
    constructor() {
        this.initializeEventListeners();
    }

    initializeEventListeners() {
        // Parser form submission
        document.getElementById('parserForm').addEventListener('submit', (e) => {
            e.preventDefault();
            this.parseNIC();
        });

        // Builder form submission
        document.getElementById('builderForm').addEventListener('submit', (e) => {
            e.preventDefault();
            this.buildNIC();
        });

        // Real-time validation for NIC input
        document.getElementById('nicInput').addEventListener('input', (e) => {
            this.validateNICInput(e.target);
        });

        // Real-time validation for serial number
        document.getElementById('serialNumber').addEventListener('input', (e) => {
            this.validateSerialNumber(e.target);
        });
    }

    validateNICInput(input) {
        const value = input.value.trim();
        const isValid = this.isValidNICFormat(value);
        
        if (value.length > 0) {
            if (isValid) {
                input.classList.remove('is-invalid');
                input.classList.add('is-valid');
            } else {
                input.classList.remove('is-valid');
                input.classList.add('is-invalid');
            }
        } else {
            input.classList.remove('is-valid', 'is-invalid');
        }
    }

    validateSerialNumber(input) {
        const value = input.value.trim();
        const isValid = /^\d{4,5}$/.test(value);
        
        if (value.length > 0) {
            if (isValid) {
                input.classList.remove('is-invalid');
                input.classList.add('is-valid');
            } else {
                input.classList.remove('is-valid');
                input.classList.add('is-invalid');
            }
        } else {
            input.classList.remove('is-valid', 'is-invalid');
        }
    }

    isValidNICFormat(nic) {
        // Basic format validation
        if (!nic) return false;
        
        // Old format: 9-10 digits, optional V at end
        const oldFormat = /^\d{9}[vV]?$/;
        // New format: 12 digits
        const newFormat = /^\d{12}$/;
        
        return oldFormat.test(nic) || newFormat.test(nic);
    }

    async parseNIC() {
        const nicInput = document.getElementById('nicInput').value.trim();
        const resultDiv = document.getElementById('parserResult');

        if (!nicInput) {
            this.showError(resultDiv, 'Please enter a NIC number');
            return;
        }

        if (!this.isValidNICFormat(nicInput)) {
            this.showError(resultDiv, 'Invalid NIC format. Please enter a valid Sri Lankan NIC number.');
            return;
        }

        try {
            this.showLoading(resultDiv);
            
            const response = await fetch('api.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'parse',
                    nic: nicInput
                })
            });

            const data = await response.json();

            if (data.success) {
                this.showParseResult(resultDiv, data.data);
            } else {
                this.showError(resultDiv, data.error || 'Failed to parse NIC');
            }
        } catch (error) {
            this.showError(resultDiv, 'Network error: ' + error.message);
        }
    }

    async buildNIC() {
        const year = document.getElementById('birthYear').value;
        const month = document.getElementById('birthMonth').value;
        const day = document.getElementById('birthDay').value;
        const gender = document.getElementById('gender').value;
        const serial = document.getElementById('serialNumber').value.trim();
        const resultDiv = document.getElementById('builderResult');

        // Validation
        if (!year || !month || !day || !gender || !serial) {
            this.showError(resultDiv, 'Please fill in all fields');
            return;
        }

        if (!/^\d{4,5}$/.test(serial)) {
            this.showError(resultDiv, 'Serial number must be 4-5 digits');
            return;
        }

        const date = new Date(year, month - 1, day);
        if (date.getFullYear() != year || date.getMonth() != month - 1 || date.getDate() != day) {
            this.showError(resultDiv, 'Invalid date');
            return;
        }

        try {
            this.showLoading(resultDiv);
            
            const response = await fetch('api.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'build',
                    year: parseInt(year),
                    month: parseInt(month),
                    day: parseInt(day),
                    gender: gender,
                    serial: serial
                })
            });

            const data = await response.json();

            if (data.success) {
                this.showBuildResult(resultDiv, data.data);
            } else {
                this.showError(resultDiv, data.error || 'Failed to build NIC');
            }
        } catch (error) {
            this.showError(resultDiv, 'Network error: ' + error.message);
        }
    }

    showLoading(container) {
        container.innerHTML = `
            <div class="d-flex justify-content-center mt-3">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
        `;
    }

    showError(container, message) {
        container.innerHTML = `
            <div class="card error-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle text-danger me-3 fs-4"></i>
                        <div>
                            <h6 class="card-title text-danger mb-1">Error</h6>
                            <p class="card-text mb-0">${message}</p>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    showParseResult(container, data) {
        const formatText = data.format === 1 ? 'Old Format (Pre-2016)' : 'New Format (2016+)';
        const genderText = data.gender === 'M' ? 'Male' : 'Female';
        const genderIcon = data.gender === 'M' ? 'fas fa-male text-primary' : 'fas fa-female text-danger';

        container.innerHTML = `
            <div class="card result-card">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-check-circle text-success me-3 fs-4"></i>
                        <div>
                            <h6 class="card-title text-success mb-1">NIC Parsed Successfully</h6>
                            <small class="text-muted">${formatText}</small>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Birthday</label>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-birthday-cake text-warning me-2"></i>
                                    <span>${data.birthday}</span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Gender</label>
                                <div class="d-flex align-items-center">
                                    <i class="${genderIcon} me-2"></i>
                                    <span>${genderText}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Serial Number</label>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-hashtag text-info me-2"></i>
                                    <span>${data.serial}</span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Format</label>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-format-list-numbered text-secondary me-2"></i>
                                    <span>${formatText}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    showBuildResult(container, data) {
        container.innerHTML = `
            <div class="card result-card">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-check-circle text-success me-3 fs-4"></i>
                        <div>
                            <h6 class="card-title text-success mb-1">NIC Built Successfully</h6>
                            <small class="text-muted">New Format (12 digits)</small>
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Generated NIC Number</label>
                            <div class="p-3 bg-light rounded">
                                <h3 class="text-primary mb-0 font-monospace">${data.nic}</h3>
                            </div>
                        </div>
                        <button class="btn btn-outline-primary btn-sm" onclick="navigator.clipboard.writeText('${data.nic}')">
                            <i class="fas fa-copy me-2"></i>Copy to Clipboard
                        </button>
                    </div>
                </div>
            </div>
        `;
    }
}

// Initialize the application when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new NICParser();
});
