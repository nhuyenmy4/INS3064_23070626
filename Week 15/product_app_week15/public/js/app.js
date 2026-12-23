/* AJAX features (jQuery). User data is inserted with .text() / .attr() only, never as HTML. */
$(function () {
    'use strict';

    var baseUrl = $('body').data('base-url') || '';

    // Applies to every AJAX request: CSRF token and AJAX marker
    $.ajaxSetup({
        headers: {
            'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content'),
            'X-Requested-With': 'XMLHttpRequest'
        },
        dataType: 'json',
        timeout: 15000
    });

    // Spinner: shown while at least one request is running, hidden on success AND error
    $(document)
        .ajaxStart(function () { $('#spinner-overlay').addClass('show'); })
        .ajaxStop(function () { $('#spinner-overlay').removeClass('show'); });

    function notify(message, type) {
        var $toast = $('<div>', { 'class': 'app-toast alert alert-' + (type || 'success'), role: 'alert' })
            .text(message)
            .hide()
            .appendTo('#toast-area')
            .fadeIn(200);
        setTimeout(function () {
            $toast.fadeOut(400, function () { $toast.remove(); });
        }, 3500);
    }

    function errorMessage(xhr, textStatus) {
        if (textStatus === 'timeout') { return 'The server took too long to respond. Please try again.'; }
        if (xhr.status === 0) { return 'Network error. Check your connection and try again.'; }
        if (xhr.status >= 500 || textStatus === 'parsererror') { return 'Something went wrong. Please try again.'; }
        return (xhr.responseJSON && xhr.responseJSON.message) || 'Something went wrong. Please try again.';
    }

    function handleError(xhr, textStatus) {
        if (xhr.status === 401) {
            window.location.href = baseUrl + '/index.php?route=/login';
            return;
        }
        notify(errorMessage(xhr, textStatus), 'danger');
    }

    // Category/profile pages keep normal form posts, with a confirm dialog
    $(document).on('submit', 'form[data-confirm]:not(.js-delete-form)', function (e) {
        if (!window.confirm($(this).data('confirm'))) {
            e.preventDefault();
        }
    });

    if (!$('#product-app').length) {
        return;   // the rest is for the product list page only
    }

    var state = {
        search: $('#search-input').val().trim(),
        categoryId: $('#category-filter').val(),
        page: parseInt(new URLSearchParams(window.location.search).get('page'), 10) || 1,
        total: 0
    };
    var listRequest = null;
    var searchTimer = null;
    var modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('product-modal'));

    $('#product-app').removeClass('d-none');
    $('.js-hide').addClass('d-none');

    function buildRow(p) {
        var $row = $($.trim($('#product-row-template').html()));
        $row.attr('data-id', p.id);
        if (p.image) {
            $row.find('.js-image').empty().append($('<img>', {
                src: baseUrl + '/uploads/' + encodeURIComponent(p.image),
                alt: p.name,
                'class': 'product-thumb'
            }));
        }
        $row.find('.js-name').text(p.name);
        $row.find('.js-category').text(p.category_name || 'Uncategorized');
        $row.find('.js-price').text('$' + p.price.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
        $row.find('.js-edit').attr('href', baseUrl + '/index.php?route=/products/edit&id=' + p.id);
        $row.find('input[name="id"]').val(p.id);
        return $row;
    }

    function showEmptyRow() {
        $('#product-rows').html('<tr class="empty-row"><td colspan="5" class="text-center text-muted py-4">No products found.</td></tr>');
    }

    function setTotal(total) {
        state.total = total;
        $('#product-total').text(total);
    }

    function renderPagination(meta) {
        var $list = $('#product-pagination').empty();
        if (meta.totalPages <= 1) { return; }
        for (var i = 1; i <= meta.totalPages; i++) {
            $('<li>', { 'class': 'page-item' + (i === meta.page ? ' active' : '') })
                .append($('<button>', { type: 'button', 'class': 'page-link', text: i, 'data-page': i }))
                .appendTo($list);
        }
    }

    function loadProducts() {
        // Cancel the previous request so an old, slow answer cannot overwrite a newer one
        if (listRequest) { listRequest.abort(); }

        listRequest = $.ajax({
            url: baseUrl + '/api/products',
            method: 'GET',
            data: { search: state.search, category_id: state.categoryId, page: state.page }
        })
            .done(function (response) {
                if (!response || response.success !== true) {
                    $('#load-error').removeClass('d-none');
                    return;
                }
                $('#load-error').addClass('d-none');
                state.page = response.meta.page;
                setTotal(response.meta.total);

                var $rows = $('#product-rows').empty();
                $.each(response.data, function (_, product) {
                    $rows.append(buildRow(product));
                });
                if (!response.data.length) { showEmptyRow(); }
                renderPagination(response.meta);
            })
            .fail(function (xhr, textStatus) {
                if (textStatus === 'abort') { return; }
                $('#load-error').removeClass('d-none');
                handleError(xhr, textStatus);
            });
    }

    function loadCategories() {
        $.ajax({ url: baseUrl + '/api/categories', method: 'GET' })
            .done(function (response) {
                if (!response || response.success !== true) { return; }
                $('#category-filter, #p-category').each(function () {
                    var $select = $(this);
                    var selected = $select.val();
                    $select.find('option:not(:first)').remove();
                    $.each(response.data, function (_, c) {
                        $select.append($('<option>', { value: c.id, text: c.name }));
                    });
                    $select.val(selected);
                });
            })
            .fail(handleError);
    }

    // Live search, 300 ms debounce
    $('#search-input').on('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () {
            state.search = $('#search-input').val().trim();
            state.page = 1;
            loadProducts();
        }, 300);
    });

    // Category filter, combined with the search term
    $('#category-filter').on('change', function () {
        clearTimeout(searchTimer);
        state.search = $('#search-input').val().trim();
        state.categoryId = $(this).val();
        state.page = 1;
        loadProducts();
    });

    $('#filter-form').on('submit', function (e) { e.preventDefault(); });

    $('#reset-filter').on('click', function (e) {
        e.preventDefault();
        clearTimeout(searchTimer);
        $('#search-input').val('');
        $('#category-filter').val('');
        state.search = '';
        state.categoryId = '';
        state.page = 1;
        loadProducts();
    });

    $('#product-pagination').on('click', '.page-link', function () {
        state.page = $(this).data('page');
        loadProducts();
    });

    $('#retry-btn').on('click', loadProducts);

    // ----- Add product -----
    function clearFormErrors() {
        $('#product-form .is-invalid').removeClass('is-invalid');
        $('#product-form [data-error]').text('');
        $('#form-error').addClass('d-none').text('');
    }

    function showFormErrors(errors) {
        $.each(errors || {}, function (field, message) {
            $('#product-form [name="' + field + '"]').addClass('is-invalid');
            $('#product-form [data-error="' + field + '"]').text(message);
        });
    }

    $('#add-product-btn').on('click', function (e) {
        e.preventDefault();
        $('#product-form')[0].reset();
        clearFormErrors();
        modal.show();
    });

    $('#product-form').on('submit', function (e) {
        e.preventDefault();
        clearFormErrors();
        var $button = $(this).find('[type="submit"]').prop('disabled', true);   // no double submit

        $.ajax({
            url: baseUrl + '/api/products',
            method: 'POST',
            data: new FormData(this),   // includes the image file
            processData: false,
            contentType: false,
            timeout: 60000
        })
            .done(function (response) {
                if (!response || response.success !== true) {
                    $('#form-error').removeClass('d-none').text('Something went wrong. Please try again.');
                    return;
                }
                modal.hide();
                notify(response.message);

                // Newest products come first: add the row directly on the unfiltered first page
                if (state.page === 1 && !state.search && !state.categoryId) {
                    $('#product-rows .empty-row').remove();
                    buildRow(response.data).hide().prependTo('#product-rows').fadeIn(400);
                    $('#product-rows tr').slice(10).remove();
                    setTotal(state.total + 1);
                    renderPagination({ page: 1, totalPages: Math.ceil(state.total / 10) });
                } else {
                    loadProducts();
                }
            })
            .fail(function (xhr, textStatus) {
                if (xhr.status === 401) { handleError(xhr, textStatus); return; }
                var body = xhr.responseJSON;
                showFormErrors(body && body.errors);
                $('#form-error').removeClass('d-none').text(errorMessage(xhr, textStatus));
            })
            .always(function () {
                $button.prop('disabled', false);
            });
    });

    // ----- Delete product -----
    $('#product-rows').on('submit', '.js-delete-form', function (e) {
        e.preventDefault();
        if (!window.confirm($(this).data('confirm'))) { return; }

        var $row = $(this).closest('tr');
        var $button = $(this).find('button').prop('disabled', true);

        $.ajax({ url: baseUrl + '/api/products/' + encodeURIComponent($row.attr('data-id')), method: 'DELETE' })
            .done(function (response) {
                if (!response || response.success !== true) {
                    $button.prop('disabled', false);
                    notify('Something went wrong. Please try again.', 'danger');
                    return;
                }
                notify(response.message);
                $row.fadeOut(400, function () {
                    $row.remove();
                    loadProducts();   // refill the page and update the counter
                });
            })
            .fail(function (xhr, textStatus) {
                $button.prop('disabled', false);
                handleError(xhr, textStatus);
            });
    });

    loadCategories();
    loadProducts();
});
