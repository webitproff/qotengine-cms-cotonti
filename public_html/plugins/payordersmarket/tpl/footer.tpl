<!-- BEGIN: FOOTER -->
если не работает штатный счетчик корзины, то берем этот скрипт и вставляем в свой футер перед {FOOTER_RC}
<script>
$(document).ready(function() {

    var baseCartUrl = '{PHP|cot_url('plug', 'e=payordersmarket&m=cart')}';
    var countUrl = baseCartUrl + (baseCartUrl.indexOf('?') > -1 ? '&' : '?') + 'a=count';

    function updateCartCounter() {
        $.getJSON(countUrl, function(data) {
            var qty = data.total_qty || 0;
            var counter = $('#cart-counter');
            counter.text(qty);
            if (qty > 0) {
                counter.show();
            } else {
                counter.hide();
            }
        });
    }

    updateCartCounter();

    $('.add-to-cart').on('click', function(e) {
        e.preventDefault();
        var btn = $(this);
        var id = btn.data('id');
        var msg = btn.next('.cart-added-msg');

        if (!id) return;

        var addUrl = baseCartUrl + (baseCartUrl.indexOf('?') > -1 ? '&' : '?') + 'a=add&id=' + id + '&xhr=1';

        btn.addClass('disabled').text('Добавляется...');

        $.getJSON(addUrl, function(data) {
            if (data.success) {
                updateCartCounter();
                btn.text('В корзине').removeClass('btn-success').addClass('btn-secondary').off('click');
                msg.show().delay(2000).fadeOut();
            } else {
                btn.removeClass('disabled').text('Добавить в корзину');
                alert('Ошибка добавления в корзину');
            }
        }).fail(function(jqXHR, textStatus, errorThrown) {
            btn.removeClass('disabled').text('Добавить в корзину');
            console.error('AJAX error:', textStatus, errorThrown);
            alert('Ошибка связи с сервером');
        });
    });
});
</script>
	

{FOOTER_RC}
</body>
</html>
<!-- END: FOOTER -->
