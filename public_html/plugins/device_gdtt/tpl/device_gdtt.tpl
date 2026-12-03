<!-- BEGIN: MAIN -->
<div class="border-bottom border-secondary py-3 px-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item active fw-bold">{PHP.L.device_gdtt_demo_title}</li>
        </ol>
    </nav>
</div>

<div class="gdtt-demo container-fluid px-3 px-lg-5 py-5">
    {FILE "{PHP.cfg.themes_dir}/{PHP.usr.theme}/warnings.tpl"}

    <div class="card mb-4">
        <div class="card-header">
            <h2 class="h4 mb-0">{DEVICE_GDTT_TITLE}</h2>
        </div>
        <div class="card-body">
            <p class="card-text">{DEVICE_GDTT_INTRO}</p>

            <form method="get" action="{DEVICE_GDTT_FORM_ACTION}" class="row g-2 align-items-center">
                <!-- IF {PHP.cfg.plugin.urleditor.preset} !== 'handy' -->
                <input type="hidden" name="e" value="device_gdtt" />
                <!-- ENDIF -->
                <!-- IF {PHP.out.gdtt_tpl} -->
                <!-- Пробрасывает GET-параметр tpl при смене demo-режима,
                     чтобы селектор не терял кастомный шаблон, если он был задан. -->
                <input type="hidden" name="tpl" value="{PHP.out.gdtt_tpl}" />
                <!-- ENDIF -->
                <label for="gdtt-demo-select" class="col-auto col-form-label">{DEVICE_GDTT_SELECTOR_LBL}:</label>
                <div class="col-auto">{DEVICE_GDTT_SELECTOR}</div>
            </form>
        </div>
    </div>

    <!-- IF {DEVICE_GDTT_DEMO_ACTIVE} -->
    <div class="alert alert-warning" role="alert">
        {PHP.L.device_gdtt_demo_active_note}
        {PHP.L.device_gdtt_real_type}: <strong>{DEVICE_GDTT_REAL_TYPE}</strong>
    </div>
    <!-- ENDIF -->
    <!-- ====================================================================
         ДЕМО: примеры использования флагов {PHP.out.divice_display_*} в шаблонах
         --------------------------------------------------------------------
         Флаги публикуются в Cot::$out:
           - в device_gdtt.rc.php   — на каждом фронт-запросе (хук rc)
           - в device_gdtt.php      — на этой демо-странице (хук standalone),
                                      включая ручной выбор через селектор demo.
         XTemplate полностью удаляет блок из HTML, если условие ложно —
         в исходнике страницы не остаётся следов невыбранных веток.
         ==================================================================== -->

    <h3 class="mb-3 mt-4">{PHP.L.device_gdtt_section_examples}</h3>

    <!-- MOBILE: alert-primary -->
    <!-- IF {PHP.out.divice_display_is_mobile} -->
    <div class="alert alert-primary" role="alert">
        <h5 class="alert-heading">
            <i class="fa-solid fa-mobile-screen-button me-2"></i>{PHP.L.device_gdtt_opt_mobile}
        </h5>
        <p class="mb-2">
            <strong>{PHP.L.device_gdtt_example_demo_you_selected}:</strong>
            <code>{PHP.L.device_gdtt_opt_mobile}</code>
        </p>
        <p class="mb-2">{PHP.L.device_gdtt_example_mobile_text}</p>
        <p class="mb-2"><em>{PHP.L.device_gdtt_example_switch_note}</em></p>
        <p class="mb-2">
            <strong>{PHP.L.device_gdtt_example_real_note}</strong>
            {PHP.L.device_gdtt_example_mobile_real}
        </p>
        <hr>
        <p class="mb-1 small">
            {PHP.L.device_gdtt_field_type}: <strong>{PHP.out.device_type}</strong><br>
            {PHP.L.device_gdtt_example_threshold_mobile}:
            <strong>{PHP.cfg.plugin.device_gdtt.mobile_max_width}</strong> px
        </p>
        <p class="mb-1 text-danger">
            {PHP.L.device_gdtt_example_field_current_width}: <strong>{PHP.out.device_width}</strong> px
        </p>
    </div>
    <!-- ENDIF -->

    <!-- TABLET: alert-success -->
    <!-- IF {PHP.out.divice_display_is_tablet} -->
    <div class="alert alert-success" role="alert">
        <h5 class="alert-heading">
            <i class="fa-solid fa-tablet-screen-button me-2"></i>{PHP.L.device_gdtt_opt_tablet}
        </h5>
        <p class="mb-2">
            <strong>{PHP.L.device_gdtt_example_demo_you_selected}:</strong>
            <code>{PHP.L.device_gdtt_opt_tablet}</code>
        </p>
        <p class="mb-2">{PHP.L.device_gdtt_example_tablet_text}</p>
        <p class="mb-2"><em>{PHP.L.device_gdtt_example_switch_note}</em></p>
        <p class="mb-2">
            <strong>{PHP.L.device_gdtt_example_real_note}</strong>
            {PHP.L.device_gdtt_example_tablet_real}
        </p>
        <hr>
        <p class="mb-1 small">
            {PHP.L.device_gdtt_field_type}: <strong>{PHP.out.device_type}</strong><br>
            {PHP.L.device_gdtt_example_threshold_tablet}:
            <strong>{PHP.cfg.plugin.device_gdtt.tablet_max_width}</strong> px
        </p>
        <p class="mb-1 text-danger">
            {PHP.L.device_gdtt_example_field_current_width}: <strong>{PHP.out.device_width}</strong> px
        </p>
    </div>
    <!-- ENDIF -->

    <!-- DESKTOP SMALL: alert-info -->
    <!-- IF {PHP.out.divice_display_is_desktop_small} -->
    <div class="alert alert-info" role="alert">
        <h5 class="alert-heading">
            <i class="fa-solid fa-laptop me-2"></i>{PHP.L.device_gdtt_opt_desktop_small}
        </h5>
        <p class="mb-2">
            <strong>{PHP.L.device_gdtt_example_demo_you_selected}:</strong>
            <code>{PHP.L.device_gdtt_opt_desktop_small}</code>
        </p>
        <p class="mb-2">{PHP.L.device_gdtt_example_desktop_small_text}</p>
        <p class="mb-2"><em>{PHP.L.device_gdtt_example_switch_note}</em></p>
        <p class="mb-2">
            <strong>{PHP.L.device_gdtt_example_real_note}</strong>
            {PHP.L.device_gdtt_example_desktop_small_real}
        </p>
        <hr>
        <p class="mb-1 small">
            {PHP.L.device_gdtt_field_type}: <strong>{PHP.out.device_type}</strong><br>
            {PHP.L.device_gdtt_example_threshold_desktop_small}:
            <strong>{PHP.cfg.plugin.device_gdtt.desktop_small_max_width}</strong> px
        </p>
        <p class="mb-1 text-danger">
            {PHP.L.device_gdtt_example_field_current_width}: <strong>{PHP.out.device_width}</strong> px
        </p>
    </div>
    <!-- ENDIF -->

    <!-- DESKTOP MEDIUM: alert-secondary -->
    <!-- IF {PHP.out.divice_display_is_desktop_medium} -->
    <div class="alert alert-secondary" role="alert">
        <h5 class="alert-heading">
            <i class="fa-solid fa-desktop me-2"></i>{PHP.L.device_gdtt_opt_desktop_medium}
        </h5>
        <p class="mb-2">
            <strong>{PHP.L.device_gdtt_example_demo_you_selected}:</strong>
            <code>{PHP.L.device_gdtt_opt_desktop_medium}</code>
        </p>
        <p class="mb-2">{PHP.L.device_gdtt_example_desktop_medium_text}</p>
        <p class="mb-2"><em>{PHP.L.device_gdtt_example_switch_note}</em></p>
        <p class="mb-2">
            <strong>{PHP.L.device_gdtt_example_real_note}</strong>
            {PHP.L.device_gdtt_example_desktop_medium_real}
        </p>
        <hr>
        <p class="mb-1 small">
            {PHP.L.device_gdtt_field_type}: <strong>{PHP.out.device_type}</strong><br>
            {PHP.L.device_gdtt_example_threshold_desktop_medium}:
            <strong>{PHP.cfg.plugin.device_gdtt.desktop_medium_max_width}</strong> px
        </p>
        <p class="mb-1 text-danger">
            {PHP.L.device_gdtt_example_field_current_width}: <strong>{PHP.out.device_width}</strong> px
        </p>
    </div>
    <!-- ENDIF -->

    <!-- DESKTOP LARGE: alert-warning -->
    <!-- IF {PHP.out.divice_display_is_desktop_large} -->
    <div class="alert alert-warning" role="alert">
        <h5 class="alert-heading">
            <i class="fa-solid fa-tv me-2"></i>{PHP.L.device_gdtt_opt_desktop_large}
        </h5>
        <p class="mb-2">
            <strong>{PHP.L.device_gdtt_example_demo_you_selected}:</strong>
            <code>{PHP.L.device_gdtt_opt_desktop_large}</code>
        </p>
        <p class="mb-2">{PHP.L.device_gdtt_example_desktop_large_text}</p>
        <p class="mb-2"><em>{PHP.L.device_gdtt_example_switch_note}</em></p>
        <p class="mb-2">
            <strong>{PHP.L.device_gdtt_example_real_note}</strong>
            {PHP.L.device_gdtt_example_desktop_large_real}
        </p>
        <hr>
        <p class="mb-1 small">
            {PHP.L.device_gdtt_field_type}: <strong>{PHP.out.device_type}</strong><br>
            {PHP.L.device_gdtt_example_threshold_desktop_large}:
            <strong>{PHP.cfg.plugin.device_gdtt.desktop_large_max_width}</strong> px
        </p>
        <p class="mb-1 text-danger">
            {PHP.L.device_gdtt_example_field_current_width}: <strong>{PHP.out.device_width}</strong> px
        </p>
    </div>
    <!-- ENDIF -->

    <!-- DESKTOP XLARGE: alert-dark -->
    <!-- IF {PHP.out.divice_display_is_desktop_xlarge} -->
    <div class="alert alert-dark" role="alert">
        <h5 class="alert-heading">
            <i class="fa-solid fa-tv me-2"></i>{PHP.L.device_gdtt_opt_desktop_xlarge}
        </h5>
        <p class="mb-2">
            <strong>{PHP.L.device_gdtt_example_demo_you_selected}:</strong>
            <code>{PHP.L.device_gdtt_opt_desktop_xlarge}</code>
        </p>
        <p class="mb-2">{PHP.L.device_gdtt_example_desktop_xlarge_text}</p>
        <p class="mb-2"><em>{PHP.L.device_gdtt_example_switch_note}</em></p>
        <p class="mb-2">
            <strong>{PHP.L.device_gdtt_example_real_note}</strong>
            {PHP.L.device_gdtt_example_desktop_xlarge_real}
        </p>
        <hr>
        <p class="mb-1 small">
            {PHP.L.device_gdtt_field_type}: <strong>{PHP.out.device_type}</strong><br>
            {PHP.L.device_gdtt_example_threshold_desktop_xlarge}:
            <strong>{PHP.cfg.plugin.device_gdtt.desktop_xlarge_max_width}</strong> px
        </p>
        <p class="mb-1 text-danger">
            {PHP.L.device_gdtt_example_field_current_width}: <strong>{PHP.out.device_width}</strong> px
        </p>
    </div>
    <!-- ENDIF -->


    <div class="row g-4">

        <div class="col-12 col-lg-6">
            <div class="card h-100">
                <div class="card-header">{PHP.L.device_gdtt_section_result}</div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>{PHP.L.device_gdtt_field_type}</span>
                        <strong>{DEVICE_GDTT_TYPE}</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>{PHP.L.device_gdtt_field_real_width}</span>
                        <strong><span id="gdtt-realW">—</span> px</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>{PHP.L.device_gdtt_field_plugin_width}</span>
                        <strong>{DEVICE_GDTT_WIDTH} px</strong>
                    </li>
                    <li class="list-group-item">
                        <div class="small text-muted mb-1">{PHP.L.device_gdtt_field_reason}</div>
                        <div>{DEVICE_GDTT_REASON}</div>
                    </li>
                </ul>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card h-100">
                <div class="card-header">{PHP.L.device_gdtt_section_flags}</div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <code>divice_display_is_mobile</code>
                        <!-- IF {DEVICE_GDTT_IS_MOBILE} --><span class="badge text-bg-success">ON</span><!-- ELSE --><span class="badge text-bg-secondary">OFF</span><!-- ENDIF -->
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <code>divice_display_is_tablet</code>
                        <!-- IF {DEVICE_GDTT_IS_TABLET} --><span class="badge text-bg-success">ON</span><!-- ELSE --><span class="badge text-bg-secondary">OFF</span><!-- ENDIF -->
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <code>divice_display_is_desktop_small</code>
                        <!-- IF {DEVICE_GDTT_IS_DESKTOP_SMALL} --><span class="badge text-bg-success">ON</span><!-- ELSE --><span class="badge text-bg-secondary">OFF</span><!-- ENDIF -->
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <code>divice_display_is_desktop_medium</code>
                        <!-- IF {DEVICE_GDTT_IS_DESKTOP_MEDIUM} --><span class="badge text-bg-success">ON</span><!-- ELSE --><span class="badge text-bg-secondary">OFF</span><!-- ENDIF -->
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <code>divice_display_is_desktop_large</code>
                        <!-- IF {DEVICE_GDTT_IS_DESKTOP_LARGE} --><span class="badge text-bg-success">ON</span><!-- ELSE --><span class="badge text-bg-secondary">OFF</span><!-- ENDIF -->
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <code>divice_display_is_desktop_xlarge</code>
                        <!-- IF {DEVICE_GDTT_IS_DESKTOP_XLARGE} --><span class="badge text-bg-success">ON</span><!-- ELSE --><span class="badge text-bg-secondary">OFF</span><!-- ENDIF -->
                    </li>
                </ul>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card h-100">
                <div class="card-header">{PHP.L.device_gdtt_section_ua}</div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        <div class="small text-muted mb-1">{PHP.L.device_gdtt_field_ua}</div>
                        <code class="small d-block text-break">{DEVICE_GDTT_UA}</code>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>{PHP.L.device_gdtt_field_browser}</span>
                        <strong>{DEVICE_GDTT_BROWSER} {DEVICE_GDTT_BROWSER_VER}</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>{PHP.L.device_gdtt_field_os}</span>
                        <strong>{DEVICE_GDTT_OS}</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>{PHP.L.device_gdtt_field_model}</span>
                        <strong>{DEVICE_GDTT_MODEL}</strong>
                    </li>
                </ul>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card h-100">
                <div class="card-header">{PHP.L.device_gdtt_section_server}</div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <code>Sec-CH-Viewport-Width</code><span>{DEVICE_GDTT_CH_WIDTH}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <code>Sec-CH-Viewport-Height</code><span>{DEVICE_GDTT_CH_HEIGHT}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <code>Sec-CH-UA-Mobile</code><span>{DEVICE_GDTT_CH_UA_MOBILE}</span>
                    </li>
                    <li class="list-group-item">
                        <div class="small text-muted mb-1"><code>Sec-CH-UA</code></div>
                        <code class="small d-block text-break">{DEVICE_GDTT_CH_UA}</code>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <code>Cookie device_gdtt_w</code><span>{DEVICE_GDTT_COOKIE_WIDTH}</span>
                    </li>
                    <li class="list-group-item">
                        <div class="small text-muted mb-1">Accept-Language</div>
                        <code class="small d-block text-break">{DEVICE_GDTT_ACCEPT_LANG}</code>
                    </li>
                    <li class="list-group-item">
                        <div class="small text-muted mb-1">Referer</div>
                        <code class="small d-block text-break">{DEVICE_GDTT_REFERER}</code>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>IP</span><code>{DEVICE_GDTT_IP}</code>
                    </li>
                </ul>
            </div>
        </div>

        <div class="col-12">
            <div class="card">
                <div class="card-header">{PHP.L.device_gdtt_section_js}</div>
                <div class="row g-0">
                    <div class="col-12 col-md-6">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between"><span>screen.width</span><span id="gdtt-screenW">—</span></li>
                            <li class="list-group-item d-flex justify-content-between"><span>screen.height</span><span id="gdtt-screenH">—</span></li>
                            <li class="list-group-item d-flex justify-content-between"><span>screen.availWidth</span><span id="gdtt-availW">—</span></li>
                            <li class="list-group-item d-flex justify-content-between"><span>screen.availHeight</span><span id="gdtt-availH">—</span></li>
                            <li class="list-group-item d-flex justify-content-between"><span>window.innerWidth</span><span id="gdtt-innerW">—</span></li>
                            <li class="list-group-item d-flex justify-content-between"><span>window.innerHeight</span><span id="gdtt-innerH">—</span></li>
                            <li class="list-group-item d-flex justify-content-between"><span>documentElement.clientWidth</span><span id="gdtt-docW">—</span></li>
                            <li class="list-group-item d-flex justify-content-between"><span>documentElement.clientHeight</span><span id="gdtt-docH">—</span></li>
                            <li class="list-group-item d-flex justify-content-between"><span>devicePixelRatio</span><span id="gdtt-dpr">—</span></li>
                        </ul>
                    </div>
                    <div class="col-12 col-md-6">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between"><span>Cookie (JS)</span><span id="gdtt-cookieW">—</span></li>
                            <li class="list-group-item d-flex justify-content-between"><span>navigator.language</span><span id="gdtt-lang">—</span></li>
                            <li class="list-group-item d-flex justify-content-between"><span>navigator.platform</span><span id="gdtt-platform">—</span></li>
                            <li class="list-group-item d-flex justify-content-between"><span>userAgentData.platform</span><span id="gdtt-uaPlatform">—</span></li>
                            <li class="list-group-item d-flex justify-content-between"><span>TimeZone</span><span id="gdtt-tz">—</span></li>
                            <li class="list-group-item d-flex justify-content-between"><span>maxTouchPoints</span><span id="gdtt-touchPoints">—</span></li>
                            <li class="list-group-item d-flex justify-content-between"><span>pointer: coarse</span><span id="gdtt-pointerCoarse">—</span></li>
                            <li class="list-group-item d-flex justify-content-between"><span>prefers-color-scheme: dark</span><span id="gdtt-prefersDark">—</span></li>
                            <li class="list-group-item d-flex justify-content-between"><span>hardwareConcurrency</span><span id="gdtt-cores">—</span></li>
                            <li class="list-group-item d-flex justify-content-between"><span>deviceMemory (GB)</span><span id="gdtt-memGB">—</span></li>
                            <li class="list-group-item d-flex justify-content-between"><span>navigator.onLine</span><span id="gdtt-online">—</span></li>
                            <li class="list-group-item d-flex justify-content-between"><span>connection.effectiveType</span><span id="gdtt-connType">—</span></li>
                            <li class="list-group-item d-flex justify-content-between"><span>cookieEnabled</span><span id="gdtt-cookiesEnabled">—</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card h-100">
                <div class="card-header">{PHP.L.device_gdtt_section_thresholds}</div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between"><code>mobile_max_width</code><span>{DEVICE_GDTT_TH_MOBILE}</span></li>
                    <li class="list-group-item d-flex justify-content-between"><code>tablet_max_width</code><span>{DEVICE_GDTT_TH_TABLET}</span></li>
                    <li class="list-group-item d-flex justify-content-between"><code>desktop_small_max_width</code><span>{DEVICE_GDTT_TH_DESKTOP_SMALL}</span></li>
                    <li class="list-group-item d-flex justify-content-between"><code>desktop_medium_max_width</code><span>{DEVICE_GDTT_TH_DESKTOP_MEDIUM}</span></li>
                    <li class="list-group-item d-flex justify-content-between"><code>desktop_large_max_width</code><span>{DEVICE_GDTT_TH_DESKTOP_LARGE}</span></li>
                    <li class="list-group-item d-flex justify-content-between"><code>desktop_xlarge_max_width</code><span>{DEVICE_GDTT_TH_DESKTOP_XLARGE}</span></li>
                </ul>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card h-100">
                <div class="card-header">{PHP.L.device_gdtt_section_reclass}</div>
                <div class="card-body">
                    <p class="mb-0">{PHP.L.device_gdtt_reclass_note} <strong>{DEVICE_GDTT_RECLASS_RESULT}</strong></p>
                </div>
            </div>
        </div>

    </div>

<script>
(function(){
    try {
        var d = document, w = d.documentElement;
        var cookieW = parseInt('{DEVICE_GDTT_COOKIE_WIDTH}' || '0', 10) || 0;
        var realW   = window.innerWidth || w.clientWidth || 0;

        /* Первый заход (cookie=0) или протухшая cookie → один reload */
        if (realW > 0 && cookieW !== realW) {
            d.cookie = "device_gdtt_w=" + realW + ";path=/;max-age=31536000;SameSite=Lax";
            if (sessionStorage.getItem('gdtt_fix') !== String(realW)) {
                sessionStorage.setItem('gdtt_fix', String(realW));
                location.reload();
                return;
            }
        } else {
            sessionStorage.removeItem('gdtt_fix');
        }

        /* Клиентские метрики */
        var data = {
            screenW: screen.width||0,
            screenH: screen.height||0,
            availW: screen.availWidth||0,
            availH: screen.availHeight||0,
            innerW: window.innerWidth||0,
            innerH: window.innerHeight||0,
            docW: w.clientWidth||0,
            docH: w.clientHeight||0,
            dpr: window.devicePixelRatio||1,
            cookieW: cookieW,
            lang: navigator.language || navigator.userLanguage || '—',
            platform: navigator.platform || '—',
            uaPlatform: (navigator.userAgentData && navigator.userAgentData.platform) || '—',
            tz: (function(){ try { return Intl.DateTimeFormat().resolvedOptions().timeZone || '—'; } catch(e){ return '—'; } })(),
            touchPoints: navigator.maxTouchPoints||0,
            pointerCoarse: (window.matchMedia && window.matchMedia('(pointer: coarse)').matches) ? 1 : 0,
            prefersDark: (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) ? 1 : 0,
            cores: navigator.hardwareConcurrency||0,
            memGB: navigator.deviceMemory||0,
            online: navigator.onLine ? 1 : 0,
            connType: (navigator.connection && navigator.connection.effectiveType) || '—',
            cookiesEnabled: navigator.cookieEnabled ? 1 : 0
        };
        for (var k in data) {
            var el = d.getElementById('gdtt-'+k);
            if (el) { el.textContent = data[k]; }
        }
        var rw = d.getElementById('gdtt-realW');
        if (rw) { rw.textContent = realW; }
    } catch (e) {}
})();
</script>

</div>
<!-- END: MAIN -->