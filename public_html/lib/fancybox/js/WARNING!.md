`fancybox.umd.js`. менять число порядка не поможет: 
этот скрипт в любом месте очереди один раз навсегда записывает в `window` тип `Module`. 
убивает кнопку вставки ссылки в тектовом редакторе.

ФИКСИМ.

Идея такая: перед Fancybox делаем свойство изменяемым, а сразу после него возвращаем `Window`.

1. Создайте файл `lib/fancybox/js/wintag-pre.js` с одной строкой:
```js
Object.defineProperty(window,Symbol.toStringTag,{value:'Window',configurable:true,writable:true});
```
2. Создайте файл `lib/fancybox/js/wintag-post.js` с той же самой строкой:
```js
Object.defineProperty(window,Symbol.toStringTag,{value:'Window',configurable:true,writable:true});
```
3. В `index36.rc.php` замените блок Fancybox JS на этот:
```php
// Fancybox JS — модальные окна/лайтбоксы. 
$wtPre = $fancyboxJs = 'lib/fancybox/js/wintag-pre.js';
$wtPost = $fancyboxJs = 'lib/fancybox/js/wintag-post.js';
$fancyboxJs = 'lib/fancybox/js/fancybox.umd.js';
if (file_exists($fancyboxJs) && file_exists($wtPre) && file_exists($wtPost)) {
    Resources::addFile($wtPre, 'js', 59);
    Resources::addFile($fancyboxJs, 'js', 60);
    Resources::addFile($wtPost, 'js', 61);
}
```
4. Очистите кэш Cotonti, потому что при включённой консолидации скрипты склеиваются в один файл, и обновите страницу через Ctrl+F5.

После этого в консоли `Object.prototype.toString.apply(window)` должно вернуть `"[object Window]"`, а окно ссылки должно работать вместе с Fancybox. Получилось?