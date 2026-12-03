<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=footer.tags
[END_COT_EXT]
==================== */

/**
 * payordersmarket.rc.php File for the Plugin Pay Orders in Market
 *
 * payordersmarket plugin for Cotonti 0.9.26, PHP 8.4+
 * Filename: payordersmarket.rc.php
 * 
 * Date: Jan 10Th, 2026
 * @package payordersmarket
 * @version 5.1.1
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */
 
 
defined('COT_CODE') or die('Wrong URL');

require_once cot_langfile('payordersmarket', 'plug');

global $L, $cfg;


$payordersmarket_add_to_cart                      = $L['payordersmarket_add_to_cart']; // = 'Добавить в корзину';
$payordersmarket_adding_to_cart                   = $L['payordersmarket_adding_to_cart']; // = 'Добавляется в корзину';
$payordersmarket_added_to_cart                    = $L['payordersmarket_added_to_cart']; // = 'Добавлен в корзину!';
$payordersmarket_in_cart                          = $L['payordersmarket_in_cart']; // = 'В корзине!';

$payordersmarket_adding_to_cart_err_01            = $L['payordersmarket_adding_to_cart_err_01']; // = 'Ошибка добавления в корзину';
$payordersmarket_adding_to_cart_err_02            = $L['payordersmarket_adding_to_cart_err_02']; // = 'Ошибка связи с сервером';


$baseCartUrl = cot_url('plug', ['e' => 'payordersmarket', 'm' => 'cart'], '', true);


Resources::embedFooter(
<<<JS
jQuery(function($) {
    var baseCartUrl = "{$baseCartUrl}";
    var countUrl = baseCartUrl + (baseCartUrl.indexOf('?') !== -1 ? '&' : '?') + 'a=count';
    function updateCartCounter() {
        $.getJSON(countUrl)
            .done(function(data) {
                var qty = parseInt(data.total_qty || 0, 10);
                var counter = $('#cart-counter');
                counter.text(qty);
                counter.toggle(qty > 0);
                // Дублирующий бейдж внутри offcanvas корзины (footer.tpl)
                var counterOff = $('#cart-counter-offcanvas');
                counterOff.text(qty);
                counterOff.toggle(qty > 0);
                // Обновляем кнопки добавления в корзину на странице
                $('.add-to-cart').each(function() {
                    var btn = $(this);
                    var id = btn.data('id');
                    if (data.items_in_cart && data.items_in_cart[id]) {
                        btn.replaceWith('<span class="btn btn-sm btn-outline-info">{$payordersmarket_in_cart}</span>');
                    }
                });
            })
            .fail(function(jqXHR, textStatus) {
                console.error('Cart count load failed:', textStatus);
            });
    }
    updateCartCounter();
    $(document).on('click', '.add-to-cart', function(e) {
        e.preventDefault();
        var btn = $(this);
        var id = btn.data('id');
        if (!id) return;
        var msg = btn.next('.cart-added-msg');
        var addUrl = baseCartUrl + (baseCartUrl.indexOf('?') !== -1 ? '&' : '?') + 'a=add&id=' + id + '&xhr=1';
        btn.addClass('disabled').text('{$payordersmarket_adding_to_cart}');
        $.ajax({
            url: addUrl,
            dataType: 'json',
            type: 'GET',
            cache: false
        })
        .done(function(data) {
            if (data.success) {
                updateCartCounter();
                btn.replaceWith('<span class="btn btn-outline-info">{$payordersmarket_in_cart}</span>');
                msg.show().delay(2000).fadeOut();
            } else {
                btn.removeClass('disabled').text('{$payordersmarket_add_to_cart}');
                alert(data.error || '{$payordersmarket_adding_to_cart_err_01}');
            }
        })
        .fail(function(jqXHR, textStatus, errorThrown) {
            btn.removeClass('disabled').text('{$payordersmarket_add_to_cart}');
            alert('{$payordersmarket_adding_to_cart_err_02}');
        });
    });
});
JS
);