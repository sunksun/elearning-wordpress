/**
 * E-Learning Custom JavaScript
 * Handles interactivity and enhancements
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize scroll to top button
    initScrollToTop();

    // Initialize smooth scroll for anchor links
    initSmoothScroll();

    // Initialize tooltips if Bootstrap tooltips are available
    initTooltips();

    // Log page load
    console.log('E-Learning System Loaded Successfully');
});

/**
 * Scroll to Top Button
 */
function initScrollToTop() {
    // Create scroll to top button if it doesn't exist
    if (!document.querySelector('.scroll-to-top')) {
        const scrollBtn = document.createElement('div');
        scrollBtn.className = 'scroll-to-top';
        scrollBtn.innerHTML = `
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M8 15a.5.5 0 0 0 .5-.5V2.707l3.146 3.147a.5.5 0 0 0 .708-.708l-4-4a.5.5 0 0 0-.708 0l-4 4a.5.5 0 1 0 .708.708L7.5 2.707V14.5a.5.5 0 0 0 .5.5z"/>
            </svg>
        `;
        document.body.appendChild(scrollBtn);

        // Show/hide scroll button based on scroll position
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                scrollBtn.classList.add('show');
            } else {
                scrollBtn.classList.remove('show');
            }
        });

        // Scroll to top on click
        scrollBtn.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }
}

/**
 * Smooth Scroll for Anchor Links
 */
function initSmoothScroll() {
    const links = document.querySelectorAll('a[href^="#"]');

    links.forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');

            // Skip if it's just "#"
            if (href === '#') return;

            const target = document.querySelector(href);

            if (target) {
                e.preventDefault();
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

/**
 * Initialize Bootstrap Tooltips
 */
function initTooltips() {
    // Check if Bootstrap tooltip is available
    if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
        const tooltipTriggerList = [].slice.call(
            document.querySelectorAll('[data-bs-toggle="tooltip"]')
        );

        tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }
}

/**
 * Reading Progress Bar (for lesson pages)
 */
function initReadingProgress() {
    // Check if we're on a lesson page
    const lessonContent = document.querySelector('.lesson-content');

    if (lessonContent) {
        // Create progress bar
        const progressBar = document.createElement('div');
        progressBar.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            width: 0%;
            z-index: 9999;
            transition: width 0.2s ease;
        `;
        document.body.appendChild(progressBar);

        // Update progress on scroll
        window.addEventListener('scroll', function() {
            const windowHeight = window.innerHeight;
            const documentHeight = document.documentElement.scrollHeight;
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;

            const scrollPercentage = (scrollTop / (documentHeight - windowHeight)) * 100;
            progressBar.style.width = scrollPercentage + '%';
        });
    }
}

// Initialize reading progress
initReadingProgress();

/**
 * Print Lesson Function
 */
function printLesson() {
    window.print();
}

/**
 * Copy Lesson Link
 */
function copyLessonLink() {
    const url = window.location.href;

    // Use modern clipboard API if available
    if (navigator.clipboard) {
        navigator.clipboard.writeText(url).then(function() {
            showNotification('คัดลอกลิงก์สำเร็จ', 'success');
        }).catch(function() {
            fallbackCopyTextToClipboard(url);
        });
    } else {
        fallbackCopyTextToClipboard(url);
    }
}

/**
 * Fallback copy to clipboard
 */
function fallbackCopyTextToClipboard(text) {
    const textArea = document.createElement('textarea');
    textArea.value = text;
    textArea.style.position = 'fixed';
    textArea.style.top = '0';
    textArea.style.left = '0';
    textArea.style.opacity = '0';
    document.body.appendChild(textArea);
    textArea.focus();
    textArea.select();

    try {
        document.execCommand('copy');
        showNotification('คัดลอกลิงก์สำเร็จ', 'success');
    } catch (err) {
        showNotification('ไม่สามารถคัดลอกลิงก์ได้', 'error');
    }

    document.body.removeChild(textArea);
}

/**
 * Show Notification Toast
 */
function showNotification(message, type = 'info') {
    // Create toast element
    const toast = document.createElement('div');
    toast.className = `alert alert-${type === 'success' ? 'success' : 'danger'} notification-toast`;
    toast.style.cssText = `
        position: fixed;
        top: 80px;
        right: 20px;
        z-index: 9999;
        min-width: 250px;
        animation: slideInRight 0.3s ease;
    `;
    toast.innerHTML = `
        <strong>${type === 'success' ? '✓' : '✗'}</strong> ${message}
    `;

    document.body.appendChild(toast);

    // Remove toast after 3 seconds
    setTimeout(function() {
        toast.style.animation = 'slideOutRight 0.3s ease';
        setTimeout(function() {
            document.body.removeChild(toast);
        }, 300);
    }, 3000);
}

/**
 * Keyboard Shortcuts
 */
document.addEventListener('keydown', function(e) {
    // Check if we're on a lesson page
    const lessonPage = document.querySelector('.lesson-content');

    if (lessonPage) {
        // Left Arrow - Previous Lesson
        if (e.key === 'ArrowLeft') {
            const prevButton = document.querySelector('a[href*="lesson.php"]');
            if (prevButton && prevButton.textContent.includes('บทก่อนหน้า')) {
                prevButton.click();
            }
        }

        // Right Arrow - Next Lesson
        if (e.key === 'ArrowRight') {
            const nextButton = document.querySelectorAll('a[href*="lesson.php"]')[1];
            if (nextButton && nextButton.textContent.includes('บทถัดไป')) {
                nextButton.click();
            }
        }

        // H key - Go to Home
        if (e.key === 'h' || e.key === 'H') {
            if (!e.ctrlKey && !e.metaKey) {
                window.location.href = 'index.php';
            }
        }

        // P key - Print
        if (e.key === 'p' || e.key === 'P') {
            if (e.ctrlKey || e.metaKey) {
                e.preventDefault();
                printLesson();
            }
        }
    }
});

/**
 * Add animation styles
 */
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }

    .notification-toast {
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        border-radius: 8px;
    }
`;
document.head.appendChild(style);

/**
 * Lazy Load Images (for future use when images are added)
 */
function initLazyLoad() {
    const images = document.querySelectorAll('img[data-src]');

    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.removeAttribute('data-src');
                observer.unobserve(img);
            }
        });
    });

    images.forEach(img => imageObserver.observe(img));
}

// Initialize lazy loading if IntersectionObserver is supported
if ('IntersectionObserver' in window) {
    initLazyLoad();
}

/**
 * Local Storage for Reading Progress (future enhancement)
 */
function saveReadingProgress() {
    const lessonFile = new URLSearchParams(window.location.search).get('file');

    if (lessonFile) {
        localStorage.setItem('lastLesson', lessonFile);
        localStorage.setItem('lastLessonTime', new Date().toISOString());
    }
}

// Save progress when leaving the page
window.addEventListener('beforeunload', saveReadingProgress);

/**
 * Show keyboard shortcuts help
 */
function showKeyboardShortcuts() {
    const shortcuts = `
        <div class="modal fade" id="shortcutsModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">แป้นพิมพ์ลัด</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <ul class="list-unstyled">
                            <li><kbd>←</kbd> บทก่อนหน้า</li>
                            <li><kbd>→</kbd> บทถัดไป</li>
                            <li><kbd>H</kbd> กลับหน้าแรก</li>
                            <li><kbd>Ctrl/Cmd + P</kbd> พิมพ์บทเรียน</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    `;

    // Add modal to page if it doesn't exist
    if (!document.getElementById('shortcutsModal')) {
        document.body.insertAdjacentHTML('beforeend', shortcuts);
    }
}

console.log('💡 แป้นพิมพ์ลัด: ← (บทก่อนหน้า) | → (บทถัดไป) | H (หน้าแรก) | Ctrl+P (พิมพ์)');
