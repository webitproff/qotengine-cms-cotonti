<!-- 
	* CotCP Admin Theme for CMF Cotonti, PHP v.8.5+, MySQL v.8.4
	*
	* Filename: _ _ _ _ _ _ _ _ _ _ _ _ _ _ message.tpl
	* Base path to the file: _ _ _ _ _ themes/admin/{admintheme}/message.tpl
	* Main business logic:_ _ _ _ _ _ _ _ _ system/message.php
	*                      system/functions.php → cot_die_message()
	* Назначение:
	*   Шаблон системной страницы сообщений Cotonti. Рендерит
	*   заголовок и тело одного сообщения (ошибка, служебное
	*   уведомление, подтверждение действия). Открывается по двум
	*   независимым сценариям — см. «Два способа открытия».
	*   Является fallback-шаблоном для cot_die_message(), если для
	*   конкретного кода сообщения нет отдельного
	*   error.<code>.tpl.
	*
	*   ПРИМЕР https://abuyfile.com/ru/message?msg=404
	*   ПРИМЕР https://abuyfile.com/ru/message?msg=920&redirect=<base64>
	*
	* Основные параметры URL (обрабатывает system/message.php):
	*   msg=<int>            — код сообщения. Каждому коду
	*                          соответствуют строки $L['msg<code>_title']
	*                          и $L['msg<code>_body'] из lang/{lang}/
	*                          message.{lang}.lang.php;
	*   num=<int>            — числовой параметр; используется
	*                          только в msg=153 (дата);
	*   rc=<int>             — код редиректа через switch ($rc);
	*                          поддерживаются 100, 101, 102, 103, 200;
	*   m=<код>              — код модуля/плагина; используется
	*                          в msg=920 для загрузки
	*                          module/plugin lang-файла (чтобы
	*                          $L['lng'] существовал);
	*   lng=<строка>         — имя языкового ключа; используется
	*                          в msg=920. Если ключ есть в $L —
	*                          выводится его значение, иначе
	*                          значение выводится как есть;
	*   redirect=<base64>    — base64-кодированный URL; для msg=920
	*                          это URL подтверждения действия,
	*                          для msg=100/930 — куда вернуться
	*                          после логина, для msg=404 и др.
	*                          используется как значение в MESSAGE_BODY.
	*
	* Два способа открытия шаблона:
	*
	*   1. system/message.php (root message.php):
	*        — доступен по URL /message?msg=… (или через роутинг);
	*        — $tpl_type = (defined('COT_ADMIN') || $m == 'admin')
	*          ? 'core' : 'module';
	*        — $t = new XTemplate(cot_tplfile('message', $tpl_type));
	*        — для админ-темы cotcp при COT_ADMIN = true
	*          cot_tplfile() найдёт themes/admin/cotcp/message.tpl.
	*
	*   2. cot_die_message() из system/functions.php:
	*        — используется внутри ядра для принудительного
	*          рендеринга страницы с ошибкой (404, 403, 500, 950…);
	*        — $tpl_type = defined('COT_ADMIN') ? 'core' : 'module';
	*        — сначала пробует cot_tplfile("error.$code", $tpl_type):
	*          если такой шаблон существует — используется он,
	*          а message.tpl НЕ подключается;
	*        — если error.<code>.tpl нет — cot_tplfile('message',
	*          $tpl_type), то есть наш message.tpl;
	*        — если и его нет (file_exists = false) — выводится
	*          голый $body без шаблона;
	*        — в рендере участвуют те же теги, что и в п. 1
	*          (MESSAGE_TITLE, MESSAGE_BODY, AJAX_MODE), плюс
	*          MESSAGE_BASEHREF, MESSAGE_STYLESHEET,
	*          MESSAGE_REDIRECT, которые в шаблоне cotcp не
	*          используются;
	*        — после рендера срабатывает хук die.message и exit.
	*
	* Основные теги шаблона:
	*
	*   ===== Управляющие =====
	*     AJAX_MODE            — присваивается в двух случаях:
	*                            в message.php — только если
	*                            defined('COT_AJAX') && COT_AJAX;
	*                            в cot_die_message() — всегда
	*                            (true или false).
	*                            В шаблоне обёртка IF !{AJAX_MODE}
	*                            скрывает <h2> с заголовком при
	*                            AJAX-запросе. При COT_AJAX в
	*                            message.php вместо этого страница
	*                            не содержит <h2>, а только alert.
	*
	*   ===== Содержимое сообщения =====
	*     MESSAGE_TITLE        — заголовок. Формируется в
	*                            message.php:
	*                              $title = $L['msg'.$msg.'_title'];
	*                              $title .= ($usr['isadmin'])
	*                                  ? ' (#' . $msg . ')' : '';
	*                            Для администраторов добавляется
	*                            служебный суффикс «(#<code>)».
	*                            При пустом $title/$body PHP
	*                            подменяет их на msg950.
	*     MESSAGE_BODY         — тело. Формируется из
	*                            $L['msg'.$msg.'_body'] с возможными
	*                            дополнениями:
	*                              • msg=153 — добавляется
	*                                отформатированная дата из $num
	*                                (cot_rc('msg_code_153_date', …));
	*                              • msg=920 — может быть подменено
	*                                значением $L['lng'], если
	*                                GET-параметр lng задан;
	*                              • для 400/401/403/404/500 —
	*                                redirect может быть раскодирован
	*                                из base64 и вставлен в текст;
	*                              • для msg=100/930 — $ru содержит
	*                                URL логина;
	*                            К MESSAGE_BODY также добавляется
	*                            фрагмент «редирект через N секунд»
	*                            ($L['msgredir']) и в $out['head']
	*                            прописывается мета-refresh
	*                            (cot_rc('msg_code_redir_head', …)),
	*                            если определён $rc или $rd.
	*
	*   ===== Блок подтверждения (BEGIN: MESSAGE_CONFIRM) =====
	*   Выводится ТОЛЬКО при $msg == 920 (confirm dialogs).
	*   Парсится вручную в message.php:
	*     $t->assign([… MESSAGE_CONFIRM_YES, MESSAGE_CONFIRM_NO …]);
	*     $t->parse('MAIN.MESSAGE_CONFIRM');
	*   (в cot_die_message() блок MESSAGE_CONFIRM не парсится).
	*
	*     MESSAGE_CONFIRM_YES  — URL кнопки «Да». Берётся из
	*                            base64_decode($redirect).
	*                            Если в раскодированной строке есть
	*                            кавычки, пробел, двоеточие —
	*                            $redirect обнуляется, тогда
	*                            href становится пустым.
	*     MESSAGE_CONFIRM_NO   — URL кнопки «Нет»:
	*                            HTTP_REFERER, если он с того же
	*                            домена (preg_match по $sys['domain']),
	*                            иначе cot_url('index').
	*
	*     {PHP.L.Yes} / {PHP.L.No} — подписи кнопок.
	*
	*   ===== Не используются в этом шаблоне, но присваиваются
	*          в cot_die_message() =====
	*     MESSAGE_BASEHREF, MESSAGE_STYLESHEET, MESSAGE_REDIRECT —
	*     в cotcp/message.tpl тегов для них нет. Если нужен
	*     отдельный код для cot_die_message-сценария — только
	*     через error.<code>.tpl или переопределение шаблона.
	*
	* ПРАВИЛА И ОГРАНИЧЕНИЯ:
	*   • Шаблон сам не решает, какой код сообщения обрабатывать —
	*     это делает switch($msg) в message.php. Диапазон:
	*       100, 102, 153     — пользовательские сценарии;
	*       400, 401, 403, 404, 500 — ошибки страниц;
	*       916               — служебное сообщение админки;
	*       920               — диалог подтверждения;
	*       930               — отказ гостю (нужен логин).
	*     При пустых $title/$body выводится msg950.
	*   • Редирект-мета и текст «msgredir» добавляются, если
	*     определён $rc (только при кодах 100, 101, 102, 103, 200)
	*     или $rd > 0 (иначе $rd = 5). См. второй switch по $rc в
	*     message.php.
	*   • Локализация подключается с трюком: сначала
	*     cot_langfile('message', 'core'), затем array_merge($L,
	*     $temp_L), где $temp_L — язык темы. Это позволяет теме
	*     переопределять строки msg<code>_* в своих lang-файлах
	*     без правок ядра.
	*   • Для msg=930 при $usr['id'] > 0 ничего не делает (пустой
	*     case). Для неавторизованных редиректит на login с
	*     redirect=$redirect, кроме случая, когда в раскодированном
	*     $redirect встречается «&x=» или «?x=» — это защита от
	*     использования xg-токена как URL.
	*   • message.php не вызывает cot_display_messages($t) —
	*     {FILE ".../warnings.tpl"} в этом шаблоне отсутствует,
	*     и системные сообщения (cot_error / cot_message) на этой
	*     странице не показываются.
	*   • cot_die_message() ставит HTTP-статус по коду сообщения
	*     через статический массив $msg_status. Пример:
	*     404 → «404 Not Found», 500 → «500 Internal Server Error»,
	*     920 → «200 OK», 950 → «403 Forbidden».
	*     Для кодов вне таблицы статус не переопределяется.
	*   • Для message.php HTTP-статус остаётся 200 OK,
	*     если не выставлен явно. Заголовок страницы берётся
	*     из $out['subtitle'] = $title, к нему добавляется noindex
	*     ($out['head'] .= $R['code_noindex']).
	*   • error.<code>.tpl имеет приоритет в cot_die_message():
	*     если в теме существует файл вида themes/admin/cotcp/
	*     error.404.tpl (или в другой директории поиска), он
	*     будет использован вместо message.tpl — тогда все теги
	*     выше присваиваются в error.<code>.tpl, а не в этот
	*     шаблон. Состав тегов совпадает.
	*
	* Хуки:
	*   В system/message.php:
	*     message.first        — до switch($msg);
	*     message.main         — после всех switch, до рендера;
	*     message.tags         — перед $t->parse('MAIN');
	*                            после assign MESSAGE_TITLE/BODY и
	*                            парсинга MESSAGE_CONFIRM (при msg=920).
	*   В system/functions.php → cot_die_message():
	*     die.message          — после $t->out('MAIN'), перед exit.
	*                            Срабатывает для всех кодов, рендерящихся
	*                            через cot_die_message() — в том числе
	*                            при использовании error.<code>.tpl.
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
<!-- IF !{AJAX_MODE} -->
<div class="px-4 py-4">
    <h2 class="mb-3">{MESSAGE_TITLE}</h2>
<!-- ENDIF -->
    <div class="alert alert-warning">
        <p class="mb-0">{MESSAGE_BODY}</p>
		<hr>
        <!-- BEGIN: MESSAGE_CONFIRM -->
        <ul id="yesno" class="list-inline mt-3 mb-0">
            <li class="list-inline-item">
                <a id="confirmYes" href="{MESSAGE_CONFIRM_YES}" class="confirmButton btn btn-lg btn-danger"><i class="fa-solid fa-triangle-exclamation fa-xl me-2"></i>{PHP.L.Yes}</a>
            </li>
            <li class="list-inline-item">
                <a id="confirmNo" href="{MESSAGE_CONFIRM_NO}" class="confirmButton btn btn-lg btn-primary">{PHP.L.No}</a>
            </li>
        </ul>
        <!-- END: MESSAGE_CONFIRM -->
    </div>
<!-- IF !{AJAX_MODE} -->
</div>
<!-- ENDIF -->
<!-- END: MAIN -->