/**
 * JM Marble - Main JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {
    initMobileMenu();
    initScrollEffects();
    initFadeAnimations();
    initEnquiryForms();
    initFileUpload();
    initLazyLoading();
    initGalleryFilters();
    initLightbox();
});

/* Mobile Menu */
function initMobileMenu() {
    const toggle = document.querySelector('.menu-toggle');
    const menu = document.querySelector('.nav-menu');

    if (!toggle || !menu) return;

    toggle.addEventListener('click', function() {
        this.classList.toggle('active');
        menu.classList.toggle('active');
        document.body.style.overflow = menu.classList.contains('active') ? 'hidden' : '';
    });

    menu.querySelectorAll('a').forEach(function(link) {
        link.addEventListener('click', function() {
            toggle.classList.remove('active');
            menu.classList.remove('active');
            document.body.style.overflow = '';
        });
    });
}

/* Scroll Effects */
function initScrollEffects() {
    var scrollTopBtn = document.querySelector('.floating-scroll-top');

    window.addEventListener('scroll', function() {
        if (scrollTopBtn) {
            if (window.scrollY > 300) {
                scrollTopBtn.classList.add('visible');
            } else {
                scrollTopBtn.classList.remove('visible');
            }
        }

        // Sticky header shadow
        var header = document.querySelector('.header');
        if (header) {
            if (window.scrollY > 10) {
                header.style.boxShadow = '0 2px 20px rgba(0,0,0,0.12)';
            } else {
                header.style.boxShadow = '0 2px 10px rgba(0,0,0,0.08)';
            }
        }
    });

    if (scrollTopBtn) {
        scrollTopBtn.addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
}

/* Fade-in Animations */
function initFadeAnimations() {
    var elements = document.querySelectorAll('.fade-in');
    if (elements.length === 0) return;

    var observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    elements.forEach(function(el) {
        observer.observe(el);
    });
}

/* Enquiry Forms */
function initEnquiryForms() {
    var forms = document.querySelectorAll('.enquiry-form, .contact-form, .enquiry-page-form form');

    forms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            handleFormSubmit(this);
        });
    });
}

function handleFormSubmit(form) {
    var submitBtn = form.querySelector('button[type="submit"]');
    var originalText = submitBtn ? submitBtn.innerHTML : '';

    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner"></span> Submitting...';
    }

    var formData = new FormData(form);

    fetch(form.action || '/api/enquiry.php', {
        method: 'POST',
        body: formData
    })
    .then(function(response) { return response.json(); })
    .then(function(data) {
        if (data.success) {
            showAlert('success', data.message || 'Enquiry submitted successfully! We will contact you soon.');
            form.reset();

            // Auto WhatsApp message option
            if (data.whatsapp_link) {
                setTimeout(function() {
                    if (confirm('Would you like to chat with us on WhatsApp for faster response?')) {
                        window.open(data.whatsapp_link, '_blank');
                    }
                }, 1000);
            }
        } else {
            showAlert('error', data.message || 'Something went wrong. Please try again.');
        }
    })
    .catch(function() {
        showAlert('error', 'Network error. Please check your connection and try again.');
    })
    .finally(function() {
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    });
}

/* File Upload */
function initFileUpload() {
    var uploadAreas = document.querySelectorAll('.file-upload');

    uploadAreas.forEach(function(area) {
        var input = area.querySelector('input[type="file"]');
        if (!input) return;

        area.addEventListener('click', function() {
            input.click();
        });

        area.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.style.borderColor = 'var(--accent)';
            this.style.background = 'rgba(233, 69, 96, 0.05)';
        });

        area.addEventListener('dragleave', function() {
            this.style.borderColor = '';
            this.style.background = '';
        });

        area.addEventListener('drop', function(e) {
            e.preventDefault();
            this.style.borderColor = '';
            this.style.background = '';
            if (e.dataTransfer.files.length > 0) {
                input.files = e.dataTransfer.files;
                updateFileUploadLabel(area, input.files);
            }
        });

        input.addEventListener('change', function() {
            updateFileUploadLabel(area, this.files);
        });
    });
}

function updateFileUploadLabel(area, files) {
    var label = area.querySelector('p');
    if (label && files.length > 0) {
        label.textContent = files[0].name + ' selected';
        label.style.color = 'var(--success)';
    }
}

/* Lazy Loading */
function initLazyLoading() {
    var images = document.querySelectorAll('img[loading="lazy"]');

    if ('IntersectionObserver' in window) {
        var imgObserver = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    var img = entry.target;
                    if (img.dataset.src) {
                        img.src = img.dataset.src;
                    }
                    img.classList.add('loaded');
                    imgObserver.unobserve(img);
                }
            });
        });

        images.forEach(function(img) {
            imgObserver.observe(img);
        });
    } else {
        images.forEach(function(img) {
            if (img.dataset.src) {
                img.src = img.dataset.src;
            }
            img.classList.add('loaded');
        });
    }
}

/* Gallery Filters */
function initGalleryFilters() {
    var filterBtns = document.querySelectorAll('.gallery-filter-btn');
    var projectCards = document.querySelectorAll('.project-card');

    if (filterBtns.length === 0) return;

    filterBtns.forEach(function(btn) {
        btn.addEventListener('click', function() {
            filterBtns.forEach(function(b) { b.classList.remove('active'); });
            this.classList.add('active');

            var filter = this.dataset.filter;

            projectCards.forEach(function(card) {
                if (filter === 'all' || card.dataset.category === filter) {
                    card.style.display = '';
                    card.style.animation = 'fadeIn 0.5s ease';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
}

/* Lightbox */
function initLightbox() {
    var lightbox = document.getElementById('lightbox');
    if (!lightbox) return;

    var lightboxImg = lightbox.querySelector('.lightbox-content');
    var closeBtn = lightbox.querySelector('.lightbox-close');

    document.querySelectorAll('[data-lightbox]').forEach(function(el) {
        el.addEventListener('click', function() {
            var imgSrc = this.dataset.lightbox || this.querySelector('img').src;
            if (lightboxImg.tagName === 'IMG') {
                lightboxImg.src = imgSrc;
            }
            lightbox.classList.add('active');
            document.body.style.overflow = 'hidden';
        });
    });

    if (closeBtn) {
        closeBtn.addEventListener('click', closeLightbox);
    }

    lightbox.addEventListener('click', function(e) {
        if (e.target === lightbox) {
            closeLightbox();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeLightbox();
        }
    });

    function closeLightbox() {
        lightbox.classList.remove('active');
        document.body.style.overflow = '';
    }
}

/* Alert System */
function showAlert(type, message) {
    var existing = document.querySelector('.alert-floating');
    if (existing) existing.remove();

    var alert = document.createElement('div');
    alert.className = 'alert alert-' + type + ' alert-floating';
    alert.style.cssText = 'position:fixed;top:20px;right:20px;z-index:10001;max-width:400px;animation:slideIn 0.3s ease;';
    alert.innerHTML = '<span>' + message + '</span>';

    document.body.appendChild(alert);

    setTimeout(function() {
        alert.style.animation = 'slideOut 0.3s ease';
        setTimeout(function() { alert.remove(); }, 300);
    }, 5000);
}

/* CSS Animation injection */
var style = document.createElement('style');
style.textContent = '@keyframes slideIn{from{transform:translateX(100%);opacity:0}to{transform:translateX(0);opacity:1}}@keyframes slideOut{from{transform:translateX(0);opacity:1}to{transform:translateX(100%);opacity:0}}@keyframes fadeIn{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:translateY(0)}}';
document.head.appendChild(style);

/* Utility: Get URL parameters */
function getUrlParam(param) {
    var urlParams = new URLSearchParams(window.location.search);
    return urlParams.get(param);
}

/* Track lead source from URL */
function getLeadSource() {
    var source = getUrlParam('utm_source');
    if (source) {
        switch(source.toLowerCase()) {
            case 'facebook': return 'Facebook Ads';
            case 'google': return 'Google Ads';
            case 'whatsapp': return 'WhatsApp';
            default: return source;
        }
    }
    return 'Website';
}
