<!-- BEGIN: MAIN -->
<div class="uk-section uk-background-muted uk-padding-xs uk-border-btm-muted">
  <nav class="uk-navbar-container uk-navbar-transparent">
    <div class="uk-container uk-container-large uk-padding-xs">
      <div class="uk-margin-small-left" uk-navbar>
        <div class="uk-grid-small" uk-grid>
          <div class="uk-width-auto@s uk-width-1-1">
            <ul class="uk-iconnav">
              <!-- IF {PHP|cot_plugin_active('support')} AND {PHP.usr.id} > 0 -->
              <li>
                <a href="{PHP|cot_url('support')}" uk-tooltip="{PHP.L.support_navlink_title} - {PHP.L.support_nav_Descr} " class="uk-btn-icon-fa uk-btn-scmtdlight shadow-scmtdlight">
                  <i class="fa-solid fa-hands-holding-child fa-2xl"></i>
                </a>
              </li>
              <!-- ENDIF -->
              <!-- IF {PHP|cot_plugin_active('search')} -->
              <li>
                <a href="{PHP.cfg.mainurl}/search?tab=pag" uk-tooltip="{PHP.L.Search}" title="{PHP.L.Search}" class="uk-btn-icon-fa uk-btn-sldlight shadow-sldlight">
                  <i class="fa-solid fa-magnifying-glass-arrow-right fa-2xl"></i>
                </a>
              </li>
              <!-- ENDIF -->
              <li>
                <a href="{PHP.cfg.mainurl}/index.php?e=page&c=user-guide" uk-tooltip="{PHP.L.User_Manual}" title="{PHP.L.User_Manual}" class="uk-btn-icon-fa uk-btn-sldlight shadow-sldlight">
                  <i class="fa-regular fa-circle-question fa-2xl"></i>
                </a>
              </li>
            </ul>
          </div>
          <div class="uk-width-expand@s uk-width-1-1 uk-flex uk-flex-middle">
			<h1 class="uk-text-bold uk-link-text uk-h3">{PHP.L.feedback_form}</h1>
		  </div>
        </div>
      </div>
    </div>
  </nav>
</div>
<div class="uk-section uk-background-muted uk-padding-y-10" uk-height-viewport="expand: true">
    <div class="uk-container uk-container-large uk-padding-large-bottom">
		  <div class="uk-flex uk-flex-middle" uk-grid>
			  <div class="uk-width-auto@m uk-width-1-4">
			  <img src="{PHP.cfg.mainurl}/apple-icon.png" width="72" height="72">
			</div>
			<div class="uk-width-expand@m uk-width-3-4">
			  <h1 class="uk-text-uppercase uk-text-bold uk-link-text uk-h4">
				{PHP.cfg.maintitle}
			  </h1>
			  <div class="uk-nav-subtitle">{PHP.cfg.subtitle}</div>
			</div>
		  </div>
        <div class="uk-grid-medium uk-grid-match uk-margin-top" uk-grid>
            <div class="uk-width-1-2@m">
              <div class="uk-border-rounded shadow-sldlight uk-cover-container uk-flex uk-flex-center uk-flex-middle" uk-height-match=".uk-card">
                <img src="{PHP.cfg.themes_dir}/{PHP.cfg.defaulttheme}/img/contact/uslugi-experta.ru.webp" alt="" uk-cover>
              </div>
              <!-- IF {PHP.cfg.plugin.contact.about} -->
              <div class="uk-card uk-card-default uk-card-body">
                <div class="uk-margin"> {PHP.cfg.plugin.contact.about} </div>
              </div>
              <!-- ENDIF -->
            </div>
            <div class="uk-width-1-2@m">
				{FILE "{PHP.cfg.themes_dir}/{PHP.usr.theme}/warnings.tpl"}
				<!-- BEGIN: FORM -->
				<div class="uk-card uk-card-small uk-card-body uk-bg-sldlight shadow-sldlight uk-border-rounded">
				<form action="{CONTACT_FORM_SEND}" method="post" name="contact_form" enctype="multipart/form-data" class="uk-form-stacked">
                    
                    <div class="uk-margin"> 
					<label class="uk-form-label"><span class="uk-text-middle uk-txt-warnlight uk-margin-small-right"><i class="fa-solid fa-face-smile fa-2xl"></i></span><span class="uk-text-uppercase uk-text-bold uk-link-text uk-h5">{PHP.L.Name}</span> {PHP.L.Or} <span class="uk-text-uppercase uk-text-bold uk-link-text uk-h5">{PHP.L.Usernkickname}</span></label>
                        <div class="uk-form-controls"> 
						{CONTACT_FORM_AUTHOR}
						</div>
                    </div>
                    <div class="uk-margin"> 
					<label class="uk-form-label"><span class="uk-text-middle uk-txt-warnlight uk-margin-small-right"><i class="fa-solid fa-envelope fa-2xl"></i></span><span class="uk-text-uppercase uk-text-bold uk-link-text uk-h5">{PHP.L.Email}</span></label>
                        <div class="uk-form-controls"> 
						{CONTACT_FORM_EMAIL}
						</div>
                    </div>
                    <div class="uk-margin"> 
					<label class="uk-form-label"><span class="uk-text-middle uk-txt-warnlight uk-margin-small-right"><i class="fa-solid fa-tag fa-2xl"></i></span><span class="uk-text-uppercase uk-text-bold uk-link-text uk-h5">{PHP.L.Subject}</span></label>
                        <div class="uk-form-controls"> 
						{CONTACT_FORM_SUBJECT}
						</div>
                    </div>
                    <div class="uk-margin"> 
					<label class="uk-form-label"><span class="uk-text-middle uk-txt-warnlight uk-margin-small-right"><i class="fa-solid fa-pen-fancy fa-2xl"></i></span><span class="uk-text-uppercase uk-text-bold uk-link-text uk-h5">{PHP.L.Message}</span></label>
                        <div class="uk-form-controls"> 
						{CONTACT_FORM_TEXT|cot_rc_modify($this, 'style="width:100%;"')}
						</div>
                    </div> 
					<!-- BEGIN: EXTRAFLD -->
                    <div class="uk-margin"> 
					<label class="uk-form-label">{CONTACT_FORM_EXTRAFLD_TITLE}:</label>
						<div class="uk-form-controls"> {CONTACT_FORM_EXTRAFLD}</div>
					</div>
					<!-- END: EXTRAFLD -->
					<!-- BEGIN: CAPTCHA -->
                    <div class="uk-margin"> 
					<label class="uk-form-label"><span class="uk-text-uppercase uk-text-bold uk-text-danger uk-h5">{CONTACT_FORM_VERIFY_IMG}</span></label>
						<div class="uk-form-controls"> {CONTACT_FORM_VERIFY_INPUT}</div>
					</div>
					<!-- END: CAPTCHA -->
					<div class="uk-margin uk-text-center"> 
						<button class="uk-button uk-button-gry-invert" type="submit">Отправить</button>
					</div>
                </form>
				<!-- END: FORM -->
            </div>
			</div>
        </div>
    </div>
</div>
<!-- END: MAIN -->
  <div class="uk-grid-match uk-flex uk-flex-middle" uk-grid>
      <div class="uk-width-1-4@m">
      <img src="{PHP.cfg.mainurl}/apple-icon.png" width="72" height="72">
    </div>
    <div class="uk-width-3-4@m">
      <h1 class="uk-text-uppercase uk-text-bold uk-link-text uk-h4 uk-margin-top">
        {PHP.cfg.maintitle}
      </h1>
      <div class="uk-nav-subtitle">{PHP.cfg.subtitle}</div>
    </div>

  </div>
				<!-- IF {PHP.cfg.plugin.contact.map} -->
				<div class="uk-margin uk-text-center">
					<div uk-lightbox>
						<a class="uk-button uk-button-large uk-button-success uk-animation-shake uk-animation-reverse" href="{PHP.cfg.plugin.contact.map}" data-caption="Google Maps" data-type="iframe">Google Maps</a>
					</div>
				</div>
				<!-- ENDIF -->
<!-- для того чтобы карта работала, в админке в поле, вставляем просто ссылку типа
https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d152201.77188370386!2d-3.0561416146648845!3d53.412095442415314!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x487adf8a647060b7%3A0x42dc046f3f176e01!2z0JvQuNCy0LXRgNC_0YPQu9GMLCDQktC10LvQuNC60L7QsdGA0LjRgtCw0L3QuNGP!5e0!3m2!1sru!2sua!4v1606260066801!5m2!1sru!2sua -->