/**
 * tabs.js
 * Кастомный селектор панелей в сайдбаре.
 * Пользователь открывает дропдаун, выбирает нужную панель —
 * она подтягивается в сайдбар, иконка и название в триггере обновляются.
 * Активная панель сохраняется в localStorage.
 */

document.addEventListener('DOMContentLoaded', () => {
  // Ключ для хранения активной вкладки в localStorage
  const STORAGE_KEY = 'sidebar-active-tab';

  // Обёртка селектора
  const selector = document.getElementById('sidebarSelector');
  // Кнопка-триггер
  const toggle = document.getElementById('sidebarSelectorToggle');
  // Выпадающее меню
  const menu = document.getElementById('sidebarSelectorMenu');
  // Блок с текущей иконкой + названием в триггере
  const currentLabel = document.querySelector('.sidebar-selector-current');
  // Все пункты меню
  const items = document.querySelectorAll('.sidebar-selector-item[data-tab]');
  // Все панели внутри .expanded-panels
  const panels = document.querySelectorAll('.expanded-panels .panel-content');

  // Если чего-то нет — выходим
  // Если чего-то нет — выходим
  if (!selector || !toggle || !menu || !items.length || !panels.length) return;

  // Прокрутка выпадающего меню колёсиком мыши.
  // Меню находится внутри .ps-container, на котором инициализирован
  // perfect-scrollbar. Он вешает свой обработчик wheel и вызывает
  // preventDefault на всплывающем событии — это блокирует нативный
  // скролл вложенного списка, хотя скроллбар у него виден.
  // Останавливаем всплытие wheel на уровне меню, чтобы событие
  // не доходило до perfect-scrollbar и браузер скроллил меню сам.
  menu.addEventListener('wheel', (event) => {
    event.stopPropagation();
  }, { passive: true });



  // Открыть меню
  function openMenu() {
    selector.classList.add('open');
    toggle.setAttribute('aria-expanded', 'true');
  }

  // Закрыть меню
  function closeMenu() {
    selector.classList.remove('open');
    toggle.setAttribute('aria-expanded', 'false');
  }

  // Переключить меню
  function toggleMenu() {
    if (selector.classList.contains('open')) {
      closeMenu();
    } else {
      openMenu();
    }
  }

  /**
   * Активирует панель по имени вкладки.
   * @param {string} tabName — значение data-tab (например, "pages")
   * @param {boolean} [save=true] — сохранять ли выбор в localStorage
   */
  function activateTab(tabName, save = true) {
    // Ищем панель с соответствующим id
    const targetPanel = document.getElementById('panel-' + tabName);
    if (!targetPanel) return;

    // Иконка и текст для обновления триггера
    let activeIcon = '';
    let activeText = '';

    // Обновляем активный пункт в меню, попутно забираем иконку и название
    items.forEach((item) => {
      const isActive = item.dataset.tab === tabName;
      item.classList.toggle('active', isActive);
      if (isActive) {
        const icon = item.querySelector('i');
        const text = item.querySelector('span');
        activeIcon = icon ? icon.className : '';
        activeText = text ? text.textContent : '';
      }
    });

    // Обновляем триггер: иконка + название текущей панели
    if (currentLabel) {
      currentLabel.innerHTML =
        (activeIcon ? '<i class="' + activeIcon + '"></i>' : '') +
        '<span class="sidebar-selector-label">' + activeText + '</span>';
    }

    // Переключаем класс d-none: скрыты все панели, кроме целевой
    panels.forEach((panel) => {
      panel.classList.toggle('d-none', panel.id !== 'panel-' + tabName);
    });

    // Сохраняем выбор в localStorage (если нужно)
    if (save) {
      localStorage.setItem(STORAGE_KEY, tabName);
    }
  }

  // Клик по триггеру: переключить меню, не всплывать выше
  toggle.addEventListener('click', (event) => {
    event.stopPropagation();
    toggleMenu();
  });

  // Клик по пункту меню:
  //   — если у пункта есть data-url и он отличается от текущего URL,
  //     переходим на этот URL (страница перезагрузится, вкладка
  //     восстановится автоматически из data-ext <body>);
  //   — иначе просто переключаем панель (например, у пунктов
  //     «plugins» и «elements» своего раздела нет).
  items.forEach((item) => {
    item.addEventListener('click', () => {
      const url = item.dataset.url || '';

      // Переход на раздел, если он задан и отличается от текущего.
      if (url && url !== window.location.href) {
        window.location.href = url;
        return;
      }

      // Без URL или URL совпадает — только переключение панели.
      activateTab(item.dataset.tab);
      closeMenu();
    });
  });

  // Клик вне селектора — закрыть меню
  document.addEventListener('click', (event) => {
    if (!selector.contains(event.target)) closeMenu();
  });

  // Escape — закрыть меню
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') closeMenu();
  });

  // Соответствие кодов Cotonti-расширений (env.ext) именам вкладок сайдбара.
  // Если пользователь зашёл на страницу товара — открывается вкладка market,
  // на страницу статьи — pages, на форум — forums, на профиль — users.
  // Слева — код расширения (env.ext, то что в <body data-ext="...">), 
  // справа — имя вкладки в сайдбаре (data-tab).
  // не забываем запятые !!!
	const EXT_TO_TAB = {
		'admin' : 'admin',    // env.ext = admin   → вкладка data-tab="admin"
		'page'  : 'pages',    // env.ext = page    → вкладка data-tab="pages"
		'market': 'market',   // env.ext = market  → вкладка data-tab="market"
		'forums': 'forums',   // env.ext = forums  → вкладка data-tab="forums"
		'users' : 'users'     // env.ext = users   → вкладка data-tab="users"
	};

  // Комбинированные правила "env.ext : env.m" → имя вкладки сайдбара.
  // Имеют приоритет над EXT_TO_TAB.
  // Нужны для случаев, когда один и тот же env.ext (например "admin")
  // соответствует разным разделам в зависимости от env.m — например,
  // "admin + extrafields" должно открывать панель extrafields, а не admin.
  // Ключ — строка вида "ext:m", как её собирает код ниже (currentExt + ':' + currentM).
  // не забываем запятые !!!
	const EXT_M_TO_TAB = {
		'admin:extrafields': 'extrafields',   // admin/extrafields → вкладка data-tab="extrafields"
		'admin:page'       : 'pages',         // admin/page        → вкладка data-tab="pages"
		'admin:forums'     : 'forums',        // admin/forums      → вкладка data-tab="forums"
		'admin:users'      : 'users',         // admin/users       → вкладка data-tab="users"
		'admin:rights'     : 'users',         // admin/users       → вкладка data-tab="users"
		'admin:rightsbyitem'     : 'users',         // admin/users       → вкладка data-tab="users"
		'admin:market'     : 'market'         // admin/market      → вкладка data-tab="market"
	};

  // Текущее расширение из <body data-ext="...">
  const currentExt = document.body.dataset.ext || '';

  // Текущий модуль из <body data-m="...">
  // (добавляется в header.tpl в теге <body data-ext="{PHP.env.ext}" data-m="{PHP.m}">)
  const currentM = document.body.dataset.m || '';

  // Имя вкладки по комбинированному правилу "ext:m" (если есть)
  const tabFromExtM = EXT_M_TO_TAB[currentExt + ':' + currentM] || '';

  // Имя вкладки, соответствующее текущей странице (или пусто).
  // Приоритет: сначала пробуем комбинированное правило, потом общее по ext.
  const tabFromExt = tabFromExtM || EXT_TO_TAB[currentExt] || '';

  // Есть ли такая вкладка среди пунктов селектора
  const tabFromExtExists = tabFromExt &&
    Array.prototype.some.call(items, (it) => it.dataset.tab === tabFromExt);

  if (tabFromExtExists) {
    // 1) Приоритет — вкладка по текущей локации.
    //    Сохраняем её в localStorage, чтобы при возврате на «нейтральные»
    //    страницы (главная, поиск, контакты) открывался тот же раздел.
    activateTab(tabFromExt, true);
  } else {
    // 2) Локация не распознана — фолбэк на localStorage,
    //    затем на класс active в HTML, затем на первую доступную.
    const savedTab = localStorage.getItem(STORAGE_KEY);
    const savedPanel = savedTab ? document.getElementById('panel-' + savedTab) : null;

    if (savedPanel) {
      activateTab(savedTab, false);
    } else {
      const activeItem = document.querySelector('.sidebar-selector-item[data-tab].active');
      const fallback = activeItem ? activeItem.dataset.tab : items[0].dataset.tab;
      activateTab(fallback, false);
    }
  }
});