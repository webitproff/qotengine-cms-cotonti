# marketcurrencyswitcher-cotonti

`header.tpl`

```
<!-- IF {PHP|cot_plugin_active('marketcurrencyswitcher')} -->
<div class="currency-switcher ms-3">
    <select id="currency-select" class="form-select form-select-sm d-inline-block w-auto">
        <option value="{PHP.cfg.plugin.marketcurrencyswitcher.marketcurrencyswitcher_base_currency}" style="color: #dc3545;">{PHP.cfg.plugin.marketcurrencyswitcher.marketcurrencyswitcher_base_currency}</option>
        <!-- IF {PHP.cfg.plugin.marketcurrencyswitcher.marketcurrencyswitcher_currency_01} -->
        <option value="{PHP.cfg.plugin.marketcurrencyswitcher.marketcurrencyswitcher_currency_01}">{PHP.cfg.plugin.marketcurrencyswitcher.marketcurrencyswitcher_currency_01}</option>
        <!-- ENDIF -->
        <!-- IF {PHP.cfg.plugin.marketcurrencyswitcher.marketcurrencyswitcher_currency_02} -->
        <option value="{PHP.cfg.plugin.marketcurrencyswitcher.marketcurrencyswitcher_currency_02}">{PHP.cfg.plugin.marketcurrencyswitcher.marketcurrencyswitcher_currency_02}</option>
        <!-- ENDIF -->
        <!-- IF {PHP.cfg.plugin.marketcurrencyswitcher.marketcurrencyswitcher_currency_03} -->
        <option value="{PHP.cfg.plugin.marketcurrencyswitcher.marketcurrencyswitcher_currency_03}">{PHP.cfg.plugin.marketcurrencyswitcher.marketcurrencyswitcher_currency_03}</option>
        <!-- ENDIF -->
    </select>
</div>
<!-- ENDIF -->
```

`market.tpl`

```
<!-- IF {PHP|cot_plugin_active('marketcurrencyswitcher')} -->				
<!-- IF {MARKET_COSTDFLT} > 0 -->
<p class="fw-bold">
	<span id="price-label">{PHP.L.market_price}</span>
	<span class="ms-2 text-success market-price" data-base-price="{MARKET_COST_RAW}">
		{MARKET_COSTDFLT} {PHP.cfg.payments.valuta}
	</span>
</p>
<!-- ENDIF -->
<!-- ELSE -->
<!-- IF {MARKET_COSTDFLT} > 0 -->
<p class="mfw-bold">{PHP.L.market_price} 
	<span class="ms-2 text-success">
		{MARKET_COSTDFLT} 				  
		<!-- IF {PHP.cfg.payments.valuta} -->
		{PHP.cfg.payments.valuta}
		<!-- ELSE -->
		{PHP.cfg.market.market_currency}
		<!-- ENDIF -->
	</span>
</p>
<!-- ENDIF -->
<!-- ENDIF -->
```

`market.list.tpl`

```
<!-- IF {PHP|cot_plugin_active('marketcurrencyswitcher')} -->
<!-- IF {LIST_ROW_COSTDFLT} > 0 -->
<p class="fw-bold">
	<span class="price-label">{PHP.L.market_price}</span>
	<span class="ms-2 text-success market-price" data-base-price="{LIST_ROW_COST_RAW}">
		{LIST_ROW_COSTDFLT} {PHP.cfg.payments.valuta}
	</span>
</p>
<!-- ENDIF -->
<!-- ELSE -->
<!-- IF {LIST_ROW_COSTDFLT} > 0 -->
<span class="ms-2 text-success fw-bold">
	{LIST_ROW_COSTDFLT} 				  
	<!-- IF {PHP.cfg.payments.valuta} -->
	{PHP.cfg.payments.valuta}
	<!-- ELSE -->
	{PHP.cfg.market.market_currency}
	<!-- ENDIF -->
</span>
<!-- ENDIF -->
<!-- ENDIF -->
```

`market.lindex.tpl`

```
<!-- IF {PHP|cot_plugin_active('marketcurrencyswitcher')} -->
	<!-- IF {MARKET_ROW_COSTDFLT} > 0 -->
	<p class="fw-bold">
		<span class="price-label">{PHP.L.market_price}</span>
		<span class="ms-2 text-success market-price" data-base-price="{MARKET_ROW_COST_RAW}">
			{MARKET_ROW_COSTDFLT} {PHP.cfg.payments.valuta}
		</span>
	</p>
	<!-- ENDIF -->
<!-- ELSE -->
	<!-- IF {MARKET_ROW_COSTDFLT} > 0 -->
	<span class="ms-2 text-success fw-bold">
	{MARKET_ROW_COSTDFLT} 
	<!-- IF {PHP.cfg.payments.valuta} -->
	{PHP.cfg.payments.valuta}
	<!-- ELSE -->
	{PHP.cfg.market.market_currency}
	<!-- ENDIF -->
	</span>
	<!-- ENDIF -->
<!-- ENDIF -->
```