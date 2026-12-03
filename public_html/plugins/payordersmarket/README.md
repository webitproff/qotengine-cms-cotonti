Плагин для оплаты товаров/услуг опубликованных в магазине на Cotonti


###Установка:

1. Корзина глобально: ссылка и счетчик.
`headert.tpl`
```
<!-- IF {PHP|cot_plugin_active('payordersmarket')} AND {PHP|cot_auth('plug', 'payordersmarket', 'R')} -->
<a href="{PHP|cot_url('plug', 'e=payordersmarket&m=cart')}" class="position-relative">
    <i class="fa-solid fa-basket-shopping fa-2xl"></i>
    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cart-counter" style="display:none;">
        0
    </span>
</a>
<!-- ENDIF -->
```


2. Карточка товаров
`market.tpl`

2.2 Кнопка добавить в корзину и наличие товара в корзине:
```
<!-- IF {PHP|cot_plugin_active('payordersmarket')} AND {PHP.usr.id} -->
	<!-- IF !{MARKET_ORDER_IN_CART} -->
	<a href="javascript:void(0)" class="btn btn-success add-to-cart" data-id="{MARKET_ID}">
		{PHP.L.payordersmarket_add_to_cart}
	</a>
	<span class="cart-added-msg text-success ms-2" style="display:none;">{PHP.L.payordersmarket_added_to_cart}</span>
	<!-- ELSE -->
	<span class="btn btn-secondary">{PHP.L.payordersmarket_in_cart}</span>
	<!-- ENDIF -->
<!-- ENDIF -->

<!-- IF {PHP|cot_plugin_active('payordersmarket')} AND {PHP|cot_auth('plug', 'payordersmarket', 'R')} AND {PHP.usr.id} == 0 -->
<a class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#authModal">{PHP.L.payordersmarket_add_to_cart}</a>
<!-- ENDIF -->
```


3. Товары в каталоге, списки товаров
`market.list.tpl`

3.2 Кнопка добавить в корзину и наличие товара в корзине:
внутри цикла `<!-- END: LIST_ROW -->` тело карточки товара в списках `<!-- BEGIN: LIST_ROW -->` 
добавить:
```          
<!-- IF {PHP|cot_plugin_active('payordersmarket')} AND {PHP.usr.id} -->
<!-- IF !{LIST_ROW_ORDER_IN_CART} -->
<a href="javascript:void(0)" class="btn btn-sm btn-success add-to-cart" data-id="{LIST_ROW_ID}">
    {PHP.L.payordersmarket_add_to_cart}
</a>
<span class="cart-added-msg text-success ms-2" style="display:none;">{PHP.L.payordersmarket_added_to_cart}</span>
<!-- ELSE -->
<span class="btn btn-sm btn-outline-info">{PHP.L.payordersmarket_in_cart} ✅</span>
<!-- ENDIF -->
<!-- ENDIF -->
<!-- IF {PHP|cot_plugin_active('payordersmarket')} AND {PHP|cot_auth('plug', 'payordersmarket', 'R')} AND {PHP.usr.id} == 0 -->
<a class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#authModal">{PHP.L.payordersmarket_add_to_cart}</a>
<!-- ENDIF -->
```
для админа (техническое и не обязательное. только во время разработки)
```
$identifier = get_cart_identifier(); // Получаем идентификатор корзины (ID пользователя или сессия)
```

```
<!-- IF {PHP.usr.maingrp} == 5 --> 
{PHP|get_cart_identifier()}
<!-- ENDIF -->
```



4. Меню пользователя. 

`something.tpl`
В любой части своей темы, где эта область доступна только авторизованному пользователю и только ему лично, например в:
```
/themes/2waydeal/inc/header/profileRightOffcanvas.tpl
```
в раскрывающийся список, списка ссылок, связаннях с модулем товаров
```
  <!-- IF {PHP|cot_module_active('market')} -->
  <hr class="my-2">
  <li class="nav-item">
	<a class="nav-link d-flex align-items-center" data-bs-toggle="collapse" href="#collapse-market" role="button" aria-expanded="false">
	  <span class="me-2">
		<i class="fa-solid fa-store"></i>
	  </span>
	  <span>{PHP.L.market}</span>
	  <i class="fas fa-angle-down ms-auto"></i>
	</a>
	<div class="collapse" id="collapse-market">
	  <ul class="nav flex-column ps-2">
		<!-- IF {PHP|cot_auth('market', 'any', 'W')} -->
		<li class="nav-item">
		  <a href="{PHP.usr.id|cot_url('users', 'm=details&id=$this&tab=market')}" class="nav-link">
			<span class="me-2">
			  <i class="fa-solid fa-basket-shopping"></i>
			</span>{PHP.L.market_myproducts} </a>
		</li>
		<!-- ENDIF -->
```
Вставляем здесь наши ссылки на покупки и продажи, а точнее списки заказов по разным направлениям
```
		<!-- IF {PHP|cot_plugin_active('payordersmarket')} -->
		<li class="nav-item">
		  <a href="{PHP|cot_url('payordersmarket', 'm=sales')}" class="nav-link">
			<span class="me-2">
			  <i class="fa-solid fa-pen-nib"></i>
			</span>{PHP.L.payordersmarket_mysales} </a>
		</li>
		<li class="nav-item">
		  <a href="{PHP|cot_url('payordersmarket', 'm=purchases')}" class="nav-link">
			<span class="me-2">
			  <i class="fa-solid fa-pen-nib"></i>
			</span>{PHP.L.payordersmarket_mypurchases} </a>
		</li>
		<!-- ENDIF -->
```
конец вставляемого блока с двумя ссылками на списки заказов по покупками и продажам
```
	  </ul>
	</div>
  </li>
  <!-- ENDIF -->
```


5.
Экстраполя.
Управление сайтом → Прочее → Экстраполя → Модуль Market
5.1
Счетчик скачиваний.
"download_count"
```
<input class="form-control" type="text" name="{$name}" value="{$value}"  maxlength="255" />
```
Перезаписать двумя строками кодя ниже:
```
<input type="hidden" name="{$name}" value="{$value}">
<input type="text" value="{$value}" readonly>
```




6. 
`market.edit.tpl`
```
<!-- IF {PHP|cot_plugin_active('payordersmarket')} -->
<div class="mb-3 row">
  <label class="col-sm-3 col-form-label fw-semibold">{PHP.L.payordersmarket_file}</label>
  <div class="col-sm-9">
	{MARKETEDIT_FORM_PAIDFILE}
  </div>
</div>
<div class="mb-3 row">
  <label class="col-sm-3 col-form-label fw-semibold">{PHP.L.payordersmarket_product_file_count_of_downloads}</label>
  <div class="col-sm-9">
	{MARKETEDIT_FORM_DOWNLOAD_COUNT}
	<small class="form-text text-muted">{PHP.L.payordersmarket_product_file_count_of_downloads_no_edits}</small>
  </div> 
</div>
<!-- ENDIF -->
```














) добавьте код кнопки для покупки:

<!-- IF {MARKET_COST} > 0 AND {MARKET_STATE} == 0 -->
    <p>&nbsp;</p>
    <!-- IF {PHP.cot_plugins_active.payordersmarket} AND {PHP|cot_auth('plug', 'payordersmarket', 'R')} -->
        <!-- IF {MARKET_ORDER_ID} -->
            <a href="{MARKET_ORDER_URL}">{PHP.L.payordersmarket_title}</a>
            <!-- IF {MARKET_ORDER_DOWNLOAD} -->
            <p><a class="btn btn-success" href="{MARKET_ORDER_DOWNLOAD}">{PHP.L.payordersmarket_file_download}</a></p>
            <!-- ELSE -->
            <p><span class="label label-info">{MARKET_ORDER_LOCALSTATUS}</span></p>
            <!-- ENDIF -->  
         <!-- ELSE -->
             <p><a class="btn btn-large btn-success" href="{MARKET_ID|cot_url('payordersmarket', 'm=neworder&pid='$this)}">{PHP.L.payordersmarket_neworder_button}</a></p>
         <!-- ENDIF -->
    <!-- ENDIF -->
<!-- ENDIF -->
 

В шапку сайта можно добавить ссылки на покупки и продажи (этот код уже вставлен в базовую версию фриланс-биржи, здесь показан для примера):

<!-- IF {PHP.cot_plugins_active.payordersmarket} -->
      <li><a href="{PHP|cot_url('payordersmarket', 'm=sales')}">{PHP.L.payordersmarket_mysales}</a></li>
      <li><a href="{PHP|cot_url('payordersmarket', 'm=purchases')}">{PHP.L.payordersmarket_mypurchases}</a></li>
<!-- ENDIF -->
 

###Настройки для продажи файлов:

Данная возможность еще находится в тестовом режиме. Загружать можно только один файл. Если нужно продавать несколько файлов, то очевидно их необходимо запаковать в один архив и загрузить на странице товара. Ссылка на скачивание товара будет доступна покупателю на странице оплаченного ЗАКАЗА в виде ссылки через скрипт.
 

###Установите плагин или обновите его.
 
По-умолчанию все файлы для продажи будут располагаться в директории datas/marketfiles и при установке или обновлении плагина будет создано экстраполе 'file' для загрузки файлов. Допустимые к загрузке типы файлов: zip и rar. 
В настройках плагина можно указать свой путь к этой директории. Эта директория может располагаться как в директории сайта, либо вы можете указать любую другую директорию (например можно указать директорию в любом месте вашего сервера, с абсолютным путем, чтобы доступа к ней из браузера не было, например /var/www/vhosts/.../files. Но чтобы это сделать, вам нужно узнать у хостера абсолютный путь к нужной вам директории). Если вы измените путь в настройках плагина, то не забудьте также изменить ее в настройках экстраполя 'file' для таблицы market через админку в разделе "Экстраполя". Убедитесь, что указанная директория реально существует и имеет права на запись. Если директория не существует, создайте ее вручную. В настройках созданного экстраполя можно также изменить список допустимого к загрузке файла, но будьте осторожны.
 
Шаблоны добавления и редактирования товара должны содержать поля для загрузки архива, который будет предоставдяться покупателю после покупки.

modules/market/tpl/market.add.tpl

<!-- IF {PHP.cot_plugins_active.payordersmarket} -->
    <tr>
        <td align="right">{PHP.L.payordersmarket_file}:</td>
        <td>{PRDADD_FORM_FILE}</td>
    </tr>
<!-- ENDIF -->

modules/market/tpl/market.edit.tpl

<!-- IF {PHP.cot_plugins_active.payordersmarket} -->
    <tr>
        <td align="right">{PHP.L.payordersmarket_file}:</td>
        <td>{PRDEDIT_FORM_FILE}</td>
    </tr>
<!-- ENDIF -->
 

 
