/**
 * JM Marble - Admin Dashboard JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {
    initSidebarToggle();
    initLeadManagement();
    initProductManagement();
    initQuotationGenerator();
    initReminders();
    initModals();
    initTableSearch();
    initTableFilters();
});

/* Sidebar Toggle */
function initSidebarToggle() {
    var toggle = document.querySelector('.sidebar-toggle');
    var sidebar = document.querySelector('.admin-sidebar');

    if (!toggle || !sidebar) return;

    toggle.addEventListener('click', function() {
        sidebar.classList.toggle('active');
    });

    document.addEventListener('click', function(e) {
        if (window.innerWidth <= 992 && sidebar.classList.contains('active')) {
            if (!sidebar.contains(e.target) && !toggle.contains(e.target)) {
                sidebar.classList.remove('active');
            }
        }
    });
}

/* Lead Management */
function initLeadManagement() {
    // Status update
    document.querySelectorAll('.lead-status-select').forEach(function(select) {
        select.addEventListener('change', function() {
            var leadId = this.dataset.leadId;
            updateLeadStatus(leadId, this.value);
        });
    });
}

function updateLeadStatus(leadId, status) {
    fetch('/admin/api/leads.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'update_status', lead_id: leadId, status: status })
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.success) {
            showAdminAlert('success', 'Lead status updated successfully');
            var badge = document.querySelector('#lead-badge-' + leadId);
            if (badge) {
                badge.className = 'status-badge status-' + getStatusClass(status);
                badge.textContent = status;
            }
        } else {
            showAdminAlert('error', data.message || 'Failed to update status');
        }
    })
    .catch(function() {
        showAdminAlert('error', 'Network error');
    });
}

function getStatusClass(status) {
    var map = {
        'New Lead': 'new',
        'Contacted': 'contacted',
        'Quotation Sent': 'quotation',
        'Negotiation': 'negotiation',
        'Order Confirmed': 'confirmed',
        'Lost': 'lost'
    };
    return map[status] || 'new';
}

function viewLead(leadId) {
    fetch('/admin/api/leads.php?action=get&id=' + leadId)
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.success) {
            showLeadDetailModal(data.lead, data.notes, data.reminders);
        }
    });
}

function showLeadDetailModal(lead, notes, reminders) {
    var modal = document.getElementById('leadDetailModal');
    if (!modal) return;

    var body = modal.querySelector('.modal-body');
    var notesHtml = '';
    if (notes && notes.length > 0) {
        notes.forEach(function(n) {
            notesHtml += '<div class="note-item"><p>' + escapeHtml(n.note) + '</p><span class="note-date">' + n.created_at + '</span></div>';
        });
    } else {
        notesHtml = '<p style="color:var(--gray);font-size:0.9rem;">No notes yet</p>';
    }

    var remindersHtml = '';
    if (reminders && reminders.length > 0) {
        reminders.forEach(function(r) {
            var cls = r.is_completed ? ' completed' : '';
            remindersHtml += '<div class="reminder-item' + cls + '">' +
                '<input type="checkbox" class="reminder-check" data-id="' + r.id + '"' + (r.is_completed ? ' checked' : '') + '>' +
                '<span class="reminder-text">' + escapeHtml(r.reminder_text || '') + '</span>' +
                '<span class="reminder-date">' + r.reminder_date + '</span></div>';
        });
    } else {
        remindersHtml = '<p style="color:var(--gray);font-size:0.9rem;">No reminders set</p>';
    }

    body.innerHTML = '<div class="lead-detail">' +
        '<div class="lead-detail-item"><label>Customer Name</label><span>' + escapeHtml(lead.customer_name) + '</span></div>' +
        '<div class="lead-detail-item"><label>Phone</label><span><a href="tel:' + lead.phone + '">' + escapeHtml(lead.phone) + '</a></span></div>' +
        '<div class="lead-detail-item"><label>City</label><span>' + escapeHtml(lead.city || 'N/A') + '</span></div>' +
        '<div class="lead-detail-item"><label>Requirement</label><span>' + escapeHtml(lead.requirement || 'N/A') + '</span></div>' +
        '<div class="lead-detail-item"><label>Source</label><span>' + escapeHtml(lead.lead_source || 'Website') + '</span></div>' +
        '<div class="lead-detail-item"><label>Status</label><span class="status-badge status-' + getStatusClass(lead.status) + '">' + escapeHtml(lead.status) + '</span></div>' +
        '<div class="lead-detail-item" style="grid-column:1/-1"><label>Date</label><span>' + lead.created_at + '</span></div>' +
        (lead.message ? '<div class="lead-detail-item" style="grid-column:1/-1"><label>Message</label><span>' + escapeHtml(lead.message) + '</span></div>' : '') +
        '</div>' +
        '<div class="notes-section"><h4>Notes</h4>' + notesHtml +
        '<div class="note-input"><input type="text" id="newNote" placeholder="Add a note..."><button class="btn btn-sm btn-primary" onclick="addNote(' + lead.id + ')">Add</button></div></div>' +
        '<div class="notes-section"><h4>Reminders</h4>' + remindersHtml +
        '<div class="note-input" style="margin-top:10px"><input type="date" id="reminderDate"><input type="text" id="reminderText" placeholder="Reminder note..."><button class="btn btn-sm btn-gold" onclick="addReminder(' + lead.id + ')">Set</button></div></div>';

    openModal('leadDetailModal');

    // Bind reminder checkboxes
    body.querySelectorAll('.reminder-check').forEach(function(cb) {
        cb.addEventListener('change', function() {
            toggleReminder(this.dataset.id, this.checked);
        });
    });
}

function addNote(leadId) {
    var noteInput = document.getElementById('newNote');
    var note = noteInput.value.trim();
    if (!note) return;

    fetch('/admin/api/leads.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'add_note', lead_id: leadId, note: note })
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.success) {
            showAdminAlert('success', 'Note added');
            viewLead(leadId);
        }
    });
}

function addReminder(leadId) {
    var dateInput = document.getElementById('reminderDate');
    var textInput = document.getElementById('reminderText');
    var date = dateInput.value;
    var text = textInput.value.trim();

    if (!date) {
        showAdminAlert('error', 'Please select a reminder date');
        return;
    }

    fetch('/admin/api/leads.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'add_reminder', lead_id: leadId, reminder_date: date, reminder_text: text })
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.success) {
            showAdminAlert('success', 'Reminder set');
            viewLead(leadId);
        }
    });
}

function toggleReminder(reminderId, completed) {
    fetch('/admin/api/leads.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'toggle_reminder', reminder_id: reminderId, is_completed: completed ? 1 : 0 })
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.success) {
            showAdminAlert('success', 'Reminder updated');
        }
    });
}

function deleteLead(leadId) {
    if (!confirm('Are you sure you want to delete this lead? This action cannot be undone.')) return;

    fetch('/admin/api/leads.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'delete', lead_id: leadId })
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.success) {
            showAdminAlert('success', 'Lead deleted');
            var row = document.getElementById('lead-row-' + leadId);
            if (row) row.remove();
        }
    });
}

function exportLeads() {
    window.location.href = '/admin/api/export-leads.php';
}

/* Product Management */
function initProductManagement() {
    var addProductBtn = document.getElementById('addProductBtn');
    if (addProductBtn) {
        addProductBtn.addEventListener('click', function() {
            resetProductForm();
            openModal('productModal');
        });
    }
}

function editProduct(productId) {
    fetch('/admin/api/products.php?action=get&id=' + productId)
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.success) {
            var p = data.product;
            document.getElementById('productId').value = p.id;
            document.getElementById('productName').value = p.name;
            document.getElementById('productDescription').value = p.description || '';
            document.getElementById('productCategory').value = p.category;
            document.getElementById('productSizes').value = p.sizes || '';
            document.getElementById('productFeatured').checked = p.is_featured == 1;
            document.getElementById('productTopSelling').checked = p.is_top_selling == 1;
            openModal('productModal');
        }
    });
}

function saveProduct() {
    var form = document.getElementById('productForm');
    var formData = new FormData(form);

    var productId = document.getElementById('productId').value;
    formData.append('action', productId ? 'update' : 'create');

    fetch('/admin/api/products.php', {
        method: 'POST',
        body: formData
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.success) {
            showAdminAlert('success', 'Product saved successfully');
            closeModal('productModal');
            setTimeout(function() { location.reload(); }, 800);
        } else {
            showAdminAlert('error', data.message || 'Failed to save product');
        }
    });
}

function deleteProduct(productId) {
    if (!confirm('Are you sure you want to delete this product?')) return;

    fetch('/admin/api/products.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'delete', product_id: productId })
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.success) {
            showAdminAlert('success', 'Product deleted');
            var row = document.getElementById('product-row-' + productId);
            if (row) row.remove();
        }
    });
}

function resetProductForm() {
    var form = document.getElementById('productForm');
    if (form) {
        form.reset();
        document.getElementById('productId').value = '';
    }
}

/* Quotation Generator */
function initQuotationGenerator() {
    var addItemBtn = document.getElementById('addQuotationItem');
    if (addItemBtn) {
        addItemBtn.addEventListener('click', addQuotationRow);
    }
    calculateQuotationTotal();
}

function addQuotationRow() {
    var tbody = document.getElementById('quotationItemsBody');
    if (!tbody) return;

    var rowCount = tbody.rows.length + 1;
    var row = tbody.insertRow();
    row.innerHTML = '<td>' + rowCount + '</td>' +
        '<td><input type="text" name="items[' + rowCount + '][name]" placeholder="Product name" required></td>' +
        '<td><input type="text" name="items[' + rowCount + '][size]" placeholder="Size"></td>' +
        '<td><input type="number" name="items[' + rowCount + '][qty]" value="1" min="1" onchange="calculateQuotationTotal()"></td>' +
        '<td><input type="number" name="items[' + rowCount + '][price]" value="0" min="0" step="0.01" onchange="calculateQuotationTotal()"></td>' +
        '<td class="item-total">0.00</td>' +
        '<td><button type="button" class="action-btn action-btn-delete" onclick="removeQuotationRow(this)">&#10005;</button></td>';
}

function removeQuotationRow(btn) {
    var row = btn.closest('tr');
    row.remove();
    calculateQuotationTotal();
}

function calculateQuotationTotal() {
    var tbody = document.getElementById('quotationItemsBody');
    if (!tbody) return;

    var subtotal = 0;
    var rows = tbody.querySelectorAll('tr');

    rows.forEach(function(row) {
        var qty = parseFloat(row.querySelector('input[name*="qty"]').value) || 0;
        var price = parseFloat(row.querySelector('input[name*="price"]').value) || 0;
        var itemTotal = qty * price;
        row.querySelector('.item-total').textContent = itemTotal.toFixed(2);
        subtotal += itemTotal;
    });

    var transportInput = document.getElementById('transportCharges');
    var transport = transportInput ? parseFloat(transportInput.value) || 0 : 0;
    var total = subtotal + transport;

    var subtotalEl = document.getElementById('quotationSubtotal');
    var totalEl = document.getElementById('quotationTotal');

    if (subtotalEl) subtotalEl.textContent = subtotal.toFixed(2);
    if (totalEl) totalEl.textContent = total.toFixed(2);
}

function generateQuotation() {
    var form = document.getElementById('quotationForm');
    if (!form) return;

    var formData = new FormData(form);
    formData.append('action', 'generate');

    fetch('/admin/api/quotations.php', {
        method: 'POST',
        body: formData
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.success) {
            showAdminAlert('success', 'Quotation generated successfully');
            if (data.quotation_id) {
                setTimeout(function() {
                    downloadQuotation(data.quotation_id);
                }, 500);
            }
        } else {
            showAdminAlert('error', data.message || 'Failed to generate quotation');
        }
    });
}

function downloadQuotation(quotationId) {
    window.open('/admin/api/quotation-pdf.php?id=' + quotationId, '_blank');
}

/* Reminders */
function initReminders() {
    // Loaded with page
}

/* Table Search */
function initTableSearch() {
    var searchInput = document.querySelector('.table-search');
    if (!searchInput) return;

    searchInput.addEventListener('input', function() {
        var query = this.value.toLowerCase();
        var table = document.querySelector('.admin-table tbody');
        if (!table) return;

        table.querySelectorAll('tr').forEach(function(row) {
            var text = row.textContent.toLowerCase();
            row.style.display = text.includes(query) ? '' : 'none';
        });
    });
}

/* Table Filters */
function initTableFilters() {
    document.querySelectorAll('.table-filter').forEach(function(filter) {
        filter.addEventListener('change', function() {
            applyFilters();
        });
    });
}

function applyFilters() {
    var filters = {};
    document.querySelectorAll('.table-filter').forEach(function(f) {
        if (f.value) {
            filters[f.dataset.filterKey] = f.value;
        }
    });

    var params = new URLSearchParams(window.location.search);
    Object.keys(filters).forEach(function(key) {
        if (filters[key]) {
            params.set(key, filters[key]);
        } else {
            params.delete(key);
        }
    });

    window.location.search = params.toString();
}

/* Modals */
function initModals() {
    document.querySelectorAll('.modal-close').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var modal = this.closest('.modal-overlay');
            if (modal) modal.classList.remove('active');
        });
    });

    document.querySelectorAll('.modal-overlay').forEach(function(overlay) {
        overlay.addEventListener('click', function(e) {
            if (e.target === overlay) {
                overlay.classList.remove('active');
            }
        });
    });
}

function openModal(id) {
    var modal = document.getElementById(id);
    if (modal) modal.classList.add('active');
}

function closeModal(id) {
    var modal = document.getElementById(id);
    if (modal) modal.classList.remove('active');
}

/* Admin Alert */
function showAdminAlert(type, message) {
    var existing = document.querySelector('.admin-alert-floating');
    if (existing) existing.remove();

    var alert = document.createElement('div');
    alert.className = 'alert alert-' + type + ' admin-alert-floating';
    alert.style.cssText = 'position:fixed;top:20px;right:20px;z-index:10001;max-width:400px;animation:slideIn 0.3s ease;';
    alert.innerHTML = '<span>' + message + '</span>';
    document.body.appendChild(alert);

    setTimeout(function() {
        alert.style.animation = 'slideOut 0.3s ease';
        setTimeout(function() { alert.remove(); }, 300);
    }, 4000);
}

/* Utility */
function escapeHtml(text) {
    if (!text) return '';
    var div = document.createElement('div');
    div.appendChild(document.createTextNode(text));
    return div.innerHTML;
}

/* CSS Animations */
var style = document.createElement('style');
style.textContent = '@keyframes slideIn{from{transform:translateX(100%);opacity:0}to{transform:translateX(0);opacity:1}}@keyframes slideOut{from{transform:translateX(0);opacity:1}to{transform:translateX(100%);opacity:0}}';
document.head.appendChild(style);
