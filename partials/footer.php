</div>

<!-- Enhanced Footer -->
<footer class="mt-5">
  <div class="container-fluid">
    <div class="row">
      <div class="col-12">
        <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
          <div class="card-body text-white py-4">
            <div class="row align-items-center">
              <div class="col-md-6">
                <div class="d-flex align-items-center">
                  <div class="brand-icon me-3" style="width: 40px; height: 40px; background: rgba(255,255,255,0.2); border: 2px solid rgba(255,255,255,0.3); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-boxes text-white fs-4"></i>
                  </div>
                  <div>
                    <h5 class="mb-1 fw-bold">Stock Mate</h5>
                    <p class="mb-0 small opacity-75">Professional Inventory Management System</p>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="text-md-end">
                  <div class="d-flex justify-content-md-end justify-content-start align-items-center flex-wrap gap-3 mt-3 mt-md-0">
                    <!-- Quick Stats -->
                    <?php if (!empty($_SESSION['user']) && isset($pdo)): ?>
                      <?php
                      try {
                        $footer_stats = [
                          'items' => $pdo->query('SELECT COUNT(*) c FROM items')->fetch()['c'] ?? 0,
                          'suppliers' => $pdo->query('SELECT COUNT(*) c FROM suppliers')->fetch()['c'] ?? 0,
                          'categories' => $pdo->query('SELECT COUNT(*) c FROM categories')->fetch()['c'] ?? 0
                        ];
                      } catch (Exception $e) {
                        $footer_stats = ['items' => 0, 'suppliers' => 0, 'categories' => 0];
                      }
                      ?>
                      <div class="d-flex gap-4 small">
                        <div class="text-center">
                          <div class="fw-bold"><?= $footer_stats['items'] ?></div>
                          <div class="opacity-75">Items</div>
                        </div>
                        <div class="text-center">
                          <div class="fw-bold"><?= $footer_stats['suppliers'] ?></div>
                          <div class="opacity-75">Suppliers</div>
                        </div>
                        <div class="text-center">
                          <div class="fw-bold"><?= $footer_stats['categories'] ?></div>
                          <div class="opacity-75">Categories</div>
                        </div>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>
            
            <hr class="my-4 opacity-25">
            
            <div class="row align-items-center">
              <div class="col-md-6">
                <div class="d-flex flex-wrap gap-4 small">
                  <span><i class="bi bi-calendar-event me-1"></i>&copy; <?= date('Y') ?> Stock Mate</span>
                  <span><i class="bi bi-code-slash me-1"></i>Version 2.0</span>
                  <span><i class="bi bi-server me-1"></i>PHP <?= PHP_VERSION ?></span>
                </div>
              </div>
              <div class="col-md-6">
                <div class="text-md-end mt-2 mt-md-0">
                  <div class="d-flex justify-content-md-end justify-content-start gap-3 small">
                    <a href="/help.php" class="text-white text-decoration-none opacity-75 hover-opacity-100">
                      <i class="bi bi-question-circle me-1"></i>Help
                    </a>
                    <a href="/privacy.php" class="text-white text-decoration-none opacity-75 hover-opacity-100">
                      <i class="bi bi-shield-check me-1"></i>Privacy
                    </a>
                    <a href="/contact.php" class="text-white text-decoration-none opacity-75 hover-opacity-100">
                      <i class="bi bi-envelope me-1"></i>Contact
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</footer>

<!-- Enhanced JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Enhanced alert auto-hide functionality
    const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
    alerts.forEach(alert => {
        // Add close button if not present
        if (!alert.querySelector('.btn-close')) {
            const closeBtn = document.createElement('button');
            closeBtn.type = 'button';
            closeBtn.className = 'btn-close';
            closeBtn.setAttribute('data-bs-dismiss', 'alert');
            closeBtn.setAttribute('aria-label', 'Close');
            alert.appendChild(closeBtn);
        }
        
        // Auto-hide after 6 seconds
        setTimeout(() => {
            if (alert && alert.parentNode) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }
        }, 6000);
    });
    
    // Enhanced dropdown transitions
    const dropdowns = document.querySelectorAll('[data-bs-toggle="dropdown"]');
    dropdowns.forEach(dropdown => {
        dropdown.addEventListener('show.bs.dropdown', function(e) {
            const menu = dropdown.nextElementSibling;
            if (menu && menu.classList.contains('dropdown-menu')) {
                menu.style.opacity = '0';
                menu.style.transform = 'translateY(-10px) scale(0.95)';
                menu.style.transition = 'all 0.2s cubic-bezier(0.4, 0, 0.2, 1)';
                
                setTimeout(() => {
                    menu.style.opacity = '1';
                    menu.style.transform = 'translateY(0) scale(1)';
                }, 10);
            }
        });
        
        dropdown.addEventListener('hide.bs.dropdown', function(e) {
            const menu = dropdown.nextElementSibling;
            if (menu && menu.classList.contains('dropdown-menu')) {
                menu.style.opacity = '0';
                menu.style.transform = 'translateY(-10px) scale(0.95)';
            }
        });
    });
    
    // Enhanced form validation feedback
    const forms = document.querySelectorAll('.needs-validation');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
                
                // Focus on first invalid field
                const firstInvalid = form.querySelector(':invalid');
                if (firstInvalid) {
                    firstInvalid.focus();
                    firstInvalid.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }
            }
            form.classList.add('was-validated');
        });
    });
    
    // Enhanced button loading states
    const submitButtons = document.querySelectorAll('button[type="submit"], .btn-submit');
    submitButtons.forEach(button => {
        const form = button.closest('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                if (form.checkValidity()) {
                    button.classList.add('btn-loading');
                    button.disabled = true;
                    
                    const originalText = button.innerHTML;
                    button.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Processing...';
                    
                    // Re-enable after 10 seconds as failsafe
                    setTimeout(() => {
                        button.classList.remove('btn-loading');
                        button.disabled = false;
                        button.innerHTML = originalText;
                    }, 10000);
                }
            });
        }
    });
    
    // Enhanced tooltips initialization
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl, {
            animation: true,
            delay: { show: 300, hide: 100 }
        });
    });
    
    // Enhanced popovers initialization
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl, {
            animation: true,
            trigger: 'hover focus'
        });
    });
    
    // Add smooth scrolling to anchor links
    const anchorLinks = document.querySelectorAll('a[href^="#"]');
    anchorLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Enhanced table responsiveness
    const tables = document.querySelectorAll('table:not(.table-responsive table)');
    tables.forEach(table => {
        if (!table.closest('.table-responsive')) {
            const wrapper = document.createElement('div');
            wrapper.className = 'table-responsive';
            table.parentNode.insertBefore(wrapper, table);
            wrapper.appendChild(table);
        }
    });
    
    // Add loading overlay functionality
    window.showLoadingOverlay = function(message = 'Loading...') {
        const overlay = document.createElement('div');
        overlay.id = 'loading-overlay';
        overlay.innerHTML = `
            <div class="d-flex justify-content-center align-items-center h-100">
                <div class="text-center text-white">
                    <div class="spinner-border mb-3" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <div>${message}</div>
                </div>
            </div>
        `;
        overlay.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.7);
            z-index: 9999;
            backdrop-filter: blur(5px);
        `;
        document.body.appendChild(overlay);
    };
    
    window.hideLoadingOverlay = function() {
        const overlay = document.getElementById('loading-overlay');
        if (overlay) {
            overlay.remove();
        }
    };
    
    // Enhanced search functionality
    const searchInputs = document.querySelectorAll('.search-input, input[type="search"]');
    searchInputs.forEach(input => {
        let searchTimeout;
        
        input.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            
            const searchTerm = this.value.toLowerCase();
            const targetSelector = this.getAttribute('data-search-target');
            
            if (targetSelector) {
                searchTimeout = setTimeout(() => {
                    const targets = document.querySelectorAll(targetSelector);
                    targets.forEach(target => {
                        const text = target.textContent.toLowerCase();
                        const shouldShow = text.includes(searchTerm) || searchTerm === '';
                        
                        target.style.display = shouldShow ? '' : 'none';
                        
                        // Add highlight effect
                        if (searchTerm && shouldShow && searchTerm.length > 2) {
                            target.classList.add('search-highlight');
                        } else {
                            target.classList.remove('search-highlight');
                        }
                    });
                }, 300);
            }
        });
    });
    
    // Print functionality
    window.printPage = function() {
        window.print();
    };
    
    // Export functionality placeholder
    window.exportData = function(format = 'csv') {
        console.log(`Exporting data as ${format}`);
        // Implementation would depend on specific requirements
    };
    
    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl/Cmd + K for search
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
            e.preventDefault();
            const searchInput = document.querySelector('.search-input, input[type="search"]');
            if (searchInput) {
                searchInput.focus();
            }
        }
        
        // Escape key to close modals and dropdowns
        if (e.key === 'Escape') {
            // Close any open dropdowns
            const openDropdowns = document.querySelectorAll('.dropdown-menu.show');
            openDropdowns.forEach(dropdown => {
                const toggle = dropdown.previousElementSibling;
                if (toggle) {
                    bootstrap.Dropdown.getInstance(toggle)?.hide();
                }
            });
        }
    });
    
    // Add CSS for search highlighting
    const style = document.createElement('style');
    style.textContent = `
        .search-highlight {
            background-color: rgba(255, 255, 0, 0.3);
            transition: background-color 0.3s ease;
        }
        
        .hover-opacity-100:hover {
            opacity: 1 !important;
        }
        
        .fade-in {
            animation: fadeIn 0.3s ease-in;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .slide-up {
            animation: slideUp 0.3s ease-out;
        }
        
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    `;
    document.head.appendChild(style);
    
    // Initialize any additional components
    console.log('Stock Mate - Enhanced UI initialized');
});

// Global utility functions
window.StockMate = {
    // Show toast notification
    showToast: function(message, type = 'success') {
        const toastContainer = document.getElementById('toast-container') || this.createToastContainer();
        
        const toast = document.createElement('div');
        toast.className = `toast align-items-center text-white bg-${type} border-0`;
        toast.setAttribute('role', 'alert');
        toast.setAttribute('aria-live', 'assertive');
        toast.setAttribute('aria-atomic', 'true');
        
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">${message}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        `;
        
        toastContainer.appendChild(toast);
        const bsToast = new bootstrap.Toast(toast);
        bsToast.show();
        
        // Remove toast element after it's hidden
        toast.addEventListener('hidden.bs.toast', () => {
            toast.remove();
        });
    },
    
    // Create toast container
    createToastContainer: function() {
        const container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'toast-container position-fixed bottom-0 end-0 p-3';
        container.style.zIndex = '1055';
        document.body.appendChild(container);
        return container;
    },
    
    // Confirm dialog
    confirm: function(message, callback) {
        if (confirm(message)) {
            callback();
        }
    },
    
    // Format currency
    formatCurrency: function(amount, currency = 'USD') {
        return new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: currency
        }).format(amount);
    },
    
    // Format date
    formatDate: function(date, options = {}) {
        return new Intl.DateTimeFormat('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
            ...options
        }).format(new Date(date));
    }
};
</script>

</body>
</html>