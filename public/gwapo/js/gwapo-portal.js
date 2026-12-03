/**
 * F+ CONSTRUCTION — Client Portal & Operations Console Interactive Engine
 * Handles tabs, authentication AJAX, order tracking, printable receipt modal,
 * inventory management, order fulfillment, and service quote responses.
 */

document.addEventListener('DOMContentLoaded', function() {
  'use strict';

  // Check if we are on the portal page
  const portalSection = document.querySelector('.gw-portal-section');
  if (!portalSection && !document.querySelector('.gw-portal-hero')) {
    return;
  }

  const ajaxUrl = (typeof gwapoPortalData !== 'undefined' && gwapoPortalData.ajaxUrl) ? gwapoPortalData.ajaxUrl : '/wp-admin/admin-ajax.php';
  const nonce   = (typeof gwapoPortalData !== 'undefined' && gwapoPortalData.nonce) ? gwapoPortalData.nonce : '';

  // 1. Toast Notification Utility
  let portalToastTimer = null;
  function showToast(message, isError = false, undoType = null) {
    let toast = document.getElementById('gw-portal-toast');
    if (!toast) {
      toast = document.createElement('div');
      toast.id = 'gw-portal-toast';
      toast.className = 'gw-portal-toast';
      document.body.appendChild(toast);
    }
    toast.style.borderColor = isError ? '#ef4444' : 'var(--gw-amber, #f59e0b)';
    const undoBtnHtml = (!isError && undoType)
      ? `<button type="button" class="gw-portal-toast-undo" data-undo-type="${undoType}"><i class="fas fa-undo"></i> Undo</button>`
      : '';
    toast.innerHTML = `<i class="${isError ? 'fas fa-exclamation-triangle' : 'fas fa-check-circle'}" style="color:${isError ? '#ef4444' : 'var(--gw-amber, #f59e0b)'}"></i> <span>${message}</span>${undoBtnHtml}`;
    toast.classList.add('is-show');

    if (undoBtnHtml) {
      const toastUndoBtn = toast.querySelector('.gw-portal-toast-undo');
      if (toastUndoBtn) {
        toastUndoBtn.addEventListener('click', function() {
          performAdminUndo(undoType, toastUndoBtn);
        });
      }
    }

    if (portalToastTimer) clearTimeout(portalToastTimer);
    portalToastTimer = setTimeout(() => {
      toast.classList.remove('is-show');
    }, 5500);
  }

  function updateUndoButton(undoType, count) {
    document.querySelectorAll(`.gw-admin-undo-btn[data-undo-type="${undoType}"]`).forEach(btn => {
      const n = parseInt(count || 0, 10) || 0;
      btn.disabled = n <= 0;
      const lbl = btn.querySelector('.gw-undo-label');
      if (lbl) {
        lbl.textContent = 'Undo';
      }
    });
  }

  function performAdminUndo(undoType, triggerBtn) {
    if (!undoType) return;
    const origHtml = triggerBtn ? triggerBtn.innerHTML : '';
    if (triggerBtn) {
      triggerBtn.disabled = true;
      triggerBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Undoing...';
    }

    const formData = new FormData();
    formData.append('action', 'gwapo_portal_undo_action');
    formData.append('nonce', nonce);
    formData.append('undo_type', undoType);

    fetch(ajaxUrl, {
      method: 'POST',
      body: formData
    })
    .then(res => res.json())
    .then(data => {
      if (data.success && data.data) {
        updateUndoButton(undoType, data.data.undo_count);
        showToast(data.data.message || 'Last action reverted.');
        const url = new URL(window.location);
        if (data.data.tab) {
          url.searchParams.set('tab', data.data.tab);
        }
        window.history.replaceState({}, '', url);
        setTimeout(() => {
          window.location.href = url.toString();
        }, 600);
      } else {
        if (triggerBtn) {
          triggerBtn.disabled = false;
          triggerBtn.innerHTML = origHtml;
        }
        showToast((data.data && data.data.message) || 'Nothing to undo.', true);
      }
    })
    .catch(() => {
      if (triggerBtn) {
        triggerBtn.disabled = false;
        triggerBtn.innerHTML = origHtml;
      }
      showToast('Server error while undoing action.', true);
    });
  }

  function decrementMetric(metricId) {
    const el = document.getElementById(metricId);
    if (!el) return;
    const current = parseInt(el.textContent || '0', 10);
    if (!Number.isNaN(current) && current > 0) {
      el.textContent = String(current - 1);
    }
  }

  // 2. Tab Navigation
  const tabButtons = document.querySelectorAll('.gw-portal-tab-btn');
  const tabPanels  = document.querySelectorAll('.gw-portal-panel');

  function activateTab(tabId) {
    tabButtons.forEach(btn => {
      const match = btn.getAttribute('data-tab') === tabId;
      btn.classList.toggle('is-active', match);
    });
    tabPanels.forEach(panel => {
      const match = panel.id === `gw-tab-${tabId}`;
      panel.classList.toggle('is-active', match);
    });
  }

  tabButtons.forEach(btn => {
    btn.addEventListener('click', function(e) {
      e.preventDefault();
      const tabId = this.getAttribute('data-tab');
      activateTab(tabId);
      // Optional history push
      const url = new URL(window.location);
      url.searchParams.set('tab', tabId);
      window.history.replaceState({}, '', url);
    });
  });

  // URL query parameter for tab selection
  const urlParams = new URLSearchParams(window.location.search);
  const activeTabParam = urlParams.get('tab');
  if (activeTabParam && document.getElementById(`gw-tab-${activeTabParam}`)) {
    activateTab(activeTabParam);
  }

  // 3. Password Visibility Toggle
  document.querySelectorAll('.gw-password-toggle').forEach(btn => {
    btn.addEventListener('click', function(e) {
      e.preventDefault();
      const targetId = this.getAttribute('data-target');
      const input = document.getElementById(targetId);
      if (input) {
        if (input.type === 'password') {
          input.type = 'text';
          this.innerHTML = '<i class="fas fa-eye-slash"></i>';
        } else {
          input.type = 'password';
          this.innerHTML = '<i class="fas fa-eye"></i>';
        }
      }
    });
  });

  // 4. Modal Helpers
  function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
      modal.classList.add('is-open');
      document.body.style.overflow = 'hidden';
    }
  }

  function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
      modal.classList.remove('is-open');
      document.body.style.overflow = '';
    }
  }

  document.querySelectorAll('.gw-modal-close, .gw-modal-backdrop').forEach(el => {
    el.addEventListener('click', function(e) {
      if (e.target === this || e.target.classList.contains('gw-modal-close') || e.target.closest('.gw-modal-close')) {
        const modal = this.closest('.gw-modal-backdrop') || this;
        if (modal.classList.contains('gw-modal-backdrop')) {
          modal.classList.remove('is-open');
          document.body.style.overflow = '';
        }
      }
    });
  });

  // 5. AJAX Authentication: Login
  const loginForm = document.getElementById('gw-portal-login-form');
  if (loginForm) {
    loginForm.addEventListener('submit', function(e) {
      e.preventDefault();
      const submitBtn = this.querySelector('button[type="submit"]');
      const errorBox  = document.getElementById('gw-login-error');
      if (errorBox) errorBox.style.display = 'none';

      const originalText = submitBtn.innerHTML;
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Authenticating...';

      const formData = new FormData(this);
      formData.append('action', 'gwapo_portal_login');
      formData.append('nonce', nonce);

      fetch(ajaxUrl, {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          showToast(data.data.message || 'Authentication verified! Entering portal...');
          setTimeout(() => {
            window.location.href = data.data.redirect || window.location.href;
          }, 600);
        } else {
          submitBtn.disabled = false;
          submitBtn.innerHTML = originalText;
          if (errorBox) {
            errorBox.textContent = data.data.message || 'Authentication error. Please check your credentials.';
            errorBox.style.display = 'block';
          } else {
            showToast(data.data.message || 'Authentication failed', true);
          }
        }
      })
      .catch(err => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
        showToast('Connection interrupted. Please try again.', true);
      });
    });
  }

  // 6. AJAX Authentication: Register
  const registerForm = document.getElementById('gw-portal-register-form');
  if (registerForm) {
    registerForm.addEventListener('submit', function(e) {
      e.preventDefault();
      const submitBtn = this.querySelector('button[type="submit"]');
      const errorBox  = document.getElementById('gw-register-error');
      if (errorBox) errorBox.style.display = 'none';

      const pwd1 = this.querySelector('input[name="password"]').value;
      const pwd2 = this.querySelector('input[name="confirm_password"]').value;
      if (pwd1 !== pwd2) {
        if (errorBox) {
          errorBox.textContent = 'Passwords do not match.';
          errorBox.style.display = 'block';
        } else {
          showToast('Passwords do not match.', true);
        }
        return;
      }

      const originalText = submitBtn.innerHTML;
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating Client Dossier...';

      const formData = new FormData(this);
      formData.append('action', 'gwapo_portal_register');
      formData.append('nonce', nonce);

      fetch(ajaxUrl, {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          showToast(data.data.message || 'Account established successfully! Logging you in...');
          setTimeout(() => {
            window.location.href = data.data.redirect || window.location.href;
          }, 800);
        } else {
          submitBtn.disabled = false;
          submitBtn.innerHTML = originalText;
          if (errorBox) {
            errorBox.textContent = data.data.message || 'Registration error. Please check the provided info.';
            errorBox.style.display = 'block';
          } else {
            showToast(data.data.message || 'Registration failed', true);
          }
        }
      })
      .catch(err => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
        showToast('System unreachable. Please check connection.', true);
      });
    });
  }

  // 7. AJAX Authentication: Password Reset
  const resetForm = document.getElementById('gw-portal-reset-form');
  if (resetForm) {
    resetForm.addEventListener('submit', function(e) {
      e.preventDefault();
      const submitBtn = this.querySelector('button[type="submit"]');
      const infoBox   = document.getElementById('gw-reset-info');

      const originalText = submitBtn.innerHTML;
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Dispatched key...';

      const formData = new FormData(this);
      formData.append('action', 'gwapo_portal_reset_password');
      formData.append('nonce', nonce);

      fetch(ajaxUrl, {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
        if (infoBox) {
          infoBox.textContent = data.data.message;
          infoBox.style.color = data.success ? '#065f46' : '#991b1b';
          infoBox.style.background = data.success ? '#ecfdf5' : '#fef2f2';
          infoBox.style.borderColor = data.success ? '#a7f3d0' : '#fecaca';
          infoBox.style.display = 'block';
        }
        showToast(data.data.message, !data.success);
      })
      .catch(err => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
        showToast('Password recovery failed. Try again.', true);
      });
    });
  }

  // 8. Customer Profile Update
  const profileForm = document.getElementById('gw-portal-profile-form');
  if (profileForm) {
    profileForm.addEventListener('submit', function(e) {
      e.preventDefault();
      const submitBtn = this.querySelector('button[type="submit"]');
      const originalText = submitBtn.innerHTML;
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving Coordinates...';

      const formData = new FormData(this);
      formData.append('action', 'gwapo_portal_update_profile');
      formData.append('nonce', nonce);

      fetch(ajaxUrl, {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
        if (data.success) {
          showToast(data.data.message || 'Delivery coordinates & profile saved successfully!');
        } else {
          showToast(data.data.message || 'Failed to update profile.', true);
        }
      })
      .catch(err => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
        showToast('Network error while saving profile.', true);
      });
    });
  }

  // 9. Customer Printable Receipt Trigger
  document.querySelectorAll('.gw-view-receipt-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
      e.preventDefault();
      const receiptDataAttr = this.getAttribute('data-receipt');
      if (!receiptDataAttr) return;

      try {
        const order = JSON.parse(receiptDataAttr);
        const receiptContainer = document.getElementById('gw-receipt-modal-content');
        if (!receiptContainer) return;

        let itemsHtml = '';
        order.items.forEach(item => {
          itemsHtml += `
            <tr>
              <td><strong>${item.name}</strong></td>
              <td style="text-align:center;">${item.qty}</td>
              <td style="text-align:right;">${item.price}</td>
              <td style="text-align:right;font-weight:700;">${item.total}</td>
            </tr>
          `;
        });

        receiptContainer.innerHTML = `
          <div class="gw-receipt-print-area" id="gw-printable-area">
            <div class="gw-receipt-header">
              <div>
                <div class="gw-receipt-brand">F+ CONSTRUCTION</div>
                <div style="font-size:0.75rem;letter-spacing:0.1em;color:#6b7280;text-transform:uppercase;">Design · Build · Supply</div>
                <div style="font-size:0.8125rem;color:#4b5563;margin-top:6px;">Brgy. Ermita, Dumangas, Iloilo 5006 · 0908 782 7867</div>
              </div>
              <div style="text-align:right;">
                <div style="font-size:1.25rem;font-weight:800;font-family:var(--gw-font-mono);">RECEIPT #${order.id}</div>
                <div style="font-size:0.8125rem;color:#6b7280;margin-top:4px;">Date: ${order.date}</div>
                <div style="font-size:0.8125rem;font-weight:700;color:#059669;margin-top:2px;">STATUS: ${order.status.toUpperCase()}</div>
              </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;padding:12px 0;border-bottom:1px solid #e5e7eb;font-size:0.875rem;">
              <div>
                <div style="font-size:0.75rem;font-weight:700;color:#6b7280;text-transform:uppercase;">Client / Consignee:</div>
                <div style="font-weight:700;margin-top:2px;">${order.customer_name}</div>
                <div>${order.customer_email}</div>
                <div>${order.customer_phone}</div>
              </div>
              <div>
                <div style="font-size:0.75rem;font-weight:700;color:#6b7280;text-transform:uppercase;">Delivery Destination:</div>
                <div style="margin-top:2px;">${order.shipping_address || 'Dumangas / Iloilo Jobsite'}</div>
                <div style="margin-top:4px;"><strong>Payment Method:</strong> ${order.payment_method}</div>
              </div>
            </div>

            <table class="gw-receipt-table">
              <thead>
                <tr>
                  <th>Material / Item Description</th>
                  <th style="text-align:center;">Qty</th>
                  <th style="text-align:right;">Unit Price</th>
                  <th style="text-align:right;">Subtotal</th>
                </tr>
              </thead>
              <tbody>
                ${itemsHtml}
              </tbody>
            </table>

            <div style="display:flex;justify-content:flex-end;margin-top:16px;">
              <div style="min-width:240px;background:#f9fafb;padding:14px;border-radius:8px;border:1px solid #e5e7eb;">
                <div style="display:flex;justify-content:space-between;font-size:1.1rem;font-weight:800;">
                  <span>Grand Total:</span>
                  <span style="color:#059669;">${order.total}</span>
                </div>
              </div>
            </div>

            <div style="margin-top:24px;border-top:1px dashed #d1d5db;padding-top:14px;text-align:center;font-size:0.75rem;color:#6b7280;">
              Thank you for trusting F+ Construction. For haul scheduling or technical inquiries, contact 0908 782 7867 or jcjamesula@gmail.com.
            </div>
          </div>
        `;

        openModal('gw-receipt-modal');
      } catch (err) {
        console.error('Error parsing receipt:', err);
      }
    });
  });

  // Print button in modal
  const printModalBtn = document.getElementById('gw-print-receipt-btn');
  if (printModalBtn) {
    printModalBtn.addEventListener('click', function() {
      window.print();
    });
  }

  // 10. Administrator: Live Material Price & Stock Update
  document.querySelectorAll('.gw-admin-save-product-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
      e.preventDefault();
      const row = this.closest('tr');
      if (!row) return;

      const productId    = this.getAttribute('data-product-id');
      const regularPrice = row.querySelector('.gw-product-regular-price').value;
      const salePrice    = row.querySelector('.gw-product-sale-price') ? row.querySelector('.gw-product-sale-price').value : '';
      const stockToggle  = row.querySelector('.gw-stock-toggle');
      const stockStatus  = (stockToggle && stockToggle.checked) ? 'instock' : 'outofstock';

      const originalText = this.innerHTML;
      this.disabled = true;
      this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

      const formData = new FormData();
      formData.append('action', 'gwapo_portal_update_product');
      formData.append('nonce', nonce);
      formData.append('product_id', productId);
      formData.append('regular_price', regularPrice);
      formData.append('sale_price', salePrice);
      formData.append('stock_status', stockStatus);

      fetch(ajaxUrl, {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        this.disabled = false;
        this.innerHTML = originalText;
        if (data.success) {
          if (typeof data.data.undo_count !== 'undefined') {
            updateUndoButton('product', data.data.undo_count);
          }
          showToast(data.data.message || `Material #${productId} inventory updated.`, false, 'product');
          const stockLabel = row.querySelector('.gw-stock-label');
          if (stockLabel) {
            stockLabel.textContent = (stockStatus === 'instock') ? 'IN STOCK' : 'OUT OF STOCK';
            stockLabel.style.color = (stockStatus === 'instock') ? '#34d399' : '#f87171';
          }
        } else {
          showToast(data.data.message || 'Update failed', true);
        }
      })
      .catch(err => {
        this.disabled = false;
        this.innerHTML = originalText;
        showToast('Failed to connect to inventory backend.', true);
      });
    });
  });

  // Stock switch auto-label update
  document.querySelectorAll('.gw-stock-toggle').forEach(toggle => {
    toggle.addEventListener('change', function() {
      const row = this.closest('tr');
      if (row) {
        const label = row.querySelector('.gw-stock-label');
        if (label) {
          label.textContent = this.checked ? 'IN STOCK' : 'OUT OF STOCK';
          label.style.color = this.checked ? '#34d399' : '#f87171';
        }
      }
    });
  });

  // 11. Administrator: Add New Material Modal & Submit
  const openAddProductBtn = document.getElementById('gw-open-add-product-btn');
  if (openAddProductBtn) {
    openAddProductBtn.addEventListener('click', function(e) {
      e.preventDefault();
      openModal('gw-add-product-modal');
    });
  }

  const addProductForm = document.getElementById('gw-add-product-form');
  if (addProductForm) {
    addProductForm.addEventListener('submit', function(e) {
      e.preventDefault();
      const submitBtn = this.querySelector('button[type="submit"]');
      const originalText = submitBtn.innerHTML;
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Cataloging Material...';

      const formData = new FormData(this);
      formData.append('action', 'gwapo_portal_add_product');
      formData.append('nonce', nonce);

      fetch(ajaxUrl, {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
        if (data.success) {
          showToast(data.data.message || 'New material added to catalog!');
          closeModal('gw-add-product-modal');
          addProductForm.reset();
          setTimeout(() => {
            window.location.reload();
          }, 800);
        } else {
          showToast(data.data.message || 'Could not add material.', true);
        }
      })
      .catch(err => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
        showToast('Server error while adding material.', true);
      });
    });
  }

  // 12. Administrator: Update Order Fulfillment Status
  document.querySelectorAll('.gw-admin-save-order-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
      e.preventDefault();
      const row = this.closest('tr') || this.closest('.gw-order-admin-card');
      if (!row) return;

      const orderId     = this.getAttribute('data-order-id');
      const statusSelect = row.querySelector('.gw-order-status-select');
      const newStatus   = statusSelect ? statusSelect.value : '';

      const originalText = this.innerHTML;
      this.disabled = true;
      this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

      const formData = new FormData();
      formData.append('action', 'gwapo_portal_update_order_status');
      formData.append('nonce', nonce);
      formData.append('order_id', orderId);
      formData.append('status', newStatus);

      fetch(ajaxUrl, {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        this.disabled = false;
        this.innerHTML = originalText;
        if (data.success) {
          if (typeof data.data.undo_count !== 'undefined') {
            updateUndoButton('order', data.data.undo_count);
          }
          showToast(data.data.message || `Order #${orderId} marked as ${newStatus}.`, false, 'order');
        } else {
          showToast(data.data.message || 'Could not update order status.', true);
        }
      })
      .catch(err => {
        this.disabled = false;
        this.innerHTML = originalText;
        showToast('Order fulfillment update failed.', true);
      });
    });
  });

  // 13. Administrator: Update Service Quote Inquiry
  document.querySelectorAll('.gw-admin-save-inquiry-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
      e.preventDefault();
      const card = this.closest('.gw-inquiry-admin-card') || this.closest('tr');
      if (!card) return;

      const inquiryId   = this.getAttribute('data-inquiry-id');
      const statusSelect = card.querySelector('.gw-inquiry-status-select');
      const notesField  = card.querySelector('.gw-inquiry-admin-notes');

      const status = statusSelect ? statusSelect.value : 'Pending Review';
      const notes  = notesField ? notesField.value : '';

      const originalText = this.innerHTML;
      this.disabled = true;
      this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';

      const formData = new FormData();
      formData.append('action', 'gwapo_portal_update_inquiry');
      formData.append('nonce', nonce);
      formData.append('inquiry_id', inquiryId);
      formData.append('status', status);
      formData.append('admin_notes', notes);

      fetch(ajaxUrl, {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        this.disabled = false;
        this.innerHTML = originalText;
        if (data.success) {
          if (typeof data.data.undo_count !== 'undefined') {
            updateUndoButton('inquiry', data.data.undo_count);
          }
          showToast(data.data.message || `Inquiry #${inquiryId} updated.`, false, 'inquiry');
        } else {
          showToast(data.data.message || 'Failed to update quote inquiry.', true);
        }
      })
      .catch(err => {
        this.disabled = false;
        this.innerHTML = originalText;
        showToast('Quote server error.', true);
      });
    });
  });

  // 14. Administrator: Delete Material, Order, or Service Inquiry
  function bindAdminDelete(selector, config) {
    document.querySelectorAll(selector).forEach(btn => {
      btn.addEventListener('click', function(e) {
        e.preventDefault();
        const container = this.closest(config.containerSelector);
        const recordId  = this.getAttribute(config.idAttr);
        if (!recordId || !window.confirm(config.confirmText(this, recordId))) {
          return;
        }

        const originalText = this.innerHTML;
        this.disabled = true;
        this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

        const formData = new FormData();
        formData.append('action', config.action);
        formData.append('nonce', nonce);
        formData.append(config.paramName, recordId);

        fetch(ajaxUrl, {
          method: 'POST',
          body: formData
        })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            if (container) container.remove();
            decrementMetric(config.metricId);
            if (data.data && typeof data.data.undo_count !== 'undefined') {
              updateUndoButton(config.undoType, data.data.undo_count);
            }
            showToast((data.data && data.data.message) || config.fallbackSuccess(recordId), false, config.undoType);
          } else {
            this.disabled = false;
            this.innerHTML = originalText;
            showToast((data.data && data.data.message) || 'Delete failed.', true);
          }
        })
        .catch(() => {
          this.disabled = false;
          this.innerHTML = originalText;
          showToast('Server error while deleting record.', true);
        });
      });
    });
  }

  bindAdminDelete('.gw-admin-delete-product-btn', {
    containerSelector: 'tr',
    idAttr: 'data-product-id',
    paramName: 'product_id',
    action: 'gwapo_portal_delete_product',
    undoType: 'product',
    metricId: 'gw-metric-products',
    confirmText: (btn, id) => `Remove "${btn.getAttribute('data-product-name') || 'Material #' + id}" from catalog?`,
    fallbackSuccess: (id) => `Material #${id} removed from catalog.`,
  });

  bindAdminDelete('.gw-admin-delete-order-btn', {
    containerSelector: 'tr',
    idAttr: 'data-order-id',
    paramName: 'order_id',
    action: 'gwapo_portal_delete_order',
    undoType: 'order',
    metricId: 'gw-metric-orders',
    confirmText: (_btn, id) => `Remove Order #${id} permanently from records?`,
    fallbackSuccess: (id) => `Order #${id} removed from records.`,
  });

  bindAdminDelete('.gw-admin-delete-inquiry-btn', {
    containerSelector: '.gw-inquiry-admin-card',
    idAttr: 'data-inquiry-id',
    paramName: 'inquiry_id',
    action: 'gwapo_portal_delete_inquiry',
    undoType: 'inquiry',
    metricId: 'gw-metric-inquiries',
    confirmText: (_btn, id) => `Remove Inquiry #INQ-${id} permanently from records?`,
    fallbackSuccess: (id) => `Inquiry #INQ-${id} removed from records.`,
  });

  document.querySelectorAll('.gw-admin-undo-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
      e.preventDefault();
      if (this.disabled) return;
      performAdminUndo(this.getAttribute('data-undo-type'), this);
    });
  });

});
