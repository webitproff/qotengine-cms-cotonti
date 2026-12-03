<!-- 
	* CotCP Admin Theme for CMF Cotonti, PHP v.8.5+, MySQL v.8.4
	*
	* Filename: _ _ _ _ _ _ _ _ _ _ _ _ _ _ admin.cache.tpl
	* Base path to the file: _ _ _ _ _ themes/admin/{admintheme}/admin.cache.tpl
	* Main business logic:_ _ _ _ _ _ _ _ _ system/admin/admin.cache.php
	* Назначение:
	*   Шаблон страницы «Внутренний кэш» админ-панели Cotonti.
	*   Показывает содержимое таблицы $db_cache (пары ключ-значение
	*   с временем истечения и областью), а также, при активном
	*   memcached/подобном бэкенде, — панель состояния драйвера
	*   памяти (заполнение, доступно, максимум). Позволяет:
	*     • обновить страницу (Refresh) — перечитать содержимое кэша;
	*     • удалить весь кэш (Purge all) — очищает записи БД и памяти
	*       через $cache->clear([COT_CACHE_TYPE_DB, COT_CACHE_TYPE_MEMORY])
	*       и сбрасывает user_auth у всех пользователей;
	*     • удалить один элемент (Delete) — конкретная запись из таблицы
	*       $db_cache по имени;
	*     • показать полностью (Show all) — режим a=showall выводит
	*       значения c_value целиком, без обрезки до 80 символов.
	*   Удаление (purge и delete) — с проверкой CSRF-токена.
	*
	*   ПРИМЕР https://abuyfile.com/ru/admin/cache
	*   ПРИМЕР https://abuyfile.com/ru/admin/cache?a=showall
	*
	* Основные параметры URL:
	*   m=cache                  — раздел «Кэш» (внутренний кэш);
	*   a=purge&x=<token>        — полная очистка кэша
	*                              (cot_check_xg());
	*   a=delete&name=<key>&x=<token>
	*                            — удалить одну запись по имени
	*                              (cot_check_xg());
	*   a=showall                — режим полного вывода значений
	*                              c_value без обрезки.
	*
	* Основные теги шаблона:
	*
	*   Верхняя панель:
	*     ADMIN_CACHE_URL_REFRESH     — URL обновления страницы
	*                                   (m=cache), кнопка class="ajax";
	*     ADMIN_CACHE_URL_PURGE       — URL полной очистки
	*                                   (a=purge + CSRF-токен),
	*                                   кнопка class="ajax";
	*     ADMIN_CACHE_URL_SHOWALL     — URL режима «показать полностью»
	*                                   (a=showall), кнопка class="ajax".
	*
	*   Панель памяти (BEGIN: ADMIN_CACHE_MEMORY):
	*   Выводится только если $cache->mem не пуст (то есть бэкенд
	*   памяти инициализирован).
	*     ADMIN_CACHE_MEMORY_DRIVER       — имя драйвера памяти без
	*                                       суффикса '_driver'
	*                                       (например, memcached, redis);
	*     ADMIN_CACHE_MEMORY_PERCENTBAR   — процент заполнения памяти,
	*                                       целое число для CSS width/aria;
	*     ADMIN_CACHE_MEMORY_AVAILABLE    — доступно памяти (в тех же
	*                                       единицах, что и максимум);
	*                                       при отрицательном значении
	*                                       драйвер возвращает '?';
	*     ADMIN_CACHE_MEMORY_MAX          — максимум памяти.
	*   В шаблоне подписи: {PHP.L.Available}, {PHP.L.bytes}.
	*
	*   Таблица записей кэша (BEGIN: ADMIN_CACHE_ROW):
	*     ADMIN_CACHE_ITEM_NAME       — c_name (имя ключа);
	*     ADMIN_CACHE_REALM           — c_realm (область кэша);
	*     ADMIN_CACHE_EXPIRE          — дата истечения (cot_date
	*                                   'datetime_short' от c_expire)
	*                                   или '-' если c_expire <= 0;
	*     ADMIN_CACHE_SIZE            — длина значения в символах
	*                                   (mb_strlen от htmlspecialchars(c_value));
	*                                   накапливается в общий размер;
	*     ADMIN_CACHE_VALUE           — значение: в обычном режиме —
	*                                   обрезка до 80 символов
	*                                   (cot_cutstring), в режиме
	*                                   a=showall — полностью;
	*     ADMIN_CACHE_ITEM_DEL_URL    — URL удаления одной записи
	*                                   (a=delete + name + CSRF-токен),
	*                                   кнопка class="ajax";
	*     ADMIN_CACHE_ROW_ODDEVEN     — odd/even класс (в PHP assign
	*                                   есть, в вёрстке cotcp не
	*                                   выводится).
	*
	*   Итоговая строка:
	*     ADMIN_CACHE_CACHESIZE       — суммарный размер всех записей
	*                                   (сумма mb_strlen всех c_value
	*                                   после htmlspecialchars).
	*
	* Локализация (используется в шаблоне):
	*   PHP.L.adm_internalcache      — заголовок страницы;
	*   PHP.L.Refresh                — подпись кнопки Refresh;
	*   PHP.L.adm_purgeall           — подпись кнопки Purge all;
	*   PHP.L.adm_cache_showall      — подпись кнопки Show all;
	*   PHP.L.Available              — подпись «Доступно» в панели памяти;
	*   PHP.L.bytes                  — подпись «байт» в панели памяти;
	*   PHP.L.Item                   — заголовок колонки «Элемент»;
	*   PHP.L.Section                — заголовок колонки «Раздел»;
	*   PHP.L.Expire                 — заголовок колонки «Истекает»;
	*   PHP.L.Size                   — заголовок колонки «Размер»;
	*   PHP.L.Value                  — заголовок колонки «Значение»;
	*   PHP.L.Delete                 — подпись кнопки «Удалить»;
	*   PHP.L.Total                  — заголовок итоговой строки.
	*
	* ПРАВИЛА И ОГРАНИЧЕНИЯ (по коду admin.cache.php):
	*   • Доступ: cot_auth('admin','a','R'); при отсутствии — cot_block.
	*   • Если $cache ещё не создан (например, кэш был выключен в
	*     $cfg['cache']), PHP принудительно подгружает систему кэша:
	*     require_once system/cache.php; $cache = new Cache(); $cache->init();
	*     Так шаблон всегда получает актуальный объект $cache.
	*   • Purge (a=purge):
	*       — требует cot_check_xg() — CSRF-токен в GET;
	*       — вызывает $cache->clear([COT_CACHE_TYPE_DB,
	*         COT_CACHE_TYPE_MEMORY]) — очищаются оба бэкенда (таблица
	*         $db_cache и память), если они инициализированы;
	*       — дополнительно выполняется UPDATE $db_users SET user_auth=''
	*         для всех, у кого user_auth <> '' (сброс кэшированных прав);
	*       — при успехе — cot_message('adm_purgeall_done'),
	*         при ошибке — cot_error('Error').
	*   • Delete (a=delete):
	*       — требует cot_check_xg();
	*       — имя записи берётся из GET-параметра name (cot_import TXT)
	*         и прогоняется через $db->prep();
	*       — удаляется одна строка из $db_cache по c_name;
	*       — при успехе — cot_message('adm_delcacheitem'),
	*         при ошибке — cot_error('Error').
	*   • Show all (a=showall) — только переключает режим вывода
	*     ADMIN_CACHE_VALUE (полное значение вместо обрезки до 80).
	*     На данные в БД не влияет.
	*   • Панель памяти ADMIN_CACHE_MEMORY выводится только если
	*     активен драйвер памяти ($cache->mem). Без него — панели нет.
	*   • Размер записи (ADMIN_CACHE_SIZE) считается по длине строки
	*     значения в символах, а не в байтах, и берётся уже после
	*     htmlspecialchars(c_value). То есть число в колонке — не
	*     физический размер в БД, а длина строки в текущем HTML-представлении.
	*   • Итог ADMIN_CACHE_CACHESIZE — сумма этих длин, тоже в символах,
	*     не в байтах.
	*
	* Хуки (в system/admin/admin.cache.php):
	*   admin.cache.first            — после создания $t, до обработки
	*                                  a=purge / a=delete / a=showall
	*                                  и до блока памяти;
	*   admin.cache.loop             — в цикле вывода записей кэша
	*                                  (Part1 : Set до цикла,
	*                                  Part2 : Include в цикле);
	*   admin.cache.tags             — перед финальным $t->parse('MAIN').
	*
	* Source and updates   https://github.com/webitproff/cotcp/
	* Page in Marketplace: https://abuyfile.com/en/market/cotonti/themes/cotcp
	* Help and support:    https://abuyfile.com/en/forums/cotonti/original/skins/cotcp
	*
	* Date: Oct 27, 2026
	*
	* @package cotcp
	* @version 3.3.27
	* @author webitproff
	* @copyright Copyright (c) 2026 webitproff | https://github.com/webitproff
	* @license BSD (Free distribution with saving Copyright (c) 2026 webitproff)
-->

<!-- BEGIN: MAIN --> 
{FILE "{PHP.cfg.themes_dir}/admin/{PHP.cfg.admintheme}/warnings.tpl"} 
<div class="py-4">
  <div class="min-height-50vh d-flex flex-column px-2 px-md-3 py-4">
    <div class="row">
      <div class="col-12">
        <div class="row mb-3">
          <div class="col-12 col-md-4">
            <a href="{ADMIN_CACHE_URL_REFRESH}" class="ajax btn btn-primary w-100">{PHP.L.Refresh}</a>
          </div>
          <div class="col-12 col-md-4">
            <a href="{ADMIN_CACHE_URL_PURGE}" class="ajax btn btn-primary w-100">{PHP.L.adm_purgeall}</a>
          </div>
          <div class="col-12 col-md-4">
            <a href="{ADMIN_CACHE_URL_SHOWALL}" class="ajax btn btn-primary w-100">{PHP.L.adm_cache_showall}</a>
          </div>
        </div>
        <!-- BEGIN: ADMIN_CACHE_MEMORY -->
        <div class="mb-3">
          <h2>{ADMIN_CACHE_MEMORY_DRIVER}</h2>
          <div class="progress mb-2">
            <div class="progress-bar" role="progressbar" style="width: {ADMIN_CACHE_MEMORY_PERCENTBAR}%;" aria-valuenow="{ADMIN_CACHE_MEMORY_PERCENTBAR}" aria-valuemin="0" aria-valuemax="100"></div>
          </div>
          <p>{PHP.L.Available}: {ADMIN_CACHE_MEMORY_AVAILABLE} / {ADMIN_CACHE_MEMORY_MAX} {PHP.L.bytes}</p>
        </div>
        <!-- END: ADMIN_CACHE_MEMORY -->
        <h2>{PHP.L.adm_internalcache}</h2>
        <div class="list-group mb-3">
          <div class="list-group-item list-group-item-dark">
            <div class="row align-items-center fw-bold">
              <div class="col-12 col-md-2">{PHP.L.Item}</div>
              <div class="col-12 col-md-2">{PHP.L.Section}</div>
              <div class="col-12 col-md-2">{PHP.L.Expire}</div>
              <div class="col-12 col-md-2">{PHP.L.Size}</div>
              <div class="col-12 col-md-3">{PHP.L.Value}</div>
              <div class="col-12 col-md-1">{PHP.L.Delete}</div>
            </div>
          </div>
          <!-- BEGIN: ADMIN_CACHE_ROW -->
          <div class="list-group-item">
            <div class="row align-items-center">
              <div class="col-12 col-md-2">{ADMIN_CACHE_ITEM_NAME}</div>
              <div class="col-12 col-md-2">{ADMIN_CACHE_REALM}</div>
              <div class="col-12 col-md-2">{ADMIN_CACHE_EXPIRE}</div>
              <div class="col-12 col-md-2">{ADMIN_CACHE_SIZE}</div>
              <div class="col-12 col-md-3">{ADMIN_CACHE_VALUE}</div>
              <div class="col-12 col-md-1">
                <a title="{PHP.L.Delete}" href="{ADMIN_CACHE_ITEM_DEL_URL}" class="ajax btn btn-danger">{PHP.L.Delete}</a>
              </div>
            </div>
          </div>
          <!-- END: ADMIN_CACHE_ROW -->
          <div class="list-group-item list-group-item-secondary">
            <div class="row align-items-center fw-bold">
              <div class="col-12 col-md-8">{PHP.L.Total}:</div>
              <div class="col-12 col-md-4">{ADMIN_CACHE_CACHESIZE}</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- IF {PHP|cot_plugin_active('cotcp')} AND {PHP.cfg.plugin.cotcp.tplpathenableview} == '1' -->
<!-- IF {PHP|function_exists('cot_debug_tpl_url')} -->
<div class="alert alert-secondary" role="alert">
	<div class="fw-semibold mb-2">{PHP.L.cotcp_path_current_tpl}</div>
	<div class="text-danger fw-semibold">{PHP|cot_debug_tpl_url()}</div>
</div>
<!-- ENDIF -->
<!-- ENDIF -->
<!-- END: MAIN -->