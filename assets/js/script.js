// Urban Library Custom JavaScript

document.addEventListener('DOMContentLoaded', function() {
    
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })
    
    // Initialize popovers
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'))
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl)
    })
    
    // Auto-dismiss alerts after 5 seconds
    setTimeout(function() {
        var alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
        alerts.forEach(function(alert) {
            var bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
    
    // Confirm before delete
    var deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(function(button) {
        button.addEventListener('click', function(e) {
            if (!confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                e.preventDefault();
            }
        });
    });
    
    // Password visibility toggle
    var togglePasswordButtons = document.querySelectorAll('.toggle-password');
    togglePasswordButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            var input = this.closest('.input-group').querySelector('input');
            var icon = this.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });
    
    // Form validation
    var forms = document.querySelectorAll('.needs-validation');
    Array.prototype.slice.call(forms).forEach(function(form) {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
    
    // Auto-format numbers
    var numberInputs = document.querySelectorAll('input[type="number"]');
    numberInputs.forEach(function(input) {
        input.addEventListener('blur', function() {
            if (this.value) {
                this.value = parseFloat(this.value).toFixed(2);
            }
        });
    });
    
    // Search with debounce
    var searchInputs = document.querySelectorAll('.search-input');
    searchInputs.forEach(function(input) {
        var timeout = null;
        input.addEventListener('keyup', function() {
            clearTimeout(timeout);
            timeout = setTimeout(function() {
                input.closest('form').submit();
            }, 500);
        });
    });
    
    // Date picker initialization
    var dateInputs = document.querySelectorAll('input[type="date"]');
    dateInputs.forEach(function(input) {
        if (!input.value) {
            input.value = new Date().toISOString().split('T')[0];
        }
    });
    
    // Copy to clipboard
    var copyButtons = document.querySelectorAll('.btn-copy');
    copyButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            var text = this.getAttribute('data-copy');
            navigator.clipboard.writeText(text).then(function() {
                var originalHTML = button.innerHTML;
                button.innerHTML = '<i class="fas fa-check"></i> Disalin';
                button.classList.add('btn-success');
                setTimeout(function() {
                    button.innerHTML = originalHTML;
                    button.classList.remove('btn-success');
                }, 2000);
            });
        });
    });
    
    // Load more functionality
    var loadMoreButtons = document.querySelectorAll('.btn-load-more');
    loadMoreButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            var target = this.getAttribute('data-target');
            var items = document.querySelectorAll(target + ' .load-more-item');
            var visibleCount = document.querySelectorAll(target + ' .load-more-item:not(.d-none)').length;
            
            for (var i = visibleCount; i < visibleCount + 5 && i < items.length; i++) {
                items[i].classList.remove('d-none');
            }
            
            if (visibleCount + 5 >= items.length) {
                this.style.display = 'none';
            }
        });
    });
    
    // Sidebar toggle for mobile
    var sidebarToggle = document.getElementById('sidebarToggle');
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('active');
            document.querySelector('.main-content').classList.toggle('sidebar-active');
        });
    }
    
    // Print functionality
    var printButtons = document.querySelectorAll('.btn-print');
    printButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            window.print();
        });
    });
    
    // Export to CSV
    var exportButtons = document.querySelectorAll('.btn-export');
    exportButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            var tableId = this.getAttribute('data-table');
            var table = document.getElementById(tableId);
            var rows = table.querySelectorAll('tr');
            var csv = [];
            
            for (var i = 0; i < rows.length; i++) {
                var row = [], cols = rows[i].querySelectorAll('td, th');
                for (var j = 0; j < cols.length; j++) {
                    row.push(cols[j].innerText);
                }
                csv.push(row.join(','));
            }
            
            var csvContent = "data:text/csv;charset=utf-8," + csv.join('\n');
            var encodedUri = encodeURI(csvContent);
            var link = document.createElement("a");
            link.setAttribute("href", encodedUri);
            link.setAttribute("download", tableId + ".csv");
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        });
    });
    
    // Auto-save form data
    var autoSaveForms = document.querySelectorAll('.auto-save-form');
    autoSaveForms.forEach(function(form) {
        var inputs = form.querySelectorAll('input, textarea, select');
        var formId = form.id || 'form-' + Math.random().toString(36).substr(2, 9);
        
        // Load saved data
        inputs.forEach(function(input) {
            var savedValue = localStorage.getItem(formId + '-' + input.name);
            if (savedValue && !input.value) {
                input.value = savedValue;
            }
        });
        
        // Save on input
        inputs.forEach(function(input) {
            input.addEventListener('input', function() {
                localStorage.setItem(formId + '-' + this.name, this.value);
            });
        });
        
        // Clear on submit
        form.addEventListener('submit', function() {
            inputs.forEach(function(input) {
                localStorage.removeItem(formId + '-' + input.name);
            });
        });
    });
    
    // Character counter for textareas
    var textareas = document.querySelectorAll('textarea[maxlength]');
    textareas.forEach(function(textarea) {
        var maxLength = textarea.getAttribute('maxlength');
        var counter = document.createElement('div');
        counter.className = 'text-muted small text-end mt-1';
        counter.innerHTML = '<span class="char-count">0</span>/' + maxLength;
        textarea.parentNode.appendChild(counter);
        
        textarea.addEventListener('input', function() {
            var count = this.value.length;
            counter.querySelector('.char-count').textContent = count;
            
            if (count > maxLength * 0.9) {
                counter.classList.add('text-warning');
            } else {
                counter.classList.remove('text-warning');
            }
            
            if (count > maxLength) {
                counter.classList.add('text-danger');
            } else {
                counter.classList.remove('text-danger');
            }
        });
        
        textarea.dispatchEvent(new Event('input'));
    });
    
    // Image preview for file inputs
    var imageInputs = document.querySelectorAll('input[type="file"][accept^="image/"]');
    imageInputs.forEach(function(input) {
        input.addEventListener('change', function() {
            var preview = this.nextElementSibling;
            if (!preview || !preview.classList.contains('image-preview')) {
                preview = document.createElement('img');
                preview.className = 'image-preview mt-2 img-fluid rounded';
                preview.style.maxHeight = '200px';
                this.parentNode.appendChild(preview);
            }
            
            if (this.files && this.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    });
    
    // Real-time clock
    function updateClock() {
        var now = new Date();
        var timeString = now.toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });
        var dateString = now.toLocaleDateString('id-ID', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
        
        var clockElements = document.querySelectorAll('.real-time-clock');
        clockElements.forEach(function(element) {
            element.textContent = timeString;
        });
        
        var dateElements = document.querySelectorAll('.real-time-date');
        dateElements.forEach(function(element) {
            element.textContent = dateString;
        });
    }
    
    if (document.querySelector('.real-time-clock')) {
        updateClock();
        setInterval(updateClock, 1000);
    }
    
    // Smooth scroll to top
    var scrollToTopBtn = document.querySelector('.scroll-to-top');
    if (scrollToTopBtn) {
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                scrollToTopBtn.classList.add('show');
            } else {
                scrollToTopBtn.classList.remove('show');
            }
        });
        
        scrollToTopBtn.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }
    
    // Lazy loading images
    if ('IntersectionObserver' in window) {
        var lazyImages = document.querySelectorAll('img.lazy');
        var imageObserver = new IntersectionObserver(function(entries, observer) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    var img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });
        
        lazyImages.forEach(function(img) {
            imageObserver.observe(img);
        });
    }
    
    // Notification sound
    function playNotificationSound() {
        var audio = new Audio('assets/sounds/notification.mp3');
        audio.volume = 0.3;
        audio.play().catch(function() {
            // Sound playback failed, ignore
        });
    }
    
    // Check for new notifications (example)
    setInterval(function() {
        // This is where you would check for new notifications from the server
        // For now, it's just a placeholder
    }, 30000);
    
    // Theme switcher
    var themeSwitcher = document.querySelector('.theme-switcher');
    if (themeSwitcher) {
        var currentTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-theme', currentTheme);
        
        themeSwitcher.addEventListener('click', function() {
            var newTheme = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
        });
    }
    
    // Session timeout warning
    var warningTime = 10 * 60 * 1000; // 10 minutes
    var logoutTime = 15 * 60 * 1000; // 15 minutes
    var warningTimer, logoutTimer;
    
    function resetTimers() {
        clearTimeout(warningTimer);
        clearTimeout(logoutTimer);
        
        warningTimer = setTimeout(showTimeoutWarning, warningTime);
        logoutTimer = setTimeout(logoutUser, logoutTime);
    }
    
    function showTimeoutWarning() {
        if (confirm('Sesi Anda akan segera berakhir. Apakah Anda ingin memperpanjang sesi?')) {
            resetTimers();
            // Send keep-alive request to server
            fetch('keepalive.php').catch(function() {
                // Ignore errors
            });
        }
    }
    
    function logoutUser() {
        window.location.href = 'logout.php?reason=timeout';
    }
    
    // Reset timers on user activity
    ['click', 'mousemove', 'keypress', 'scroll', 'touchstart'].forEach(function(event) {
        document.addEventListener(event, resetTimers, false);
    });
    
    resetTimers();
});

// Utility functions
function formatCurrency(amount) {
    return 'Rp ' + amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

function formatDate(dateString) {
    var date = new Date(dateString);
    return date.toLocaleDateString('id-ID', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric'
    });
}

function formatDateTime(dateString) {
    var date = new Date(dateString);
    return date.toLocaleDateString('id-ID', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

function showToast(message, type = 'info') {
    var toastContainer = document.getElementById('toast-container');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.id = 'toast-container';
        toastContainer.className = 'toast-container position-fixed bottom-0 end-0 p-3';
        document.body.appendChild(toastContainer);
    }
    
    var toastId = 'toast-' + Date.now();
    var toastHTML = `
        <div id="${toastId}" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header bg-${type} text-white">
                <strong class="me-auto">Urban Library</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body">
                ${message}
            </div>
        </div>
    `;
    
    toastContainer.insertAdjacentHTML('beforeend', toastHTML);
    var toastElement = document.getElementById(toastId);
    var toast = new bootstrap.Toast(toastElement);
    toast.show();
    
    toastElement.addEventListener('hidden.bs.toast', function() {
        this.remove();
    });
}

// AJAX helper function
function ajaxRequest(url, method = 'GET', data = null) {
    return new Promise(function(resolve, reject) {
        var xhr = new XMLHttpRequest();
        xhr.open(method, url);
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        
        if (data && method !== 'GET') {
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        }
        
        xhr.onload = function() {
            if (xhr.status >= 200 && xhr.status < 300) {
                try {
                    var response = JSON.parse(xhr.responseText);
                    resolve(response);
                } catch (e) {
                    resolve(xhr.responseText);
                }
            } else {
                reject(xhr.statusText);
            }
        };
        
        xhr.onerror = function() {
            reject(xhr.statusText);
        };
        
        xhr.send(data);
    });
}

// Debounce function
function debounce(func, wait) {
    var timeout;
    return function executedFunction() {
        var context = this;
        var args = arguments;
        var later = function() {
            timeout = null;
            func.apply(context, args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Throttle function
function throttle(func, limit) {
    var inThrottle;
    return function() {
        var args = arguments;
        var context = this;
        if (!inThrottle) {
            func.apply(context, args);
            inThrottle = true;
            setTimeout(function() {
                inThrottle = false;
            }, limit);
        }
    };
}