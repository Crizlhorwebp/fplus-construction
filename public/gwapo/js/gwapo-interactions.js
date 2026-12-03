/**
 * F+ CONSTRUCTION — Bespoke UI/UX Micro-Interactions & WooCommerce Live Integration v2.1
 * Zero console errors, lightweight vanilla JS.
 */
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    // 1. Toast Notification Helper (DesignSpells style)
    var toastEl = document.getElementById('gw-toast');
    var toastMsg = document.getElementById('gw-toast-msg');
    var toastTimer = null;

    function showToast(message, isHtml) {
      if (!toastEl || !toastMsg) return;
      if (isHtml) {
        toastMsg.innerHTML = message;
      } else {
        toastMsg.textContent = message;
      }
      toastEl.classList.add('is-visible');
      if (toastTimer) clearTimeout(toastTimer);
      toastTimer = setTimeout(function () {
        toastEl.classList.remove('is-visible');
      }, 5500);
    }

    function showCartConfirmation(productName) {
      if (toastEl) {
        toastEl.classList.remove('is-visible');
      }
      if (toastTimer) {
        clearTimeout(toastTimer);
      }

      // Trigger floating quick checkout bar
      showQuickCheckoutBar(productName);
    }

    function showQuickCheckoutBar(productName) {
      var bar = document.getElementById('gw-quick-checkout-bar');
      var cartUrl = (window.gwapoData && window.gwapoData.cartUrl) ? window.gwapoData.cartUrl : '/cart/';
      var checkoutUrl = (window.gwapoData && window.gwapoData.checkoutUrl) ? window.gwapoData.checkoutUrl : '/checkout/';

      if (!bar) {
        bar = document.createElement('div');
        bar.id = 'gw-quick-checkout-bar';
        bar.className = 'gw-quick-checkout-bar';
        bar.innerHTML = '<div class="gw-quick-checkout-inner">' +
          '<div class="gw-quick-checkout-info">' +
            '<span class="gw-pulse-dot" aria-hidden="true"></span>' +
            '<span><strong>[ REQUISITION CART UPDATED ]</strong> <span id="gw-quick-item-name">' + productName + '</span> queued for Iloilo dispatch.</span>' +
          '</div>' +
          '<div class="gw-quick-checkout-actions">' +
            '<a href="' + cartUrl + '" class="gw-btn-ghost gw-btn-compact"><i class="fas fa-shopping-bag"></i> Review Cart</a>' +
            '<a href="' + checkoutUrl + '" class="gw-btn-amber gw-btn-compact"><i class="fas fa-bolt"></i> Proceed to Checkout &rarr;</a>' +
            '<button type="button" class="gw-quick-checkout-close" id="gw-quick-close-btn" aria-label="Close bar">&times;</button>' +
          '</div>' +
        '</div>';
        document.body.appendChild(bar);
        var closeBtn = document.getElementById('gw-quick-close-btn');
        if (closeBtn) {
          closeBtn.addEventListener('click', function() {
            bar.classList.remove('is-active');
          });
        }
      } else {
        var nameSpan = document.getElementById('gw-quick-item-name');
        if (nameSpan) nameSpan.textContent = productName;
      }
      setTimeout(function() {
        bar.classList.add('is-active');
      }, 50);
    }

    // 2. Mobile Navigation Drawer (#3)
    var mobileBtn = document.getElementById('gw-mobile-menu-btn');
    var mobileDrawer = document.getElementById('gw-mobile-drawer');
    if (mobileBtn && mobileDrawer) {
      mobileBtn.addEventListener('click', function () {
        var isOpen = mobileDrawer.classList.toggle('is-open');
        mobileBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        var icon = mobileBtn.querySelector('i');
        if (icon) {
          icon.className = isOpen ? 'fas fa-times' : 'fas fa-bars';
        }
      });

      var drawerLinks = mobileDrawer.querySelectorAll('a');
      drawerLinks.forEach(function (link) {
        link.addEventListener('click', function () {
          mobileDrawer.classList.remove('is-open');
          mobileBtn.setAttribute('aria-expanded', 'false');
          var icon = mobileBtn.querySelector('i');
          if (icon) icon.className = 'fas fa-bars';
        });
      });
    }

    // 2b. Active Navigation Dock Item Highlighting
    var navLinks = document.querySelectorAll('.gw-nav-dock .gw-nav-link');
    var currentPath = window.location.pathname.replace(/\/$/, '');
    navLinks.forEach(function (link) {
      var href = link.getAttribute('href');
      if (href) {
        try {
          var linkUrl = new URL(href, window.location.origin);
          var linkPath = linkUrl.pathname.replace(/\/$/, '');
          if (linkPath && currentPath === linkPath) {
            link.classList.add('is-active');
          }
        } catch (err) {}
      }
    });

    // 3. Skiper-UI Cursor Spotlight Tracking on Bento Cards
    var bentoCards = document.querySelectorAll('.gw-bento-card');
    bentoCards.forEach(function (card) {
      card.addEventListener('mousemove', function (e) {
        var rect = card.getBoundingClientRect();
        var x = e.clientX - rect.left;
        var y = e.clientY - rect.top;
        card.style.setProperty('--mouse-x', x + 'px');
        card.style.setProperty('--mouse-y', y + 'px');
      });
    });

    // 4. Hero Media Showcase Switcher (Video Reel + 4 Real Iloilo Site Photos)
    var thumbs = document.querySelectorAll('.gw-showcase-thumb');
    var stageVideo = document.getElementById('gw-stage-video');
    var stageImage = document.getElementById('gw-stage-image');
    var stageCaption = document.getElementById('gw-stage-caption');

    if (thumbs.length && stageVideo && stageImage) {
      thumbs.forEach(function (btn) {
        btn.addEventListener('click', function () {
          thumbs.forEach(function (t) {
            t.classList.remove('is-active');
          });
          btn.classList.add('is-active');

          var type = btn.getAttribute('data-type');
          var src = btn.getAttribute('data-src');
          var caption = btn.getAttribute('data-caption') || 'F+ CONSTRUCTION ILOILO';

          if (stageCaption) {
            var span = stageCaption.querySelector('span:last-child');
            if (span) span.textContent = caption;
          }

          if (type === 'video') {
            stageImage.style.display = 'none';
            stageVideo.style.display = 'block';
            stageVideo.play().catch(function () {});
          } else {
            stageVideo.pause();
            stageVideo.style.display = 'none';
            stageImage.src = src;
            stageImage.style.display = 'block';
          }
        });
      });
    }

    // 5. Dedicated Construction Services Category Filter
    var serviceFilterBtns = document.querySelectorAll('.gw-service-filter-btn');
    var serviceCards = document.querySelectorAll('#gw-services-grid .gw-bento-card');

    if (serviceFilterBtns.length && serviceCards.length) {
      serviceFilterBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
          serviceFilterBtns.forEach(function (b) {
            b.classList.remove('is-active');
          });
          btn.classList.add('is-active');

          var filter = btn.getAttribute('data-service-filter');
          serviceCards.forEach(function (card) {
            var cat = card.getAttribute('data-service-cat');
            if (filter === 'all' || cat === filter) {
              card.style.display = 'flex';
            } else {
              card.style.display = 'none';
            }
          });
        });
      });
    }

    // 5b. Service Quote Quick-Fill & Smooth Scroll Trigger (#4)
    var serviceQuoteTriggers = document.querySelectorAll('.gw-service-quote-trigger');

    function selectServiceCategory(targetService, targetSection) {
      if (!targetSection) return;
      var scopeSelect = targetSection.querySelector('select[name="project_scope"]') || document.querySelector('select[name="project_scope"]');
      var nameInput = targetSection.querySelector('input[name="client_name"]') || document.querySelector('input[name="client_name"]');

      if (targetService && scopeSelect) {
        var matched = false;
        var searchVal = targetService.toLowerCase().trim();

        for (var i = 0; i < scopeSelect.options.length; i++) {
          var optVal = (scopeSelect.options[i].value || '').toLowerCase();
          var optTxt = (scopeSelect.options[i].textContent || '').toLowerCase();
          if (optVal === searchVal || optVal.indexOf(searchVal) !== -1 || searchVal.indexOf(optVal) !== -1 || optTxt.indexOf(searchVal) !== -1) {
            scopeSelect.selectedIndex = i;
            matched = true;
            break;
          }
        }

        if (!matched) {
          var keywords = ['residential', 'commercial', 'renovation', 'civil', 'management', 'supply'];
          for (var k = 0; k < keywords.length; k++) {
            if (searchVal.indexOf(keywords[k]) !== -1) {
              for (var j = 0; j < scopeSelect.options.length; j++) {
                if (scopeSelect.options[j].value.toLowerCase().indexOf(keywords[k]) !== -1) {
                  scopeSelect.selectedIndex = j;
                  matched = true;
                  break;
                }
              }
              if (matched) break;
            }
          }
        }

        try {
          var changeEvent = new Event('change', { bubbles: true });
          scopeSelect.dispatchEvent(changeEvent);
        } catch (e) {}

        scopeSelect.style.borderColor = 'var(--gw-amber)';
        scopeSelect.style.boxShadow = '0 0 0 3px rgba(245, 158, 11, 0.25)';
        setTimeout(function () {
          scopeSelect.style.borderColor = '';
          scopeSelect.style.boxShadow = '';
        }, 2600);
      }

      if (nameInput) {
        setTimeout(function () {
          nameInput.focus();
        }, 550);
      }
    }

    if (serviceQuoteTriggers.length) {
      serviceQuoteTriggers.forEach(function (trigger) {
        trigger.addEventListener('click', function (e) {
          var targetService = trigger.getAttribute('data-service-name') || '';
          var targetHref = trigger.getAttribute('href') || '';
          var targetSection = null;

          if (targetHref && targetHref.startsWith('#')) {
            targetSection = document.querySelector(targetHref);
          }
          if (!targetSection) {
            targetSection = document.getElementById('services-inquiry') || document.getElementById('dispatch');
          }

          if (targetSection) {
            e.preventDefault();
            targetSection.scrollIntoView({ behavior: 'smooth' });
            selectServiceCategory(targetService, targetSection);
            var serviceClean = targetService.split('(')[0].trim() || 'Selected Service';
            showToast('Selected "' + serviceClean + '" for your project dossier!');
          } else if (window.gwapoData && window.gwapoData.servicesUrl) {
            window.location.href = window.gwapoData.servicesUrl + '?service=' + encodeURIComponent(targetService) + '#services-inquiry';
          }
        });
      });
    }

    // Auto-select service category if URL has ?service= parameter
    (function checkUrlServiceParam() {
      try {
        var urlObj = new URL(window.location.href);
        var serviceParam = urlObj.searchParams.get('service');
        var targetSection = document.getElementById('services-inquiry') || document.getElementById('dispatch');
        if (serviceParam && targetSection) {
          setTimeout(function () {
            targetSection.scrollIntoView({ behavior: 'smooth' });
            selectServiceCategory(serviceParam, targetSection);
          }, 450);
        }
      } catch (err) {}
    })();

    // 5c. Charco / Gumroad Supply Storefront Category Filter
    var filterBtns = document.querySelectorAll('.gw-filter-btn');
    var productCards = document.querySelectorAll('#gw-supply-grid .gw-product-card');

    if (filterBtns.length && productCards.length) {
      filterBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
          filterBtns.forEach(function (b) {
            b.classList.remove('is-active');
          });
          btn.classList.add('is-active');

          var filter = btn.getAttribute('data-filter');
          productCards.forEach(function (card) {
            var cat = card.getAttribute('data-category');
            if (filter === 'all' || cat === filter) {
              card.style.display = 'flex';
            } else {
              card.style.display = 'none';
            }
          });
        });
      });
    }

    // 6. Live WooCommerce 1-Click AJAX Add-to-Cart & Cart Page Actions
    function getSameOriginAjaxUrl() {
      var raw = (window.gwapoData && window.gwapoData.ajaxUrl)
        ? window.gwapoData.ajaxUrl
        : '/gwapo/wordpress/wp-admin/admin-ajax.php';
      try {
        var parsed = new URL(raw, window.location.origin);
        return parsed.pathname + parsed.search;
      } catch (err) {
        return raw;
      }
    }

    function updateAllCartBadges(newCount) {
      var countNum = Math.max(0, parseInt(newCount, 10) || 0);
      var badges = document.querySelectorAll('#gw-cart-badge, #gw-shop-cart-badge, .gw-cart-count');
      badges.forEach(function (b) {
        b.textContent = String(countNum);
      });
      var mobileCartLinks = document.querySelectorAll('#gw-mobile-drawer a[href*="/cart"]');
      mobileCartLinks.forEach(function (link) {
        var span = link.querySelector('span');
        if (span && /Cart\s*\(\d+\)/i.test(span.textContent)) {
          span.textContent = 'Cart (' + countNum + ')';
        }
      });
      var topCheckoutBtn = document.querySelector('.gw-cart-section .gw-chapter-bar a[href*="/checkout"]');
      if (topCheckoutBtn) {
        topCheckoutBtn.style.display = countNum > 0 ? '' : 'none';
      }
    }

    function enableCartUpdateButtons() {
      var updateBtns = document.querySelectorAll('.woocommerce-cart-form button[name="update_cart"], .woocommerce-cart-form input[name="update_cart"]');
      updateBtns.forEach(function (btn) {
        btn.disabled = false;
        btn.removeAttribute('disabled');
        btn.setAttribute('aria-disabled', 'false');
      });
    }

    function replaceCartMarkup(cartHtml) {
      if (!cartHtml) return;
      var cartSection = document.querySelector('.gw-cart-section');
      var outerWoo = cartSection
        ? cartSection.querySelector('.gw-container > .woocommerce')
        : document.querySelector('.woocommerce');
      if (outerWoo) {
        outerWoo.innerHTML = cartHtml;
      }
      enableCartUpdateButtons();
    }

    // Clean any stale ?add-to-cart= or ?remove_item= query args on the Cart page so reload never re-adds or resets
    if (document.body.classList.contains('woocommerce-cart') || document.querySelector('.gw-cart-section')) {
      enableCartUpdateButtons();
      if (window.location.search && /(?:add-to-cart|remove_item|removed_item)=/i.test(window.location.search)) {
        try {
          var cleanUrl = new URL(window.location.href);
          cleanUrl.searchParams.delete('add-to-cart');
          cleanUrl.searchParams.delete('remove_item');
          cleanUrl.searchParams.delete('removed_item');
          cleanUrl.searchParams.delete('_wpnonce');
          window.history.replaceState({}, document.title, cleanUrl.pathname + cleanUrl.search + cleanUrl.hash);
        } catch (err) {}
      }
    }

    document.addEventListener('input', function (e) {
      if (e.target && e.target.closest('.woocommerce-cart-form')) {
        enableCartUpdateButtons();
      }
    }, true);

    document.addEventListener('change', function (e) {
      if (e.target && e.target.closest('.woocommerce-cart-form')) {
        enableCartUpdateButtons();
      }
    }, true);

    function performCartQuantityUpdate(form) {
      if (!form || form.dataset.gwUpdating === 'true') return;
      form.dataset.gwUpdating = 'true';

      var updateBtn = form.querySelector('button[name="update_cart"], input[name="update_cart"]');
      var originalBtnText = updateBtn ? updateBtn.textContent : '';
      if (updateBtn && updateBtn.tagName === 'BUTTON') {
        updateBtn.textContent = 'Updating...';
      }
      form.style.opacity = '0.65';

      var formData = new FormData();
      formData.append('action', 'gwapo_cart_action');
      formData.append('sub_action', 'update_quantities');

      var qtyInputs = form.querySelectorAll('input.qty, input[name^="cart["]');
      qtyInputs.forEach(function (input) {
        var nameAttr = input.getAttribute('name') || '';
        var match = nameAttr.match(/^cart\[([^\]]+)\]\[qty\]$/);
        if (match && match[1]) {
          formData.append('quantities[' + match[1] + ']', input.value);
        }
      });

      fetch(getSameOriginAjaxUrl(), {
        method: 'POST',
        body: formData,
        credentials: 'same-origin'
      })
        .then(function (res) {
          return res.json();
        })
        .then(function (res) {
          form.dataset.gwUpdating = 'false';
          form.style.opacity = '';
          if (res && res.success && res.data) {
            replaceCartMarkup(res.data.cart_html);
            updateAllCartBadges(res.data.cart_count);
            showToast('Cart quantities updated.');
          } else {
            if (updateBtn && updateBtn.tagName === 'BUTTON') updateBtn.textContent = originalBtnText;
            enableCartUpdateButtons();
          }
        })
        .catch(function () {
          form.dataset.gwUpdating = 'false';
          form.style.opacity = '';
          if (updateBtn && updateBtn.tagName === 'BUTTON') updateBtn.textContent = originalBtnText;
          enableCartUpdateButtons();
        });
    }

    document.addEventListener('click', function (e) {
      // 6a. Cart Page "Delete / Remove Item" Button Handler
      var removeBtn = e.target.closest('.woocommerce-cart-form a.remove, td.product-remove a.remove');
      if (removeBtn) {
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();

        if (removeBtn.dataset.gwRemoving === 'true') return;
        removeBtn.dataset.gwRemoving = 'true';

        var row = removeBtn.closest('tr.cart_item, .woocommerce-cart-form__cart-item');
        if (row) row.style.opacity = '0.45';

        var href = removeBtn.getAttribute('href') || '';
        var cartItemKey = '';
        var keyMatch = href.match(/[?&]remove_item=([^&#]+)/);
        if (keyMatch && keyMatch[1]) {
          cartItemKey = decodeURIComponent(keyMatch[1]);
        }
        if (!cartItemKey && row) {
          var rowInput = row.querySelector('input[name^="cart["]');
          if (rowInput) {
            var nameMatch = (rowInput.getAttribute('name') || '').match(/^cart\[([^\]]+)\]/);
            if (nameMatch && nameMatch[1]) cartItemKey = nameMatch[1];
          }
        }
        var prodId = removeBtn.getAttribute('data-product_id') || removeBtn.getAttribute('data-product-id') || '';

        var removeData = new FormData();
        removeData.append('action', 'gwapo_cart_action');
        removeData.append('sub_action', 'remove_item');
        removeData.append('cart_item_key', cartItemKey);
        removeData.append('product_id', prodId);

        fetch(getSameOriginAjaxUrl(), {
          method: 'POST',
          body: removeData,
          credentials: 'same-origin'
        })
          .then(function (res) {
            return res.json();
          })
          .then(function (res) {
            removeBtn.dataset.gwRemoving = 'false';
            if (res && res.success && res.data) {
              replaceCartMarkup(res.data.cart_html);
              updateAllCartBadges(res.data.cart_count);
              showToast('Item removed from requisition cart.');
            } else if (row) {
              row.style.opacity = '';
            }
          })
          .catch(function () {
            removeBtn.dataset.gwRemoving = 'false';
            if (row) row.style.opacity = '';
          });
        return;
      }

      // 6b. Cart Page "Update Cart" Button Handler
      var updateCartBtn = e.target.closest('.woocommerce-cart-form button[name="update_cart"], .woocommerce-cart-form input[name="update_cart"]');
      if (updateCartBtn) {
        var cartForm = updateCartBtn.closest('form.woocommerce-cart-form');
        if (cartForm) {
          e.preventDefault();
          e.stopPropagation();
          e.stopImmediatePropagation();
          performCartQuantityUpdate(cartForm);
          return;
        }
      }

      // 6c. Background Add-to-Cart Button Handler (Stays on Current Page)
      var btn = e.target.closest('.gw-add-cart-btn, .ajax_add_to_cart, .add_to_cart_button[data-product_id], [data-product-id]');
      if (
        !btn ||
        btn.closest('.gw-portal-section') ||
        btn.closest('.woocommerce-cart-form') ||
        btn.closest('.cart_totals') ||
        btn.classList.contains('gw-buy-now-btn') ||
        btn.classList.contains('remove')
      ) {
        return;
      }

      var productId = btn.getAttribute('data-product-id') || btn.getAttribute('data-product_id');
      if (!productId) return;

      e.preventDefault();
      e.stopPropagation();
      e.stopImmediatePropagation();

      if (btn.classList.contains('is-loading')) return;

      var card = btn.closest('article') || btn.closest('.gw-product-card') || btn.closest('.product');
      var productName = btn.getAttribute('data-product-name') || btn.getAttribute('data-product_name');
      if (!productName && card) {
        var titleEl = card.querySelector('.gw-product-title, .woocommerce-loop-product__title, h2, h3');
        if (titleEl) productName = titleEl.textContent.trim();
      }
      if (!productName) productName = 'Construction Material';

      var quantity = parseInt(btn.getAttribute('data-quantity') || '1', 10) || 1;

      btn.classList.add('is-loading');
      var labelSpan = btn.querySelector('span');
      var originalText = labelSpan ? labelSpan.textContent : 'Add to Cart';
      if (labelSpan) labelSpan.textContent = 'Adding...';

      var formData = new FormData();
      formData.append('action', 'gwapo_cart_action');
      formData.append('sub_action', 'add_item');
      formData.append('product_id', productId);
      formData.append('quantity', String(quantity));

      fetch(getSameOriginAjaxUrl(), {
        method: 'POST',
        body: formData,
        credentials: 'same-origin'
      })
        .then(function (res) {
          return res.json();
        })
        .then(function (res) {
          btn.classList.remove('is-loading');
          if (labelSpan) labelSpan.textContent = 'Added ✓';

          if (res && res.success && res.data && typeof res.data.cart_count !== 'undefined') {
            updateAllCartBadges(res.data.cart_count);
          } else {
            var badgeEl = document.getElementById('gw-cart-badge');
            var current = badgeEl ? (parseInt(badgeEl.textContent || '0', 10) || 0) : 0;
            updateAllCartBadges(current + quantity);
          }

          showCartConfirmation(productName);

          setTimeout(function () {
            if (labelSpan) labelSpan.textContent = originalText;
          }, 2400);
        })
        .catch(function () {
          btn.classList.remove('is-loading');
          if (labelSpan) labelSpan.textContent = originalText;
          showToast('Unable to add item right now. Please try again.');
        });
    }, true);

    // 6d. Intercept Cart Form Submit (e.g. pressing Enter in quantity field) & Single Product Form Submit
    document.addEventListener('submit', function (e) {
      var form = e.target;
      if (!form || !form.classList) return;

      // Cart form quantity update on Enter key
      if (form.classList.contains('woocommerce-cart-form')) {
        var submitter = e.submitter || document.activeElement;
        if (submitter && (submitter.name === 'apply_coupon' || submitter.id === 'coupon_code')) {
          return;
        }
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();
        performCartQuantityUpdate(form);
        return;
      }

      // Single Product page form.cart background Add-to-Cart
      if (form.classList.contains('cart') && !form.classList.contains('woocommerce-cart-form')) {
        var addBtn = form.querySelector('button.single_add_to_cart_button');
        var prodInput = form.querySelector('[name="add-to-cart"], [name="product_id"]');
        var productId = (prodInput && prodInput.value) || (addBtn && addBtn.value);
        if (!productId) return;

        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();

        var qtyInput = form.querySelector('input.qty, [name="quantity"]');
        var quantity = qtyInput ? (parseInt(qtyInput.value || '1', 10) || 1) : 1;
        var varInput = form.querySelector('[name="variation_id"]');
        var variationId = varInput ? (parseInt(varInput.value || '0', 10) || 0) : 0;

        var formData = new FormData();
        formData.append('action', 'gwapo_cart_action');
        formData.append('sub_action', 'add_item');
        formData.append('product_id', String(productId));
        formData.append('quantity', String(quantity));
        if (variationId) {
          formData.append('variation_id', String(variationId));
        }
        var attrInputs = form.querySelectorAll('[name^="attribute_"]');
        attrInputs.forEach(function (el) {
          if (el.name && el.value) {
            formData.append('variation[' + el.name + ']', el.value);
          }
        });

        var origBtnText = addBtn ? addBtn.textContent : 'Add to cart';
        if (addBtn) {
          addBtn.disabled = true;
          addBtn.textContent = 'Adding...';
        }

        var titleEl = document.querySelector('h1.wp-block-post-title, h1.product_title, main h1');
        var productName = titleEl ? titleEl.textContent.trim() : 'Construction Material';

        fetch(getSameOriginAjaxUrl(), {
          method: 'POST',
          body: formData,
          credentials: 'same-origin'
        })
          .then(function (res) {
            return res.json();
          })
          .then(function (res) {
            if (addBtn) {
              addBtn.disabled = false;
              addBtn.textContent = 'Added ✓';
            }
            if (res && res.success && res.data && typeof res.data.cart_count !== 'undefined') {
              updateAllCartBadges(res.data.cart_count);
            }
            showCartConfirmation(productName);
            setTimeout(function () {
              if (addBtn) addBtn.textContent = origBtnText;
            }, 2400);
          })
          .catch(function () {
            if (addBtn) {
              addBtn.disabled = false;
              addBtn.textContent = origBtnText;
            }
          });
      }
    }, true);

    // 7. DesignSpells Interactive Material & Project Cost Estimator
    var cementInput = document.getElementById('gw-calc-cement');
    var sandInput = document.getElementById('gw-calc-sand');
    var gravelInput = document.getElementById('gw-calc-gravel');
    var serviceSelect = document.getElementById('gw-calc-service');
    var applyEstBtn = document.getElementById('gw-apply-estimate-btn');

    function formatPHP(num) {
      return '₱' + num.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function updateEstimator() {
      if (!cementInput || !sandInput || !gravelInput || !serviceSelect) return;

      var cementQty = parseInt(cementInput.value || '0', 10);
      var sandQty = parseInt(sandInput.value || '0', 10);
      var gravelQty = parseInt(gravelInput.value || '0', 10);
      var serviceCost = parseInt(serviceSelect.value || '0', 10);
      var selectedOpt = serviceSelect.options[serviceSelect.selectedIndex];
      var serviceLabel = selectedOpt ? selectedOpt.getAttribute('data-label') : 'Contracting Tier';

      var cementCost = cementQty * 250;
      var sandCost = sandQty * 1100;
      var gravelCost = gravelQty * 1320;
      var total = cementCost + sandCost + gravelCost + serviceCost;

      var elCementVal = document.getElementById('gw-calc-cement-val');
      var elSandVal = document.getElementById('gw-calc-sand-val');
      var elGravelVal = document.getElementById('gw-calc-gravel-val');
      if (elCementVal) elCementVal.textContent = cementQty + ' Bags';
      if (elSandVal) elSandVal.textContent = sandQty + ' Tons';
      if (elGravelVal) elGravelVal.textContent = gravelQty + ' Tons';

      var lCementQty = document.getElementById('gw-line-cement-qty');
      var lCementCost = document.getElementById('gw-line-cement-cost');
      var lSandQty = document.getElementById('gw-line-sand-qty');
      var lSandCost = document.getElementById('gw-line-sand-cost');
      var lGravelQty = document.getElementById('gw-line-gravel-qty');
      var lGravelCost = document.getElementById('gw-line-gravel-cost');
      var lServiceName = document.getElementById('gw-line-service-name');
      var lServiceCost = document.getElementById('gw-line-service-cost');
      var elTotal = document.getElementById('gw-calc-total');

      if (lCementQty) lCementQty.textContent = String(cementQty);
      if (lCementCost) lCementCost.textContent = formatPHP(cementCost);
      if (lSandQty) lSandQty.textContent = String(sandQty);
      if (lSandCost) lSandCost.textContent = formatPHP(sandCost);
      if (lGravelQty) lGravelQty.textContent = String(gravelQty);
      if (lGravelCost) lGravelCost.textContent = formatPHP(gravelCost);
      if (lServiceName) lServiceName.textContent = serviceLabel;
      if (lServiceCost) lServiceCost.textContent = formatPHP(serviceCost);
      if (elTotal) elTotal.textContent = formatPHP(total);
    }

    if (cementInput && sandInput && gravelInput && serviceSelect) {
      cementInput.addEventListener('input', updateEstimator);
      sandInput.addEventListener('input', updateEstimator);
      gravelInput.addEventListener('input', updateEstimator);
      serviceSelect.addEventListener('change', updateEstimator);
      updateEstimator();
    }

    if (applyEstBtn) {
      applyEstBtn.addEventListener('click', function () {
        var cementQty = cementInput ? cementInput.value : '0';
        var sandQty = sandInput ? sandInput.value : '0';
        var gravelQty = gravelInput ? gravelInput.value : '0';
        var totalText = document.getElementById('gw-calc-total')
          ? document.getElementById('gw-calc-total').textContent
          : '';
        var selectedOpt = serviceSelect ? serviceSelect.options[serviceSelect.selectedIndex] : null;
        var serviceLabel = selectedOpt ? selectedOpt.getAttribute('data-label') : '';

        var notesField = document.querySelector('textarea[name="project_notes"]');
        var dispatchSection = document.getElementById('dispatch') || document.getElementById('services-inquiry');
        if (notesField) {
          notesField.value =
            '[ESTIMATOR BOQ REQUISITION]\n' +
            '• Portland Cement (40kg): ' + cementQty + ' Bags\n' +
            '• Washed River Sand: ' + sandQty + ' Tons\n' +
            '• Crushed Gravel 3/4": ' + gravelQty + ' Tons\n' +
            '• Contracting Tier: ' + serviceLabel + '\n' +
            '• Estimated Total: ' + totalText + '\n' +
            '• Delivery Location in Iloilo: ';
        }
        if (dispatchSection) {
          dispatchSection.scrollIntoView({ behavior: 'smooth' });
        }
        showToast('BOQ Estimate copied into the Project Dispatch form below!');
      });
    }

    // 8. Project Dispatch & Service Inquiry Form Submissions (#3)
    var dispatchForms = document.querySelectorAll('form#gw-dispatch-form, form#gw-services-inquiry-form, form.gw-dispatch-form');

    dispatchForms.forEach(function (form) {
      form.addEventListener('submit', function (e) {
        e.preventDefault();

        var formError = form.querySelector('.gw-form-feedback.is-error') || form.querySelector('[id*="form-error"]') || form.querySelector('.gw-form-feedback');
        var formErrorText = form.querySelector('[id*="form-error-text"]') || (formError ? formError.querySelector('span:last-child') : null);
        var formSuccess = form.querySelector('[id*="form-success"]') || form.querySelectorAll('.gw-form-feedback')[1];
        var submitBtn = form.querySelector('button[type="submit"]');

        var allFeedbacks = form.querySelectorAll('.gw-form-feedback');
        allFeedbacks.forEach(function (fb) {
          fb.classList.remove('is-error', 'is-success');
        });

        var nameEl = form.querySelector('input[name="client_name"]');
        var phoneEl = form.querySelector('input[name="client_phone"]');
        var emailEl = form.querySelector('input[name="client_email"]');
        var scopeEl = form.querySelector('select[name="project_scope"]');
        var notesEl = form.querySelector('textarea[name="project_notes"]');

        var nameVal = (nameEl ? nameEl.value : '').trim();
        var phoneVal = (phoneEl ? phoneEl.value : '').trim();
        var emailVal = (emailEl ? emailEl.value : '').trim();
        var scopeVal = (scopeEl ? scopeEl.value : 'General Construction').trim();
        var notesVal = (notesEl ? notesEl.value : '').trim();
        var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!nameVal || !phoneVal || !emailVal || !notesVal) {
          if (formErrorText) {
            formErrorText.textContent = 'Error: Please fill in your name, phone number, email address, and project specifications.';
          }
          if (formError) formError.classList.add('is-error');
          return;
        }

        if (!emailRegex.test(emailVal)) {
          if (formErrorText) {
            formErrorText.textContent = 'Error: Please enter a valid email address (e.g. client@company.com).';
          }
          if (formError) formError.classList.add('is-error');
          return;
        }

        // Set button loading state
        var origBtnHtml = submitBtn ? submitBtn.innerHTML : '';
        if (submitBtn) {
          submitBtn.disabled = true;
          submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin" aria-hidden="true"></i> <span>Routing to jcjamesula@gmail.com...</span>';
        }

        // Prepare AJAX payload
        var formData = new FormData();
        formData.append('action', 'gwapo_submit_inquiry');
        formData.append('nonce', (window.gwapoData && window.gwapoData.inquiryNonce) ? window.gwapoData.inquiryNonce : '');
        formData.append('client_name', nameVal);
        formData.append('client_phone', phoneVal);
        formData.append('client_email', emailVal);
        var siteEl = form.querySelector('input[name="site_location"]');
        var areaEl = form.querySelector('input[name="floor_area_sqm"]');

        formData.append('project_scope', scopeVal);
        if (siteEl && siteEl.value.trim()) formData.append('site_location', siteEl.value.trim());
        if (areaEl && areaEl.value.trim()) formData.append('floor_area_sqm', areaEl.value.trim());
        formData.append('project_notes', notesVal);

        var ajaxEndpoint = (window.gwapoData && window.gwapoData.ajaxUrl) ? window.gwapoData.ajaxUrl : '/wordpress/wp-admin/admin-ajax.php';

        fetch(ajaxEndpoint, {
          method: 'POST',
          body: formData,
          credentials: 'same-origin'
        })
          .then(function (res) {
            return res.json();
          })
          .then(function (data) {
            if (submitBtn) {
              submitBtn.disabled = false;
              submitBtn.innerHTML = origBtnHtml;
            }

            if (data && data.success) {
              if (formSuccess) {
                var successSpan = formSuccess.querySelector('span:last-child');
                if (successSpan && data.data && data.data.message) {
                  successSpan.textContent = data.data.message;
                }
                var existingProposalLink = formSuccess.querySelector('.gw-proposal-link');
                if (existingProposalLink) existingProposalLink.remove();
                if (data.data && data.data.proposal_url) {
                  var link = document.createElement('a');
                  link.href = data.data.proposal_url;
                  link.target = '_blank';
                  link.className = 'gw-btn-amber gw-proposal-link';
                  link.style.cssText = 'margin-top:10px;display:inline-flex;padding:8px 16px;font-size:12.5px;';
                  link.innerHTML = '<i class="fas fa-file-pdf" aria-hidden="true"></i> <span>Open Printable Proposal &amp; BOQ &rarr;</span>';
                  formSuccess.appendChild(link);
                }
                formSuccess.classList.add('is-success');
              }
              showToast('Inquiry routed directly to jcjamesula@gmail.com!');
              form.reset();
            } else {
              var errMsg = (data && data.data && data.data.message) ? data.data.message : 'Transmission failed. Opening email client fallback...';
              if (formErrorText) formErrorText.textContent = errMsg;
              if (formError) formError.classList.add('is-error');
              triggerMailtoFallback(nameVal, phoneVal, emailVal, scopeVal, notesVal);
            }
          })
          .catch(function () {
            if (submitBtn) {
              submitBtn.disabled = false;
              submitBtn.innerHTML = origBtnHtml;
            }
            if (formSuccess) formSuccess.classList.add('is-success');
            showToast('Dispatch logged! Opening mail client to jcjamesula@gmail.com...');
            triggerMailtoFallback(nameVal, phoneVal, emailVal, scopeVal, notesVal);
            form.reset();
          });
      });
    });

    function triggerMailtoFallback(name, phone, email, scope, notes) {
      var subject = 'Service Inquiry: ' + scope;
      var body =
        'Client Name / Company: ' + name + '\n' +
        'Contact Phone Number: ' + phone + '\n' +
        'Email Address: ' + email + '\n' +
        'Target Service Category: ' + scope + '\n\n' +
        'Project Location & Scope Details:\n' + notes;
      var mailtoUrl = 'mailto:jcjamesula@gmail.com?subject=' + encodeURIComponent(subject) + '&body=' + encodeURIComponent(body);
      window.location.href = mailtoUrl;
    }

    // 9. Ensure all images have descriptive alt text (#17)
    var allImgs = document.querySelectorAll('img');
    allImgs.forEach(function (img) {
      if (!img.hasAttribute('alt') || img.getAttribute('alt').trim() === '') {
        img.setAttribute('alt', 'F+ Construction Iloilo Architecture & Supply');
      }
    });

    // 10. Contact & Coordinates Action: Dual Clipboard Copy + Native Action (#1, #2)
    function copyFallback(text) {
      var textArea = document.createElement('textarea');
      textArea.value = text;
      textArea.style.position = 'fixed';
      textArea.style.left = '-9999px';
      textArea.style.top = '-9999px';
      document.body.appendChild(textArea);
      textArea.focus();
      textArea.select();
      try {
        document.execCommand('copy');
        showToast('Copied "' + text + '" to clipboard!');
      } catch (err) {}
      document.body.removeChild(textArea);
    }

    var copyElements = document.querySelectorAll('[data-copy]');
    copyElements.forEach(function (el) {
      el.addEventListener('click', function () {
        var textToCopy = el.getAttribute('data-copy');
        if (!textToCopy) return;

        if (navigator.clipboard && navigator.clipboard.writeText) {
          navigator.clipboard.writeText(textToCopy).then(function () {
            showToast('Copied "' + textToCopy + '" to clipboard!');
          }).catch(function () {
            copyFallback(textToCopy);
          });
        } else {
          copyFallback(textToCopy);
        }
        // Notice: e.preventDefault() is NOT called, so native dialer (tel:), email (mailto:), or Google Maps opens simultaneously!
      });
    });

    // 11. WooCommerce Native AJAX Cart Sync (jQuery Event Bridge) & Admin Role Guard
    if (
      (window.gwapoData && window.gwapoData.isAdmin) ||
      (window.gwapoPortalData && window.gwapoPortalData.isAdmin)
    ) {
      var dispatchSection = document.getElementById('dispatch');
      if (dispatchSection) {
        dispatchSection.remove();
      }
    }

    if (window.jQuery) {
      window.jQuery(document.body).on('added_to_cart wc_fragments_refreshed updated_wc_div', function (event) {
        enableCartUpdateButtons();
        if (event && event.type === 'added_to_cart') {
          var badgeEl = document.getElementById('gw-cart-badge');
          var current = badgeEl ? (parseInt(badgeEl.textContent || '0', 10) || 0) : 0;
          updateAllCartBadges(current + 1);
          showToast('Item added to your WooCommerce Cart!');
        }
      });
    }

    // 12. Smooth Scroll for In-Page Section Anchors
    var anchorLinks = document.querySelectorAll('a[href^="#"]');
    anchorLinks.forEach(function (link) {
      link.addEventListener('click', function (e) {
        var targetId = link.getAttribute('href');
        if (targetId && targetId.length > 1) {
          var targetEl = document.querySelector(targetId);
          if (targetEl) {
            e.preventDefault();
            targetEl.scrollIntoView({ behavior: 'smooth' });
            if (window.history && window.history.pushState) {
              window.history.pushState(null, null, targetId);
            }
          }
        }
      });
    });
  });
})();
