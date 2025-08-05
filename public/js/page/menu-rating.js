/**
 * Menu Rating JavaScript - Compatible dengan jQuery + Main.js
 * Kedai Paparipi
 */

// Menggunakan jQuery untuk kompatibilitas dengan main.js
(function ($) {
    'use strict';

    let selectedMenuItems = [];

    // Rating text mapping
    const ratingTexts = {
        '1': 'Sangat Buruk',
        '2': 'Buruk',
        '3': 'Biasa',
        '4': 'Baik',
        '5': 'Sangat Baik'
    };

    // Debug function
    function debugLog(message, data = null) {
        console.log(`🔧 [Menu Debug]: ${message}`, data || '');
    }

    /**
     * =====================================================
     * INITIALIZATION - Compatible dengan main.js
     * =====================================================
     */
    $(document).ready(function () {
        debugLog('🚀 Initializing Menu Rating JS with jQuery...');

        // Delay initialization sedikit untuk memastikan main.js sudah load
        setTimeout(function () {
            initMenuPagination();
            initStarRating();
            initFormValidation();
            initDropdownMenu();

            debugLog('✅ Menu Rating JS initialized successfully!');
        }, 500);
    });

    /**
     * =====================================================
     * MENU PAGINATION - FIXED dengan jQuery
     * =====================================================
     */
    function initMenuPagination() {
        debugLog('Initializing menu pagination...');

        // Debug: Check containers
        const containers = [
            '#semua-menu-container',
            '#sarapan-menu-container',
            '#makanan-menu-container',
            '#minuman-menu-container'
        ];

        containers.forEach(selector => {
            const $container = $(selector);
            if ($container.length) {
                const totalMenus = $container.find('.menu-item').length;
                debugLog(`Container ${selector}: ${totalMenus} menus found`);
            } else {
                debugLog(`❌ Container ${selector} NOT FOUND!`);
            }
        });

        // Initialize display untuk setiap kategori
        initializeMenuDisplay();

        // Handle tombol "Lihat Semua" dengan event delegation
        $(document).on('click', '.btn-lihat-semua', function (e) {
            e.preventDefault();
            const kategori = $(this).data('kategori');
            debugLog(`Clicked "Lihat Semua" for: ${kategori}`);
            showAllMenus(kategori);
        });

        // Handle tombol "Lihat Lebih Sedikit" dengan event delegation  
        $(document).on('click', '.btn-lihat-sedikit', function (e) {
            e.preventDefault();
            const kategori = $(this).data('kategori');
            debugLog(`Clicked "Lihat Lebih Sedikit" for: ${kategori}`);
            showLessMenus(kategori);
        });
    }

    /**
     * Initialize menu display - hanya tampilkan 10 menu pertama di setiap tab
     */
    function initializeMenuDisplay() {
        debugLog('Initializing menu display...');

        const categories = ['semua', 'sarapan', 'makanan', 'minuman'];

        categories.forEach(kategori => {
            const containerSelector = kategori === 'semua' ? '#semua-menu-container' : `#${kategori}-menu-container`;
            const $container = $(containerSelector);

            if (!$container.length) {
                debugLog(`❌ Container ${containerSelector} not found!`);
                return;
            }

            const $allMenus = $container.find('.menu-item');
            debugLog(`${kategori}: Found ${$allMenus.length} total menus`);

            // Reset dan set index
            $allMenus.each(function (index) {
                const $menu = $(this);
                $menu.removeClass('d-none');
                $menu.attr('data-index', index);

                // Sembunyikan menu yang > 10
                if (index >= 10) {
                    $menu.addClass('d-none');
                }
            });

            // Update button visibility
            updateButtonVisibility(kategori, $allMenus.length);

            debugLog(`${kategori}: Initialized with ${Math.min($allMenus.length, 10)} visible menus`);
        });
    }

    /**
     * Update visibility tombol berdasarkan jumlah menu
     */
    function updateButtonVisibility(kategori, totalMenus) {
        const $btnLihatSemua = $(`.btn-lihat-semua[data-kategori="${kategori}"]`);
        const $btnLihatSedikit = $(`.btn-lihat-sedikit[data-kategori="${kategori}"]`);

        debugLog(`Updating buttons for ${kategori}: ${totalMenus} total menus`);

        if ($btnLihatSemua.length && $btnLihatSedikit.length) {
            if (totalMenus > 10) {
                $btnLihatSemua.removeClass('d-none');
                $btnLihatSedikit.addClass('d-none');

                // Update text dengan jumlah total
                const kategoriName = getKategoriName(kategori);
                $btnLihatSemua.text(`Lihat Semua ${kategoriName} (${totalMenus} menu)`);

                debugLog(`${kategori}: Showing "Lihat Semua" button`);
            } else {
                $btnLihatSemua.addClass('d-none');
                $btnLihatSedikit.addClass('d-none');
                debugLog(`${kategori}: Hiding buttons (≤10 menus)`);
            }
        } else {
            debugLog(`❌ Buttons not found for kategori: ${kategori}`);
        }
    }

    /**
     * Get nama kategori yang proper untuk button text
     */
    function getKategoriName(kategori) {
        const names = {
            'semua': 'Menu',
            'sarapan': 'Menu Sarapan',
            'makanan': 'Menu Makanan',
            'minuman': 'Menu Minuman'
        };
        return names[kategori] || 'Menu';
    }

    /**
     * Show all menus untuk kategori tertentu
     */
    function showAllMenus(kategori) {
        debugLog(`Showing all menus for: ${kategori}`);

        const containerSelector = kategori === 'semua' ? '#semua-menu-container' : `#${kategori}-menu-container`;
        const $container = $(containerSelector);

        if (!$container.length) {
            debugLog(`❌ Container ${containerSelector} not found!`);
            return;
        }

        // Tampilkan semua menu yang tersembunyi
        const $hiddenMenus = $container.find('.menu-item.d-none');
        debugLog(`Found ${$hiddenMenus.length} hidden menus to show`);

        // Show dengan staggered animation
        $hiddenMenus.each(function (index) {
            const $menu = $(this);
            setTimeout(() => {
                $menu.removeClass('d-none');
                $menu.addClass('fade-in-up');
            }, index * 100);
        });

        // Toggle buttons
        const $btnLihatSemua = $(`.btn-lihat-semua[data-kategori="${kategori}"]`);
        const $btnLihatSedikit = $(`.btn-lihat-sedikit[data-kategori="${kategori}"]`);

        $btnLihatSemua.addClass('d-none');
        $btnLihatSedikit.removeClass('d-none');

        // Smooth scroll ke menu baru
        setTimeout(() => {
            const $firstNewMenu = $container.find('.menu-item[data-index="10"]');
            if ($firstNewMenu.length) {
                $('html, body').animate({
                    scrollTop: $firstNewMenu.offset().top - 100
                }, 800, 'easeInOutExpo');
            }
        }, 500);

        debugLog(`✅ Showed all menus for: ${kategori}`);
    }

    /**
     * Show less menus - kembali ke 10 menu pertama
     */
    function showLessMenus(kategori) {
        debugLog(`Showing less menus for: ${kategori}`);

        const containerSelector = kategori === 'semua' ? '#semua-menu-container' : `#${kategori}-menu-container`;
        const $container = $(containerSelector);

        if (!$container.length) {
            debugLog(`❌ Container ${containerSelector} not found!`);
            return;
        }

        // Sembunyikan menu dengan index >= 10
        const $allMenus = $container.find('.menu-item');
        let hiddenCount = 0;

        $allMenus.each(function () {
            const $menu = $(this);
            const index = parseInt($menu.attr('data-index')) || 0;

            if (index >= 10) {
                $menu.addClass('fade-out-down');
                setTimeout(() => {
                    $menu.addClass('d-none').removeClass('fade-out-down fade-in-up');
                }, 400);
                hiddenCount++;
            }
        });

        // Toggle buttons
        const $btnLihatSemua = $(`.btn-lihat-semua[data-kategori="${kategori}"]`);
        const $btnLihatSedikit = $(`.btn-lihat-sedikit[data-kategori="${kategori}"]`);

        $btnLihatSedikit.addClass('d-none');
        $btnLihatSemua.removeClass('d-none');

        // Scroll ke atas tab
        setTimeout(() => {
            const tabSelector = kategori === 'semua' ? '#v-pills-semua' : `#v-pills-${kategori}`;
            const $activeTab = $(tabSelector);
            if ($activeTab.length) {
                $('html, body').animate({
                    scrollTop: $activeTab.offset().top - 100
                }, 800, 'easeInOutExpo');
            }
        }, 200);

        debugLog(`✅ Hidden ${hiddenCount} menus for: ${kategori}`);
    }

    /**
     * =====================================================
     * STAR RATING FUNCTIONALITY
     * =====================================================
     */
    function initStarRating() {
        debugLog('Initializing star rating...');

        const $starInputs = $('.star-rating input[type="radio"]');
        const $starLabels = $('.star-rating label');
        const $ratingText = $('#ratingText');

        // Handle star selection
        $starInputs.on('change', function () {
            const rating = $(this).val();
            $ratingText.text(ratingTexts[rating]);
            updateStarDisplay(rating);
            clearFieldError($(this).closest('.form-group'));
        });

        // Handle star hover
        $starLabels.on('mouseenter', function () {
            const $label = $(this);
            const rating = 5 - $starLabels.index($label);
            highlightStars(rating);
        });

        // Handle container mouse leave
        $('.star-rating').on('mouseleave', function () {
            const $checkedRating = $('.star-rating input:checked');
            if ($checkedRating.length) {
                updateStarDisplay($checkedRating.val());
            } else {
                clearStarHighlight();
            }
        });
    }

    function highlightStars(rating) {
        $('.star-rating label').each(function (index) {
            const starRating = 5 - index;
            $(this).css('color', starRating <= rating ? '#ffc107' : '#ddd');
        });
    }

    function updateStarDisplay(rating) {
        highlightStars(rating);
    }

    function clearStarHighlight() {
        $('.star-rating label').css('color', '#ddd');
    }

    /**
     * =====================================================
     * DROPDOWN MENU FUNCTIONALITY
     * =====================================================
     */
    function initDropdownMenu() {
        debugLog('Initializing dropdown menu...');

        // Toggle dropdown
        window.toggleDropdown = function () {
            $('#dropdownMenu').toggleClass('show');
        };

        // Filter options
        window.filterOptions = function () {
            const searchValue = $('#searchInput').val().toLowerCase();
            $('.option-item').each(function () {
                const name = $(this).data('name').toLowerCase();
                $(this).toggle(name.includes(searchValue));
            });
        };

        // Toggle option
        window.toggleOption = function (element) {
            const $element = $(element);
            const value = $element.data('value');
            const name = $element.data('name');
            const price = $element.data('price');
            const image = $element.data('image');

            const $checkbox = $element.find('.option-checkbox');
            const isSelected = $element.hasClass('selected');

            if (isSelected) {
                $element.removeClass('selected');
                $checkbox.removeClass('checked');
                selectedMenuItems = selectedMenuItems.filter(item => item.id !== value);
            } else {
                $element.addClass('selected');
                $checkbox.addClass('checked');
                selectedMenuItems.push({ id: value, name: name, price: price, image: image });
            }

            updateSelectedDisplay();
            updateHiddenInput();
            clearFieldError($('#menuSelect'));
        };

        // Remove selected item
        window.removeSelectedItem = function (itemId) {
            selectedMenuItems = selectedMenuItems.filter(item => item.id !== itemId);
            $(`.option-item[data-value="${itemId}"]`).removeClass('selected').find('.option-checkbox').removeClass('checked');
            updateSelectedDisplay();
            updateHiddenInput();
        };

        // Close dropdown when clicking outside
        $(document).on('click', function (event) {
            if (!$(event.target).closest('#menuSelect').length) {
                $('#dropdownMenu').removeClass('show');
            }
        });
    }

    // GANTI FUNCTION updateSelectedDisplay() dan removeSelectedItem()

    function updateSelectedDisplay() {
        const $selectedContainer = $('#selectedItems');

        if (selectedMenuItems.length === 0) {
            $selectedContainer.html('<div class="empty-state">Pilih menu...</div>');
        } else {
            const html = selectedMenuItems.map(item =>
                `<div class="selected-tag">
                <span class="tag-name">${item.name}</span>
                <button class="remove-btn" data-item-id="${item.id}" title="Hapus ${item.name}">&times;</button>
            </div>`
            ).join('');
            $selectedContainer.html(html);
        }
    }

    // FIXED: Remove selected item dengan type conversion
    window.removeSelectedItem = function (itemId) {
        debugLog(`Attempting to remove item: ${itemId} (type: ${typeof itemId})`);

        // Convert ke string untuk comparison yang konsisten
        const targetId = String(itemId);

        // Debug: log sebelum filter
        debugLog('Before filter:', selectedMenuItems.map(item => `${item.id} (${typeof item.id})`));

        // Filter dengan string comparison
        selectedMenuItems = selectedMenuItems.filter(item => String(item.id) !== targetId);

        // Debug: log setelah filter
        debugLog('After filter:', selectedMenuItems.map(item => `${item.id} (${typeof item.id})`));

        // Update checkbox di dropdown
        $(`.option-item[data-value="${targetId}"]`)
            .removeClass('selected')
            .find('.option-checkbox')
            .removeClass('checked');

        // Update display
        updateSelectedDisplay();
        updateHiddenInput();

        debugLog(`✅ Item ${itemId} removed successfully`);
    };

    // TAMBAHKAN: Event delegation untuk button remove (lebih reliable)
    function initDropdownMenu() {
        debugLog('Initializing dropdown menu...');

        // Toggle dropdown
        window.toggleDropdown = function () {
            $('#dropdownMenu').toggleClass('show');
        };

        // Filter options
        window.filterOptions = function () {
            const searchValue = $('#searchInput').val().toLowerCase();
            $('.option-item').each(function () {
                const name = $(this).data('name').toLowerCase();
                $(this).toggle(name.includes(searchValue));
            });
        };

        // Toggle option
        window.toggleOption = function (element) {
            const $element = $(element);
            const value = $element.data('value');
            const name = $element.data('name');
            const price = $element.data('price');
            const image = $element.data('image');

            const $checkbox = $element.find('.option-checkbox');
            const isSelected = $element.hasClass('selected');

            if (isSelected) {
                $element.removeClass('selected');
                $checkbox.removeClass('checked');
                selectedMenuItems = selectedMenuItems.filter(item => String(item.id) !== String(value));
            } else {
                $element.addClass('selected');
                $checkbox.addClass('checked');
                selectedMenuItems.push({ id: value, name: name, price: price, image: image });
            }

            updateSelectedDisplay();
            updateHiddenInput();
            clearFieldError($('#menuSelect'));
        };

        // EVENT DELEGATION untuk remove button (LEBIH RELIABLE)
        $(document).on('click', '.remove-btn', function (e) {
            e.preventDefault();
            e.stopPropagation();

            const itemId = $(this).data('item-id');
            debugLog(`Remove button clicked for item: ${itemId}`);

            removeSelectedItem(itemId);
        });

        // Remove selected item (BACKUP onclick function)
        window.removeSelectedItem = function (itemId) {
            debugLog(`Attempting to remove item: ${itemId} (type: ${typeof itemId})`);

            // Convert ke string untuk comparison yang konsisten
            const targetId = String(itemId);

            // Debug: log sebelum filter
            debugLog('Before filter:', selectedMenuItems.map(item => `${item.id} (${typeof item.id})`));

            // Filter dengan string comparison
            selectedMenuItems = selectedMenuItems.filter(item => String(item.id) !== targetId);

            // Debug: log setelah filter  
            debugLog('After filter:', selectedMenuItems.map(item => `${item.id} (${typeof item.id})`));

            // Update checkbox di dropdown
            $(`.option-item[data-value="${targetId}"]`)
                .removeClass('selected')
                .find('.option-checkbox')
                .removeClass('checked');

            // Update display
            updateSelectedDisplay();
            updateHiddenInput();

            debugLog(`✅ Item ${itemId} removed successfully`);
        };

        // Close dropdown when clicking outside
        $(document).on('click', function (event) {
            if (!$(event.target).closest('#menuSelect').length) {
                $('#dropdownMenu').removeClass('show');
            }
        });
    }

    function updateHiddenInput() {
        $('#selectedMenus').val(JSON.stringify(selectedMenuItems.map(item => item.id)));
    }

    /**
     * =====================================================
     * FORM VALIDATION & SUBMISSION
     * =====================================================
     */
    function initFormValidation() {
        debugLog('Initializing form validation...');

        $('#ratingForm').on('submit', function (e) {
            e.preventDefault();

            clearAllErrors();

            if (validateForm()) {
                submitForm();
            }
        });
    }

    function validateForm() {
        let isValid = true;

        // Check nama
        const nama = $('#nama').val().trim();
        if (!nama) {
            showFieldError('nama', 'Nama harus diisi');
            isValid = false;
        }

        // Check email
        const email = $('#email').val().trim();
        if (!email || !isValidEmail(email)) {
            showFieldError('email', 'Email harus diisi dengan format yang benar');
            isValid = false;
        }

        // Check selected menus
        if (selectedMenuItems.length === 0) {
            showFieldError('menuSelect', 'Pilih minimal satu menu');
            isValid = false;
        }

        // Check rating
        if (!$('input[name="rating"]:checked').length) {
            showFieldError('starRating', 'Rating harus dipilih');
            isValid = false;
        }

        // Check komentar
        const komentar = $('#komentar').val().trim();
        if (!komentar) {
            showFieldError('komentar', 'Komentar harus diisi');
            isValid = false;
        }

        return isValid;
    }

    function submitForm() {
        const $form = $('#ratingForm');
        const $submitBtn = $('#submitBtn');
        const originalText = $submitBtn.text();

        $submitBtn.prop('disabled', true).text('Mengirim...');

        $.ajax({
            url: $form.attr('action'),
            method: 'POST',
            data: new FormData($form[0]),
            processData: false,
            contentType: false,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .done(function (data) {
                if (data.success) {
                    showSuccessNotification(data.message);
                    resetForm();
                } else {
                    if (data.errors) {
                        handleValidationErrors(data.errors);
                    } else {
                        alert('Error: ' + (data.message || 'Terjadi kesalahan'));
                    }
                }
            })
            .fail(function () {
                alert('Terjadi kesalahan saat mengirim rating');
            })
            .always(function () {
                $submitBtn.prop('disabled', false).text(originalText);
            });
    }

    /**
     * =====================================================
     * UTILITY FUNCTIONS
     * =====================================================
     */
    function showFieldError(fieldId, message) {
        const $field = $('#' + fieldId);
        const $formGroup = $field.closest('.form-group');

        $formGroup.addClass('error');
        $field.addClass('error');

        const $errorEl = $formGroup.find('.error-message');
        $errorEl.text(message).show();
    }

    function clearFieldError($formGroup) {
        $formGroup.removeClass('error');
        $formGroup.find('.form-control, #menuSelect, #starRating').removeClass('error');
        $formGroup.find('.error-message').hide();
    }

    function clearAllErrors() {
        $('.form-group.error').each(function () {
            clearFieldError($(this));
        });
    }

    function showSuccessNotification(message) {
        const $notification = $('#successNotification');
        $notification.html(`
            <button class="close-btn" onclick="closeNotification()">&times;</button>
            <strong>Berhasil!</strong> ${message}
        `).addClass('show');

        setTimeout(() => $notification.removeClass('show'), 5000);
    }

    function resetForm() {
        $('#ratingForm')[0].reset();
        selectedMenuItems = [];
        updateSelectedDisplay();
        updateHiddenInput();
        $('#ratingText').text('Pilih rating');
        clearStarHighlight();
        clearAllErrors();
    }

    function handleValidationErrors(errors) {
        Object.keys(errors).forEach(field => {
            const message = Array.isArray(errors[field]) ? errors[field][0] : errors[field];
            showFieldError(field, message);
        });
    }

    function isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    // Global functions for onclick handlers
    window.closeNotification = function () {
        $('#successNotification').removeClass('show');
    };

    // Debug function untuk console
    window.debugMenuState = function () {
        const categories = ['semua', 'sarapan', 'makanan', 'minuman'];
        categories.forEach(kategori => {
            const containerSelector = kategori === 'semua' ? '#semua-menu-container' : `#${kategori}-menu-container`;
            const $container = $(containerSelector);

            if ($container.length) {
                const total = $container.find('.menu-item').length;
                const visible = $container.find('.menu-item:not(.d-none)').length;
                console.log(`📊 ${kategori}: ${visible}/${total} menu visible`);
            }
        });
    };

})(jQuery);