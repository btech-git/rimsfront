/**
 * RIMS Front End: behaviour shared by every page (jQuery, any version bundled with Yii 1.1).
 */
(function ($) {
    'use strict';

    // ---------- Messages ----------

    function toast(message, isError) {
        var $box = $('.app-toasts');
        if (!$box.length) {
            return;
        }
        var $toast = $('<div class="app-toast">').toggleClass('is-error', !!isError).text(message);
        $box.append($toast);
        window.setTimeout(function () { $toast.remove(); }, isError ? 7000 : 2500);
    }
    window.rimsToast = toast;

    // ---------- Tables ----------

    function enhance() {
        $('.app-content table.table').each(function () {
            var $table = $(this);
            if ($table.data('rimsReady')) {
                return;
            }
            $table.data('rimsReady', true);

            // Wide tables scroll inside their own frame, not past the edge of the screen.
            if (!$table.is('.detail-table') && !$table.closest('.table-responsive, .table-wrap, .detail-table').length) {
                $table.wrap('<div class="table-responsive">');
            }

            var $rows = $table.children('thead').children('tr');
            var $heads = $rows.first().children('th');
            var $body = $table.children('tbody');
            if (!$heads.length || !$body.length) {
                return;
            }

            var isList = $table.closest('[id$="_container"], .table-list').length > 0;
            var titles = $heads.map(function () { return $.trim($(this).text()); }).get();
            if (isList) {
                // On phones each row of a list becomes a card, see .as-cards in app.css.
                $table.addClass('as-cards');
                $rows.slice(1).children('th').each(function () {
                    var $th = $(this);
                    $th.attr('data-label', titles[$th.index()]).toggleClass('is-blank', !$th.find('input, select').length);
                });
            }

            // Tell the user when a list has nothing to show, instead of leaving a blank area.
            if (!$body.children('tr').length) {
                $body.append($('<tr class="table-empty">').append($('<td>').attr('colspan', $heads.length).text('Tidak ada data')));
                return;
            }

            var $cells = $body.children('tr').first().children('td');
            if ($cells.length !== $heads.length) {
                return;
            }

            // Column titles line up with their values.
            $cells.each(function (i) {
                if ($(this).hasClass('text-end')) {
                    $heads.eq(i).css('text-align', '').removeClass('text-center').addClass('text-end');
                }
            });

            if (isList) {
                $body.children('tr').children('td').each(function () {
                    var title = titles[$(this).index()];
                    // One element per value, so that the card layout can place it beside its title.
                    if (title && $(this).contents().length > 1) {
                        $(this).wrapInner('<div>');
                    }
                    $(this).attr('data-label', title).toggleClass('text-nowrap', /^(plat|no pol|tanggal|jatuh tempo|waktu)/i.test(title));
                });
            }

            // Keep the buttons of each row visible while scrolling a wide list sideways.
            if (isList && titles[titles.length - 1] === '' && $body.find('> tr > td:last-child .btn').length) {
                $table.addClass('has-row-actions');
            }
        });
        foldFilters();
    }

    // ---------- Filters ----------

    // On phones the filters start folded, so the list is what people see first.
    function foldFilters() {
        $('.filter-bar, .as-cards').each(function () {
            var $filter = $(this);
            var $before = $filter;
            if ($filter.is('.as-cards')) {
                if (!$filter.find('> thead > tr:nth-child(2)').find('input, select').length) {
                    return;
                }
                $before = $filter.closest('.table-responsive, .table-wrap');
            }
            if ($before.prev().is('.filter-toggle, .filter-bar')) {
                return;
            }
            $('<button type="button" class="filter-toggle btn btn-outline-secondary"><i class="bi-funnel" aria-hidden="true"></i> Filter</button>')
                .attr('aria-expanded', $('html').hasClass('filters-open') ? 'true' : 'false')
                .insertBefore($before);
        });
    }

    $(document).on('click', '.filter-toggle', function () {
        var open = !$('html').hasClass('filters-open');
        $('html').toggleClass('filters-open', open);
        $('.filter-toggle').attr('aria-expanded', open ? 'true' : 'false');
    });

    // Enter applies the filter that was typed instead of reloading the page and losing it.
    $(document).on('keydown', '.filter-bar input[type=text], .table-list thead input[type=text]', function (e) {
        if (e.which !== 13) {
            return;
        }
        e.preventDefault();
        focusId = this.id;
        $(this).blur();
    });

    var focusId = null;

    function restoreFocus() {
        var field = focusId ? document.getElementById(focusId) : null;
        focusId = null;
        if (field) {
            field.focus();
        }
    }

    // After a list was filtered, its page links point to the partial (ajax) address. Load that page into the
    // list, with the filters that are filled in, instead of opening a blank page.
    $(document).on('click', '[id$="_container"] ul.yiiPager a', function (e) {
        var $link = $(this);
        if (e.isDefaultPrevented() || !/ajaxHtml/i.test($link.attr('href'))) {
            return;
        }
        e.preventDefault();
        var $list = $link.closest('[id$="_container"]');
        $.ajax({
            type: 'POST',
            url: $link.attr('href'),
            data: $list.find('form').add($link.closest('form')).serialize(),
            success: function (html) {
                $list.html(html);
                $list[0].scrollIntoView({block: 'nearest'});
            }
        });
    });

    // ---------- Loading and errors ----------

    $(document)
        .ajaxStart(function () { $('html').addClass('is-loading'); })
        .ajaxStop(function () { $('html').removeClass('is-loading'); restoreFocus(); })
        .ajaxComplete(enhance)
        .ajaxError(function (e, xhr, settings, error) {
            if (error === 'abort' || xhr.status === 0) {
                return;
            }
            toast('Data gagal dimuat. Muat ulang halaman lalu coba lagi.', true);
        })
        .ajaxSuccess(function (e, xhr, settings) {
            if (/ajaxHtmlAdd(Product|Service)Detail/i.test(settings.url)) {
                toast(/Product/i.test(settings.url) ? 'Produk ditambahkan' : 'Jasa ditambahkan');
                countChosen();
            }
        });

    // ---------- Estimasi: how many items were picked in step 1 ----------

    function countChosen() {
        var count = $('#detail-product > div > table > tbody > tr, #detail-service > div > table > tbody > tr').not('.table-empty').length;
        $('#chosen-count').text(count ? count + ' item dipilih' : 'Belum ada item dipilih');
    }

    // ---------- Forms ----------

    // A second click on Simpan while the first is still being processed is ignored.
    $(document).on('submit', 'form', function (e) {
        var $form = $(this);
        if (e.isDefaultPrevented()) {
            return;
        }
        $form.addClass('is-submitting');
        window.setTimeout(function () { $form.removeClass('is-submitting'); }, 8000);
    });

    $(window).on('pageshow', function () { $('form.is-submitting').removeClass('is-submitting'); });

    // ---------- Page ----------

    function openNav(open) {
        $('html').toggleClass('nav-open', open);
        $('.app-toggle').attr('aria-expanded', open ? 'true' : 'false');
        if (open) {
            $('.app-side a').first().focus();
        }
    }

    // Come back to the tab that was open, for example after moving to page 2 of the Customer list.
    function rememberTabs() {
        var store;
        try { store = window.sessionStorage; } catch (e) { return; }
        if (!store || !$.fn.tabs) {
            return;
        }
        $('.ui-tabs').each(function () {
            var $tabs = $(this);
            var route = (window.location.search.match(/[?&]r=([^&]+)/) || [])[1] || window.location.pathname;
            var key = 'rims-tab:' + route + ':' + this.id;
            var saved = parseInt(store.getItem(key), 10);
            if (saved > 0 && saved < $tabs.find('> .ui-tabs-nav > li').length) {
                $tabs.tabs('option', 'active', saved);
            }
            $tabs.on('tabsactivate', function (e) {
                if (e.target === this) {
                    store.setItem(key, $tabs.tabs('option', 'active'));
                }
            });
        });
    }

    $(function () {
        $('.app-toggle').on('click', function () { openNav(!$('html').hasClass('nav-open')); });
        $('.app-shade').on('click', function () { openNav(false); });
        $(document).on('keydown', function (e) {
            if (e.which === 27 && $('html').hasClass('nav-open')) {
                openNav(false);
                $('.app-toggle').focus();
            }
        });

        var nav = $('.app-nav')[0];
        var active = $('.side-link.active')[0];
        if (nav && active && active.offsetTop + active.offsetHeight > nav.offsetTop + nav.clientHeight) {
            nav.scrollTop = active.offsetTop - nav.clientHeight / 2;
        }

        enhance();
        countChosen();
        // Tab widgets start in their own ready handlers, which run after this one.
        window.setTimeout(rememberTabs, 0);
    });
}(jQuery));
