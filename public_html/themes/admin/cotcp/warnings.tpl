<!-- 
	* CotCP Admin Theme for CMF Cotonti, PHP v.8.5+, MySQL v.8.4
	*
	* Filename: _ _ _ _ _ _ _ _ _ _ _ _ _ _ warnings.tpl
	* Base path to the file: _ _ _ _ _ themes/admin/{admintheme}/warnings.tpl
	* Main business logic:_ _ _ _ _ _ _ _ _ system/functions.php
	*                      (cot_display_messages, cot_message, cot_error,
	*                       cot_check_messages, cot_clear_messages)
	*                      system/cotemplate.php (класс XTemplate,
	*                                             директива {FILE …})
	* Назначение:
	*   Включаемый фрагмент для вывода трёх классов системных сообщений:
	*     ERROR   — ошибки (cot_error / cot_message(…, 'error', …));
	*     WARNING — предупреждения (cot_message(…, 'warning', …));
	*     DONE    — успешные сообщения (cot_message(…, 'ok', …)).
	*   Сам по себе не является страницей и не открывается по URL.
	*   Не содержит !-- BEGIN: MAIN --, потому что не рендерится
	*   как отдельный объект XTemplate — его содержимое ВКОМПИЛИРУЕТСЯ
	*   в другой шаблон через директиву {FILE "..."}.
	*
	*   ПРИМЕР ПОДКЛЮЧЕНИЯ (в admin.*.tpl, market.admin.tpl и т. п.):
	*       FILE "{PHP.cfg.themes_dir}/admin/{PHP.cfg.admintheme}/warnings.tpl"
	*
	*   Механика подключения (это ответ на «где cot_tplfile('warnings')?»):
	*   — функции cot_tplfile('warnings', ...) в ядре НЕТ, и она
	*     не нужна: этот файл никогда не открывается как отдельный
	*     XTemplate. Он читается как ТЕКСТ и вставляется в исходный
	*     код родительского шаблона ДО компиляции.
	*   — Разворачивание делает класс XTemplate (system/cotemplate.php)
	*     в методе prepare() через:
	*         preg_replace_callback(
	*             '`\{FILE\s+("|\')(.+?)\1\}`',
	*             'XTemplate::restartIncludeFiles',
	*             $code
	*         );
	*   — В restartIncludeFiles():
	*       1. внутри имени файла подставляются теги
	*          ({PHP.cfg.themes_dir}, {PHP.cfg.admintheme}) через
	*          XTemplate::substituteVar();
	*       2. если итоговый путь заканчивается на .tpl и файл
	*          существует — читается через cotpl_read_file();
	*       3. рекурсивно обрабатываются вложенные {FILE "..."};
	*       4. возвращается СОДЕРЖИМОЕ файла как строка.
	*     Дальше compile() разбирает получившуюся смесь (код
	*     родительского шаблона + содержимое warnings.tpl) и
	*     регистрирует блоки ERROR / WARNING / DONE в общем
	*     индексе блоков.
	*   — Никакого XTemplate-объекта для warnings.tpl не создаётся.
	*     Блоки ERROR / WARNING / DONE принадлежат родительскому
	*     шаблону после вставки.
	*
	* Кто и когда парсит эти блоки:
	*   — Функция cot_display_messages($tpl, $block = 'MAIN')
	*     в system/functions.php. Порядок:
	*       1. if (!cot_check_messages()) return;
	*          — если в $_SESSION['cot_messages'][site_id]
	*            нет ни одного сообщения, функция сразу выходит,
	*            блоки не парсятся, контейнеры ERROR/WARNING/DONE
	*            в HTML не появляются (даже если в шаблоне
	*            объявлены соответствующие блоки).
	*       2. $block = (!empty($block)) ? $block.'.' : '';
	*          — для $block='MAIN' префикс 'MAIN.'.
	*       3. Для ошибок:
	*            $errors = cot_get_messages('', 'error');
	*            foreach (...) {
	*                $tpl->assign('ERROR_ROW_MSG', $text);
	*                $tpl->parse($block.'ERROR.ERROR_ROW');
	*            }
	*            $tpl->parse($block.'ERROR');
	*          Для предупреждений и успехов — аналогично, с
	*          WARNING_ROW_MSG / DONE_ROW_MSG.
	*       4. cot_clear_messages();
	*          — сессионные сообщения очищаются: следующая
	*            страница начнёт с пустого списка.
	*   — Контроллеры вызывают cot_display_messages($t) после
	*     сборки переменных и ДО $t->parse('MAIN'). Например,
	*     admin.users.php: cot_display_messages($t); затем
	*     $t->parse('MAIN'). admin.log.php, admin.rights.php,
	*     admin.extrafields.php, admin.cache.php,
	*     admin.cache.disk.php — та же схема.
	*   — Если контроллер передаст другой блок, например
	*     cot_display_messages($t, 'MAIN.BODY'), будут парситься
	*     MAIN.BODY.ERROR, MAIN.BODY.WARNING, MAIN.BODY.DONE.
	*     Текущие контроллеры ядра этот аргумент не используют.
	*   — Часть контроллеров cot_display_messages() не вызывает
	*     (например, admin.infos.php, admin.phpinfo.php,
	*     admin.other.php) — на этих страницах системные
	*     сообщения не отображаются.
	*
	* Теги, assign-нутые в блоки (в самом warnings.tpl их
	* отображают как {ERROR_ROW_MSG} и т. п.):
	*   ERROR_ROW_MSG    — текст ошибки. Если значение совпадает с
	*                      ключом $L, cot_display_messages()
	*                      подставляет локализованную строку,
	*                      иначе выводит значение как есть.
	*   WARNING_ROW_MSG  — текст предупреждения (то же правило).
	*   DONE_ROW_MSG     — текст успешного сообщения (то же правило).
	*
	*   Заголовки блоков:
	*     {PHP.L.Error}   — подпись «Ошибка»;
	*     {PHP.L.Warning} — «Предупреждение»;
	*     {PHP.L.Done}    — «Готово».
	*   Они НЕ assign-ятся из cot_display_messages() — это
	*   обычные языковые ключи, которые XTemplate подставляет
	*   на этапе парсинга через $GLOBALS['L'].
	*
	* Блоки (используются как контейнеры):
	*   ERROR              — контейнер ошибок;
	*   ERROR.ERROR_ROW    — одна ошибка;
	*   WARNING            — контейнер предупреждений;
	*   WARNING.WARNING_ROW — одно предупреждение;
	*   DONE               — контейнер успехов;
	*   DONE.DONE_ROW      — одно успешное сообщение.
	*
	*   Порядок вывода на странице: сначала все ошибки, затем все
	*   предупреждения, затем все успехи. Так задано в
	*   cot_display_messages() — фиксированный порядок, не зависит
	*   от того, в каком порядке их добавляли в код.
	*
	* ПРАВИЛА И ОГРАНИЧЕНИЯ:
	*   • Файл должен быть подключён директивой FILE "..." в том
	*     шаблоне, который потом вызовет cot_display_messages($t).
	*     Без этой директивы функция попытается $tpl->parse(
	*     'MAIN.ERROR.ERROR_ROW') и т. д., но соответствующих блоков
	*     в шаблоне не будет — parse() молча ничего не сделает
	*     (см. XTemplate::parse(): «else throw new Exception…»
	*     закомментирован — блок не найден = ничего не парсится).
	*     Итог: сообщения будут потеряны без всякой ошибки.
	*   • Один контроллер может выводить несколько блоков —
	*     например, у страниц с двумя колонками cot_display_messages()
	*     вызывают для MAIN и для какого-то внутреннего блока.
	*     Тогда cot_clear_messages() сработает после первого вызова,
	*     и во втором блоке сообщений уже не будет. На практике
	*     ядро этого не делает — вызов ровно один.
	*   • Фильтрация по источнику: cot_display_messages() всегда
	*     берёт cot_get_messages('', 'error') — по всем источникам.
	*     То есть в блок ERROR попадут ошибки любого поля и любого
	*     модуля. Локальный фильтр по $src на этой странице
	*     невозможен без кастомной замены cot_display_messages().
	*   • Сообщения хранятся в $_SESSION['cot_messages']
	*     [Cot::$sys['site_id']]. Site_id вычисляется в common.php
	*     из md5(mainurl или site_id). Это значит, что сообщения
	*     изолированы по сайту в пределах одной установки Cotonti
	*     и не «протекают» между разными сайтами на одном сервере.
	*   • Если $_SESSION['cot_messages'][site_id] пуст,
	*     cot_check_messages() → false, cot_display_messages()
	*     выходит немедленно. Пустых контейнеров с заголовками
	*     «Ошибка» без строк в HTML не появится.
	*   • {FILE "..."} подставляет значения тегов внутри имени
	*     файла через XTemplate::substituteVar(). Если $cfg
	*     ['themes_dir'] или $cfg['admintheme'] вдруг будут пусты
	*     на момент вызова, итоговый путь станет некорректным,
	*     file_exists() вернёт false и директива {FILE "..."}
	*     останется в шаблоне как есть. Голых {FILE …} на
	*     странице не будет — XTemplate::compile() их просто
	*     не найдёт в индексе блоков, но и ошибок не выведет.
	*   • Отдельной точки подключения хуков внутри
	*     cot_display_messages() нет. Расширения, которые хотят
	*     добавить свои блоки сообщений, обычно вызывают
	*     cot_message() до cot_display_messages() у контроллера —
	*     и сообщение попадёт в ERROR / WARNING / DONE по своему
	*     классу.
	*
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

<!-- BEGIN: ERROR -->
<div class="alert alert-danger py-3">
    <h4 class="mb-2">{PHP.L.Error}</h4>
    <ul class="mb-0">
        <!-- BEGIN: ERROR_ROW -->
        <li>{ERROR_ROW_MSG}</li>
        <!-- END: ERROR_ROW -->
    </ul>
</div>
<!-- END: ERROR -->

<!-- BEGIN: WARNING -->
<div class="alert alert-warning py-3">
    <h4 class="mb-2">{PHP.L.Warning}</h4>
    <ul class="mb-0">
        <!-- BEGIN: WARNING_ROW -->
        <li>{WARNING_ROW_MSG}</li>
        <!-- END: WARNING_ROW -->
    </ul>
</div>
<!-- END: WARNING -->

<!-- BEGIN: DONE -->
<div class="alert alert-success py-3 mb-5">
    <h4 class="mb-2">{PHP.L.Done}</h4>
    <ul class="mb-0">
        <!-- BEGIN: DONE_ROW -->
        <li>{DONE_ROW_MSG}</li>
        <!-- END: DONE_ROW -->
    </ul>
</div>
<!-- END: DONE -->