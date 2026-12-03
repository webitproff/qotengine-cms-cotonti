`market.tpl` Rating
```
<!-- IF {PHP|cot_plugin_active('marketreviews')} -->
<div><span class="small">{PHP.L.marketreviews_pageRatingValue}:</span> <span class="review-stars">{MARKET_REVIEWS_AVG_STARS_HTML}</span></div>
<div><span class="small">{PHP.L.marketreviews_pageCountStarsTotalValue}:</span> {MARKET_REVIEWS_STARS_SUMM}</div>
<div><span class="small">{PHP.L.marketreviews_pageCountReviewsTotalValue}:</span> {MARKET_REVIEWS_TOTAL_COUNT}</div>
<div><span class="small">{PHP.L.marketreviews_pageAverageRatingValue}:</span> {MARKET_REVIEWS_AVG_STARS}</div>
<!-- ENDIF -->
```

`market.tpl` - reviews
```
<!-- IF {PHP|cot_plugin_active('marketreviews')} -->
{MARKET_REVIEWS} 
<hr />
<!-- ENDIF --> 
```

`users.details.XXXXXX.tpl` - link in tabs
```
<!-- IF {PHP|cot_plugin_active('marketreviews')} -->
<li class="nav-item">
	<a class="nav-link<!-- IF {PHP.tab} == 'marketreviews' --> active<!-- ENDIF -->" href="{USERS_DETAILS_MARKETREVIEWS_URL}#tab_marketreviews" data-bs-toggle="tab" role="tab">
		{PHP.L.marketreviews_reviews} ({USERS_DETAILS_MARKETREVIEWS_COUNT})
	</a>
</li>
<!-- ENDIF -->
```

`users.details.XXXXXX.tpl` - content in tab
```
<!-- IF {PHP|cot_plugin_active('marketreviews')} -->
<div class="reviews-content tab-pane fade<!-- IF {PHP.tab} == 'marketreviews' --> show active<!-- ENDIF -->" id="tab_marketreviews" role="tabpanel">
	{USERS_DETAILS_MARKETREVIEWS_TAB}
</div>
<!-- ENDIF -->
```

`index.tpl`
```
<!-- IF {PHP|cot_plugin_active('marketreviews')} -->
{PHP|cot_marketreviews_last(7)}
<!-- ENDIF -->  
```

`market.list.tpl` Rating в списках товаров
```
<!-- IF {PHP|cot_plugin_active('marketreviews')} -->
<div><span class="small">{PHP.L.marketreviews_pageRatingValue}:</span> <span class="review-stars">{LIST_ROW_REVIEWS_AVG_STARS_HTML}</span></div>
<div><span class="small">{PHP.L.marketreviews_pageCountStarsTotalValue}:</span> {LIST_ROW_REVIEWS_STARS_SUMM}</div>
<div><span class="small">{PHP.L.marketreviews_pageCountReviewsTotalValue}:</span> {LIST_ROW_REVIEWS_TOTAL_COUNT}</div>
<div><span class="small">{PHP.L.marketreviews_pageAverageRatingValue}:</span> {LIST_ROW_REVIEWS_AVG_STARS}</div>
<!-- ENDIF -->
										
```
`market.index.tpl` Rating в списках товаров на главной
```
<!-- IF {PHP|cot_plugin_active('marketreviews')} -->
<div><span class="small">{PHP.L.marketreviews_pageRatingValue}:</span> <span class="review-stars">{MARKET_ROW_REVIEWS_AVG_STARS_HTML}</span></div>
<div><span class="small">{PHP.L.marketreviews_pageCountStarsTotalValue}:</span> {MARKET_ROW_REVIEWS_STARS_SUMM}</div>
<div><span class="small">{PHP.L.marketreviews_pageCountReviewsTotalValue}:</span> {MARKET_ROW_REVIEWS_TOTAL_COUNT}</div>
<div><span class="small">{PHP.L.marketreviews_pageAverageRatingValue}:</span> {MARKET_ROW_REVIEWS_AVG_STARS}</div>
<!-- ENDIF -->
```
