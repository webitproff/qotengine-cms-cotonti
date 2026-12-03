`forums.editpost.tpl`

```
<!-- IF {PHP|cot_plugin_active('featuredproductstopic')} -->
<!-- IF {PHP|cot_auth('plug', 'featuredproductstopic', 'W')} -->
{FEATURED_PRD_FORUMS_EDITPOST_TOPIC}
<!-- ENDIF -->
<!-- ENDIF -->
```

`page.tpl`

```
<!-- IF {PHP|cot_plugin_active('featuredproductstopic')} AND {FEATURED_PRD_TOPIC_PRODUCTS_TRUE} -->
{FEATURED_PRD_TOPIC_PRODUCTS}
<!-- ENDIF -->	
```