`page.edit.tpl`

```
<!-- IF {PHP|cot_plugin_active('featuredproductspage')} -->
<!-- IF {PHP|cot_auth('plug', 'featuredproductspage', 'W')} -->
{FEATURED_PRD_PAGE_EDIT}
<!-- ENDIF -->
<!-- ENDIF -->
```

`page.tpl`

```
<!-- IF {PHP|cot_plugin_active('featuredproductspage')} AND {FEATURED_PRD_PAGE_TRUE} -->
{FEATURED_PRD_PAGE_PAGES}
<!-- ENDIF -->	
```