<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=admin.config.first
[END_COT_EXT]
==================== */

/**
 * ============================================================================
 * cotcp.admin.config.first.php — хук-файл плагина CotCP для подстановки
 *                                собственных заголовков, подсказок и блоков
 *                                расширенной справки в каждую из трёх вкладок
 *                                страницы «Конфигурация» админ-панели.
 * ============================================================================
 *
 * Назначение:
 *   Заменяет объект XTemplate, созданный ядром на странице
 *   system/admin/admin.config.php, на собственный подкласс
 *   CotcpAdminConfigXTemplate, который считает вызовы метода parse()
 *   для блока MAIN.DEFAULT.ADMIN_CONFIG_COL и перед каждым таким вызовом
 *   присваивает свой набор тегов заголовка/подсказки/справки.
 *
 *   За счёт подмены $t до начала switch ($n) ядро дальше продолжает
 *   работать с уже подменённым объектом — патч ядра не требуется.
 *
 *   Итог: на каждой из трёх вкладок (Core / Modules / Plugins) в шаблоне
 *   admin.config.tpl доступны свои значения тегов:
 *     {ADMIN_CONFIG_COL_TITLE}
 *     {ADMIN_CONFIG_COL_TITLE_HINT}
 *     {ADMIN_CONFIG_COL_EXTENDED_INFO}
 *
 *   Значения берутся из языкового файла плагина cotcp.
 *
 * Место в архитектуре:
 *   - Файл плагина:           plugins/cotcp/cotcp.admin.config.first.php
 *   - Плагин:                 cotcp
 *   - Хук:                    admin.config.first
 *   - Родительский файл ядра: system/admin/admin.config.php
 *   - Родительский шаблон:    themes/admin/{admintheme}/admin.config.tpl
 *   - Шаблонизатор ядра:      system/cotemplate.php
 *                             (классы XTemplate, Cotpl_block, Cotpl_data)
 *   - Подключение плагина:    require_once cot_incfile('cotcp', 'plug');
 *   - Обнаружение хука:       cot_getextplugins('admin.config.first')
 *
 * Точка срабатывания в system/admin/admin.config.php:
 *
 *     $t = new XTemplate(cot_tplfile('admin.config', 'core'));
 *
 *     /* === Hook === * /
 *     foreach (cot_getextplugins('admin.config.first') as $pl) {
 *         include $pl;
 *     }
 *     /* ===== * /
 *
 *     switch ($n) { ... }
 *
 *   Хук admin.config.first срабатывает ДО switch, но ПОСЛЕ создания $t.
 *   Поэтому в момент его вызова $t уже существует, а parse() для блока
 *   ADMIN_CONFIG_COL ещё не вызывался ни разу.
 *
 *   Помимо 'admin.config.first' в родительском файле есть и другие хуки:
 *     - admin.config.edit.first
 *     - admin.config.edit.update.done
 *     - admin.config.edit.reset.done
 *     - admin.config.edit.main
 *     - admin.config.edit.loop
 *     - admin.config.edit.tags
 *     - admin.config.default.tags
 *     - admin.config.tags
 *   Ни один из них не даёт возможности отдельно подставить теги
 *   в каждую из трёх итераций блока ADMIN_CONFIG_COL, потому что все
 *   три итерации идут подряд до ближайшего хука. Именно поэтому
 *   используется подмена $t на подкласс с перехватом parse().
 *
 * Переменные хука (доступны из scope system/admin/admin.config.php):
 *   XTemplate $t
 *       Объект шаблона admin.config.tpl, созданный ядром до срабатывания
 *       хука. На момент вызова хука ещё не парсился.
 *
 *   string $n
 *       Режим страницы ('edit' или пусто). На момент хука уже доступен.
 *
 *   string $a
 *       Действие ('update', 'reset' или пусто). На момент хука уже доступен.
 *
 * Класс CotcpAdminConfigXTemplate:
 *   Наследник XTemplate, объявляется в этом же файле.
 *   Переопределяет метод parse($block) — считает вызовы для
 *   'MAIN.DEFAULT.ADMIN_CONFIG_COL' и на каждом таком вызове
 *   делает $this->assign([...]) до parent::parse($block).
 *
 *   Счётчик $cfgColCount:
 *       1 → Core    → cotcp_config_core_intab_*
 *       2 → Modules → cotcp_config_module_intab_*
 *       3 → Plugins → cotcp_config_plug_intab_*
 *       >3 → ничего не подставляется, просто идёт parent::parse.
 *
 *   Класс объявляется с guard-условием class_exists(..., false), чтобы
 *   повторный include файла-хука в рамках одного запроса не приводил
 *   к фатальной ошибке "cannot redeclare class".
 *
 * Присваиваемые теги (доступны в admin.config.tpl внутри ADMIN_CONFIG_COL):
 *   {ADMIN_CONFIG_COL_TITLE}
 *       Заголовок вкладки. Для итераций 1/2/3 берётся из ключей
 *       cotcp_config_core_intab_title / cotcp_config_module_intab_title /
 *       cotcp_config_plug_intab_title.
 *
 *   {ADMIN_CONFIG_COL_TITLE_HINT}
 *       Краткая подсказка под заголовком. Ключи
 *       cotcp_config_core_intab_title_hint /
 *       cotcp_config_module_intab_title_hint /
 *       cotcp_config_plug_intab_title_hint.
 *
 *   {ADMIN_CONFIG_COL_EXTENDED_INFO}
 *       Расширенный блок справки. Ключи
 *       cotcp_config_core_intab_extended_info /
 *       cotcp_config_module_intab_extended_info /
 *       cotcp_config_plug_intab_extended_info.
 *
 * Ключи локализации (cotcp.ru.lang.php / cotcp.en.lang.php):
 *
 *   $L['cotcp_plug_config_core_intab_title']
 *   $L['cotcp_plug_config_core_intab_title_hint']
 *   $L['cotcp_plug_config_core_intab_extended_info']
 *
 *   $L['cotcp_plug_config_module_intab_title']
 *   $L['cotcp_plug_config_module_intab_title_hint']
 *   $L['cotcp_plug_config_module_intab_extended_info']
 *
 *   $L['cotcp_plug_config_plug_intab_title']
 *   $L['cotcp_plug_config_plug_intab_title_hint']
 *   $L['cotcp_plug_config_plug_intab_extended_info']
 *
 *   Отсутствующие ключи безопасны: используется оператор ?? '', тег
 *   останется пустой строкой, страница не сломается.
 *
 * Возвращаемое значение:
 *   Нет. Хук работает через сайд-эффект: подменяет локальную переменную
 *   $t в области видимости system/admin/admin.config.php.
 *
 * ВАЖНЫЕ ЗАВИСИМОСТИ:
 *   - cot_incfile('cotcp', 'plug')
 *       Подключает основной файл плагина cotcp.
 *
 *   - XTemplate
 *       Шаблонизатор Cotonti (system/cotemplate.php). Обязательное
 *       условие: класс должен существовать и быть загружен.
 *       При подмене $t создаётся новый объект на основе $t->filename —
 *       публичное свойство XTemplate::$filename хранит путь к исходному
 *       файлу шаблона. Оно заполняется в конструкторе XTemplate.
 *
 *   - Cotpl_block
 *       Класс блока XTemplate (используется неявно через родительский
 *       XTemplate). В этом файле напрямую не используется.
 *
 *   - Cot::$L
 *       Языковой массив. Обязательное условие: ключи cotcp_config_*_intab_*
 *       должны быть загружены (lang-файл плагина cotcp подключается
 *       автоматически ядром при require_once cot_incfile('cotcp', 'plug')).
 *
 *   - $t->filename
 *       Публичное свойство XTemplate, хранящее путь к загруженному
 *       шаблону. Используется для создания нового объекта того же
 *       шаблона под другим классом. Если свойство пустое — new
 *       CotcpAdminConfigXTemplate('') выбросит исключение. Проверка
 *       на непустоту не делается, потому что в admin.config.first $t
 *       всегда создан ядром как new XTemplate(cot_tplfile('admin.config', 'core')).
 *
 * ПРАВИЛА ИСПОЛЬЗОВАНИЯ:
 *   1. Файл вызывается автоматически ядром через хук admin.config.first —
 *      вручную не подключается.
 *   2. Ранний return при пустом $t или при $t, не являющемся экземпляром
 *      XTemplate, — обязателен.
 *   3. Класс CotcpAdminConfigXTemplate объявляется с guard-условием
 *      class_exists, чтобы повторный include файла не приводил к ошибке
 *      "cannot redeclare class".
 *   4. Метод parse() обязан возвращать parent::parse($block) — иначе
 *      ядро не получит объект $t для chained-вызовов.
 *   5. Теги {ADMIN_CONFIG_COL_TITLE}, {ADMIN_CONFIG_COL_TITLE_HINT},
 *      {ADMIN_CONFIG_COL_EXTENDED_INFO} должны быть размещены в шаблоне
 *      admin.config.tpl внутри блока ADMIN_CONFIG_COL, в нужных местах
 *      (обычно: title — под <h2>, hint — после, extended_info — в блоке
 *      alert/предупреждения перед списком).
 *   6. Если итераций ADMIN_CONFIG_COL окажется больше трёх (нестандартный
 *      родительский код) — для 4-й и последующих ничего не подставится,
 *      теги останутся пустыми.
 *   7. Значения из Cot::$L берутся через ?? '' — безопасно при отсутствии
 *      ключей локализации.
 *   8. При смене admintheme подмена $t работает так же — класс CotCP не
 *      зависит от имени админ-темы.
 *
 * ПРЕДУПРЕЖДЕНИЯ:
 *   - Подмена $t внутри хука возможна только потому, что include файла-
 *     хука выполняется в той же области видимости, что и родительский
 *     system/admin/admin.config.php. Если Cotonti изменит способ вызова
 *     плагинов (например, include внутри функции или метода) — подмена
 *     перестанет работать.
 *   - Если другие плагины на этом же хуке admin.config.first тоже
 *     подменяют $t, побеждает тот, чей include отработал последним
 *     в цикле foreach. Порядок include определяется порядком регистрации
 *     плагинов (pl_hook, pl_order) в таблице cot_plugins.
 *   - Класс CotcpAdminConfigXTemplate определён в глобальном пространстве
 *     имён без namespace. Если в проекте появится такой же класс — будет
 *     конфликт "cannot redeclare class".
 *   - Если шаблон admin.config.tpl не содержит блока
 *     ADMIN_CONFIG_COL или вызовов parse('MAIN.DEFAULT.ADMIN_CONFIG_COL'),
 *     теги некуда подставлять — на странице они просто не появятся.
 *   - Если шаблон содержит теги {ADMIN_CONFIG_COL_TITLE} и т. п., но
 *     не внутри блока ADMIN_CONFIG_COL, они не будут подставлены
 *     в контексте нужной итерации.
 *   - Метод parse() вызывается также для MAIN, MAIN.DEFAULT, MAIN.EDIT
 *     и других блоков — счётчик срабатывает только на точное совпадение
 *     строки 'MAIN.DEFAULT.ADMIN_CONFIG_COL'.
 *   - Перехват parse() не влияет на render/out, только на parse.
 *   - Не вызывать хук до инициализации XTemplate (до хука 'rc').
 *   - Не вызывать в input-стадии: XTemplate ещё не инициализирован.
 *
 * ЧТО ЧАСТО УПУСКАЮТ:
 *   - Проверку empty($t) и instanceof XTemplate — при прямом вызове
 *     файла может быть fatal error.
 *   - Guard class_exists(..., false) — повторный include даст fatal
 *     "cannot redeclare class".
 *   - return parent::parse($block) — ядро упадёт или шаблон отрендерится
 *     частично.
 *   - Точное совпадение строки $block === 'MAIN.DEFAULT.ADMIN_CONFIG_COL' —
 *     любое опечатывание в имени блока приведёт к тому, что подстановка
 *     не сработает, а ошибок не будет.
 *   - Наличие в шаблоне всех трёх тегов внутри ADMIN_CONFIG_COL — если
 *     тег отсутствует, он просто не отрендерится, но assign всё равно
 *     произойдёт.
 *   - Наличие всех ключей локализации в cotcp.ru.lang.php и cotcp.en.lang.php —
 *     если ключа нет, тег останется пустой строкой.
 *   - Учёт того, что счётчик итераций считает именно вызовы parse()
 *     для блока, а не количество фактически выведенных вкладок. Если
 *     родительский код вызовет parse('MAIN.DEFAULT.ADMIN_CONFIG_COL')
 *     больше или меньше трёх раз — соответствие core/module/plug
 *     сместится или оборвётся.
 *   - Удаление старого cotcp.admin.config.default.tags.php — при наличии
 *     двух файлов одновременно будет двойная подстановка.
 *
 * @see XTemplate
 * @see Cotpl_block
 * @see cot_incfile()
 * @see cot_getextplugins()
 * @see system/admin/admin.config.php
 * @see system/cotemplate.php
 * @see plugins/cotcp/lang/cotcp.ru.lang.php
 * @see plugins/cotcp/lang/cotcp.en.lang.php
 * @see themes/admin/cotcp/admin.config.tpl
 *
 * @example
 *   Пример 1. Фрагмент admin.config.tpl — блок ADMIN_CONFIG_COL:
 *
 *     <!-- BEGIN: ADMIN_CONFIG_COL -->
 *     <div class="tab-pane fade" role="tabpanel" data-caption="{ADMIN_CONFIG_COL_TITLE}">
 *         <h2>{ADMIN_CONFIG_COL_TITLE}</h2>
 *         <!-- IF {ADMIN_CONFIG_COL_TITLE_HINT} -->
 *         <p class="text-muted small">{ADMIN_CONFIG_COL_TITLE_HINT}</p>
 *         <!-- ENDIF -->
 *         <!-- IF {ADMIN_CONFIG_COL_EXTENDED_INFO} -->
 *         <div class="alert alert-info">{ADMIN_CONFIG_COL_EXTENDED_INFO}</div>
 *         <!-- ENDIF -->
 *         <ul class="cfg list-group">
 *             <!-- BEGIN: ADMIN_CONFIG_ROW -->
 *             ...
 *             <!-- END: ADMIN_CONFIG_ROW -->
 *         </ul>
 *     </div>
 *     <!-- END: ADMIN_CONFIG_COL -->
 *
 * @example
 *   Пример 2. Минимальный набор ключей локализации в
 *   plugins/cotcp/lang/cotcp.ru.lang.php:
 *
 *     $L['cotcp_plug_config_core_intab_title']           = 'Настройки ядра';
 *     $L['cotcp_plug_config_core_intab_title_hint']      = 'Просмотр и редактирование ...';
 *     $L['cotcp_plug_config_core_intab_extended_info']   = 'Расширенная справка ...';
 *
 *     $L['cotcp_plug_config_module_intab_title']         = 'Настройки модулей';
 *     $L['cotcp_plug_config_module_intab_title_hint']    = 'Просмотр и редактирование ...';
 *     $L['cotcp_plug_config_module_intab_extended_info'] = 'Расширенная справка ...';
 *
 *     $L['cotcp_plug_config_plug_intab_title']           = 'Настройки плагинов';
 *     $L['cotcp_plug_config_plug_intab_title_hint']      = 'Просмотр и редактирование ...';
 *     $L['cotcp_plug_config_plug_intab_extended_info']   = 'Расширенная справка ...';
 *
 * @example
 *   Пример 3. Момент срабатывания хука в system/admin/admin.config.php:
 *
 *     $t = new XTemplate(cot_tplfile('admin.config', 'core'));
 *
 *     /* === Hook === * /
 *     foreach (cot_getextplugins('admin.config.first') as $pl) {
 *         include $pl;   // ← здесь выполняется этот файл, $t подменяется
 *     }
 *     /* ===== * /
 *
 *     switch ($n) {
 *         case 'edit': ...
 *         default:
 *             ...
 *             $t->parse('MAIN.DEFAULT.ADMIN_CONFIG_COL'); // ← счётчик 1 (Core)
 *             ...
 *             $t->parse('MAIN.DEFAULT.ADMIN_CONFIG_COL'); // ← счётчик 2 (Modules)
 *             ...
 *             $t->parse('MAIN.DEFAULT.ADMIN_CONFIG_COL'); // ← счётчик 3 (Plugins)
 *     }
 *
 * @example
 *   Пример 4. Что делает подкласс по шагам:
 *
 *     // Ядро: $t = new XTemplate('admin.config.tpl');
 *     // Хук: $t = new CotcpAdminConfigXTemplate($t->filename);
 *     // Ядро: $t->parse('MAIN.DEFAULT.ADMIN_CONFIG_COL');
 *     //   → cfgColCount = 1
 *     //   → assign ADMIN_CONFIG_COL_TITLE = $L['cotcp_plug_config_core_intab_title']
 *     //   → assign ADMIN_CONFIG_COL_TITLE_HINT = $L['cotcp_plug_config_core_intab_title_hint']
 *     //   → assign ADMIN_CONFIG_COL_EXTENDED_INFO = $L['cotcp_plug_config_core_intab_extended_info']
 *     //   → parent::parse('MAIN.DEFAULT.ADMIN_CONFIG_COL')
 *     // Далее то же самое для итераций 2 и 3.
 *
 *
 *     Актуальным остаётся только этот файл:
 *     plugins/cotcp/cotcp.admin.config.first.php
 */

defined('COT_CODE') or die('Wrong URL');

require_once cot_incfile('cotcp', 'plug');

// Ранний выход, если объект шаблона не создан или не является XTemplate
if (empty($t) || !($t instanceof XTemplate)) {
    // Нечего подменять — ядро создаст/использует свой XTemplate
    return;
}

// Защита от повторного объявления класса при повторном include
if (!class_exists('CotcpAdminConfigXTemplate', false)) {
    /**
     * Подкласс XTemplate, подменяющий объект шаблона в admin.config.php.
     * Считает вызовы parse() для блока MAIN.DEFAULT.ADMIN_CONFIG_COL
     * и перед каждым вызовом присваивает свой набор тегов.
     */
    class CotcpAdminConfigXTemplate extends XTemplate
    {
        /**
         * Счётчик вызовов parse() для блока MAIN.DEFAULT.ADMIN_CONFIG_COL.
         * @var int
         */
        private int $cfgColCount = 0;

        /**
         * Переопределённый метод parse(). Перед вызовом родительского
         * parse() считает итерации блока ADMIN_CONFIG_COL и присваивает
         * теги заголовка, подсказки и расширенной справки.
         *
         * @param string $block Имя блока XTemplate
         * @return XTemplate   $this (для chained-вызовов)
         */
        public function parse($block = 'MAIN')
        {
            // Реагируем только на блок трёх вкладок страницы «Конфигурация»
            if ($block === 'MAIN.DEFAULT.ADMIN_CONFIG_COL') {
                // Увеличиваем счётчик текущей итерации
                $this->cfgColCount++;

                // Карта соответствия номера итерации и префикса ключей локализации
                $map = [
                    1 => 'cotcp_plug_config_core_intab',
                    2 => 'cotcp_plug_config_module_intab',
                    3 => 'cotcp_plug_config_plug_intab',
                ];

                // Определяем префикс для текущей итерации или null, если больше 3
                $prefix = $map[$this->cfgColCount] ?? null;
                // Если итерация в диапазоне 1..3 — подставляем теги
                if ($prefix !== null) {
                    $this->assign([
                        // Заголовок вкладки
                        'ADMIN_CONFIG_COL_TITLE'         => Cot::$L[$prefix . '_title']         ?? '',
                        // Краткая подсказка под заголовком
                        'ADMIN_CONFIG_COL_TITLE_HINT'    => Cot::$L[$prefix . '_title_hint']    ?? '',
                        // Расширенный блок справки
                        'ADMIN_CONFIG_COL_EXTENDED_INFO' => Cot::$L[$prefix . '_extended_info'] ?? '',
                    ]);
                }
            }

            // Обязательный вызов родительского parse() — без него шаблон не соберётся
            return parent::parse($block);
        }
    }
}

// Подменяем объект XTemplate на подкласс, используя тот же файл шаблона
$t = new CotcpAdminConfigXTemplate($t->filename);