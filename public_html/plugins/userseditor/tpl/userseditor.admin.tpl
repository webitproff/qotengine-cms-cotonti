<!-- BEGIN: MAIN -->

<div class="uk-card uk-margin-top uk-margin-bottom">

         
            <div class="uk-grid-small" uk-grid>
				<div>
				      <a href="{PHP.link_tpl_userseditor}" title="{PHP.L.userseditor_home}" uk-tooltip="{PHP.L.userseditor_home}">
						<span class="uk-icon-button uk-button-default">
						<i class="fa-solid fa-house-user fa-xl"></i>
						</span>
					  </a>
				</div>
				<!-- {PHP.env.ext} == 'userseditor' AND {PHP.f} == '' -->
				<div>
				      <a href="#create-user" title="" uk-tooltip="{PHP.L.create_user}" uk-toggle>
						<span class="uk-icon-button uk-button-primary">
						<i class="fa-solid fa-user-plus fa-xl"></i>
						</span>
					  </a>
				</div>
				<!-- ENDIF -->
				<div>
				      <a href="{PHP.link_tpl_users_config}" title="{PHP.L.user_config}" uk-tooltip="{PHP.L.user_config}">
						<span class="uk-icon-button uk-button-default">
						<i class="fa-solid fa-users-gear fa-xl"></i>
						</span>
					  </a>
				</div>
              <div><a href="{PHP.link_tpl_users_rights}" title="{PHP.L.user_rights}" uk-tooltip="{PHP.L.user_rights}">
						<span class="uk-icon-button uk-button-default">
						<i class="fa-solid fa-user-lock fa-xl"></i>
						</span>			  
			  </a></div>
              <div><a href="{PHP.link_tpl_users_extrafields}" title="{PHP.L.extra_fields}" uk-tooltip="{PHP.L.extra_fields}">
						<span class="uk-icon-button uk-button-default">
						<i class="fa-solid fa-people-arrows fa-xl"></i>
						</span>
			  </a></div>
            </div>
</div>
{FILE "{PHP.cfg.themes_dir}/{PHP.cfg.defaulttheme}/warnings.tpl"}
    <!-- BEGIN: CREATE -->
    
      
        <div class="block">
          <h5>
             {UM_TITLE}
          </h5>
         



<!-- This is the modal -->
<div id="create-user" uk-modal>
    <div class="uk-modal-dialog uk-modal-body">
        <h2 class="uk-modal-title">Headline</h2>
            <form action="{UM_CREATE_USER_CREATE}" method="post" name="um_user_create" enctype="multipart/form-data">
              <input type="hidden" name="id" value="{UM_CREATE_USER_ID}" />
              <table class="table table-bordered">
                <tr>
                  <td class="width20">{PHP.L.Username}</td>
                  <td class="width80">{UM_CREATE_USER_NAME}</td>
                </tr>
                <tr>
                  <td class="">{PHP.L.Email}:</td>
                  <td class="">{UM_CREATE_USER_EMAIL}</td>
                </tr>
                <tr>
                  <td class="">{PHP.L.Email}:</td>
                  <td class="">{UM_CREATE_USER_LOGCOUNT}</td>
                </tr>
                <tr>
                  <td class="usergrouplist">{PHP.L.Maingroup}:</td>
                  <td class="usergrouplist">{UM_CREATE_USER_GROUPS}</td>
                </tr>
                <!-- IF {UM_USERS_CREATE_SIGNATURE} -->
                <tr>
                  <td>{PHP.L.Signature}:</td>
                  <td>{UM_CREATE_USER_SIGNATURE}</td>
                </tr>
                <!-- ENDIF -->
                <!-- IF {UM_CREATE_USER_TEXT} -->
                <tr>
                  <td>{PHP.L.Signature}:</td>
                  <td>{UM_CREATE_USER_TEXT}</td>
                </tr>
                <!-- ENDIF -->
                <tr>
                  <td>{PHP.L.users_newpass}:</td>
                  <td> {UM_CREATE_USER_DEFAULT_PASS} <p class="small">{UM_CREATE_USER_HELPPASS}</p>
                  </td>
                </tr>
                <tr>
                  <td>{PHP.L.users_confirmpass}:</td>
                  <td>{UM_CREATE_USER_PASSWORDREPEAT}</td>
                </tr>
                <!-- BEGIN:	EXTRAFLD -->
                <tr>
                  <td colspan="2">
                    <div class="block" style="margin: 0">
                      <h5>{PHP.L.um_req_extra}</h5>
                    </div>
                  </td>
                </tr>
                <tr>
                  <td>{UM_USERS_EDIT_EXTRAFLD_TITLE}:</td>
                  <td>{UM_USERS_EDIT_EXTRAFLD}</td>
                </tr>
                <!-- END: EXTRAFLD -->
                <tr>
                  <td colspan="2">
                    <button type="submit" class="uk-button uk-button-primary">{UM_CREATE_USER}</button>
                  </td>
                </tr>
              </table>
            </form>
    </div>
</div>
</div>

        <div class="uk-card uk-card-small uk-card-body uk-background-default shadow-scmtdlight uk-border-rounded uk-margin-medium-bottom uk-margin-top">
          <h5>{PHP.L.Filters}</h5>
          <div class="wrapper">
            <form action="{UM_TOP_FILTER_ACTION}" method="post">
              <p>{UM_TOP_FILTERS_COUNTRY}</p>
              <p>{UM_TOP_FILTERS_MAINGROUP}</p>
              <p>{UM_TOP_FILTERS_GROUP}</p>
              <p>{UM_TOP_FILTERS_SEARCH}</p>
              <p>
                <button type="submit" class="uk-button uk-button-success">{PHP.L.Submit}</button>
              </p>
            </form>
          </div>
        </div>
    <div id="MyajaxBlock">
      <form action="{UM_CREATE_USER_DELETE_SEL}" method="post" name="um_user_update" enctype="multipart/form-data">
        <div class="uk-card uk-card-small uk-card-body uk-background-default shadow-scmtdlight uk-border-rounded uk-margin-medium-bottom">
          <h5>{UM_LIST_TITLE}</h5>
          <div class="wrapper">
            <table class="uk-table uk-table-striped uk-table-hover uk-table-middle uk-table-divider">
              <thead>
                <tr>
                  <th class="uk-table-shrink uk-text-lowercase uk-link-text uk-h4">
                    <!-- IF {PHP.cfg.jquery} -->
                    <input name="allchek" class="uk-checkbox" type="checkbox" value="" onclick="$('form[name=um_user_update] .uk-checkbox').attr('checked', this.checked);" />
                    <!-- ENDIF -->
                  </th>
                  <!-- IF {UM_TOP_PM} -->
                  <th class="uk-table-shrink uk-text-lowercase uk-link-text uk-h4">{UM_TOP_PM} </th>
                  <!-- ENDIF -->
                  <th class="uk-table-shrink uk-text-lowercase uk-link-text uk-h4">{UM_TOP_ACCESS} </th>
                  <th class="uk-table-shrink uk-text-lowercase uk-link-text uk-h4">{UM_TOP_ID} </th>
                  <th class="uk-table-expand uk-text-lowercase uk-link-text uk-h4">{UM_TOP_NAME} </th>
				  <th class="uk-table-shrink uk-text-lowercase uk-link-text uk-h4">{PHP.cfg.payments.valuta}</th>
                  <th class="uk-table-shrink uk-text-lowercase uk-link-text uk-h4">{PHP.L.Email} </th>
                  <th class="uk-table-shrink uk-text-lowercase uk-link-text uk-h4">{UM_TOP_GRPTITLE} </th>
                  <th class="uk-table-shrink uk-text-lowercase uk-link-text uk-h4">{UM_TOP_GRPLEVEL} </th>
                  <th class="uk-table-shrink uk-text-lowercase uk-link-text uk-h4">{UM_TOP_COUNTRY}</th>
                  <th class="uk-text-lowercase uk-link-text uk-h4">{UM_TOP_REGDATE} </th>
                  <th class="uk-table-shrink uk-text-lowercase uk-link-text uk-h4">{UM_TOP_DELETE} </th>
                  <th class="uk-table-shrink uk-text-lowercase uk-link-text uk-h4"></th>
                </tr>
              </thead>
              <!-- BEGIN: UM_ROW -->
              <tr>
                <td>
                  <input name="s[{UM_USER_ID}]" type="checkbox" class="uk-checkbox" />
                </td>
                <!-- IF {UM_ROW_PM} -->
                <td>{UM_ROW_PM}</td>
                <!-- ENDIF -->
                <td>{UM_ROW_ACCESS}</td>
                <td>{UM_ROW_ID}</td>
                <td>
                  <div class="uk-grid-small uk-flex-middle" uk-grid>
                    <div class="">
                      <a href="{UM_ROW_DETAILSLINK}" target="_blank" uk-tooltip="открыть профиль «{PHP.urr.user_name}» на сайте">
                        <!-- IF {UM_ROW_AVATAR_SRC} -->
                        <img class="uk-preserve-width uk-border-circle" width="50" height="50" alt="{UM_ROW_NICKNAME}" src="{UM_ROW_AVATAR_SRC}">
                        <!-- ELSE -->
                        <img class="uk-preserve-width uk-border-circle" width="50" height="50" alt="{UM_ROW_NICKNAME}" src="{PHP.cfg.themes_dir}/admin/controlcot/img/avatar.png">
                        <!-- ENDIF -->
                      </a>
                    </div>
                    <div class="uk-width-expand">
                      <a class="uk-link-heading" href="{UM_URL_FOR_EDIT}">{UM_ROW_NICKNAME} <br>
                        <span class="uk-text-bold uk-text-primary">{UM_ROW_FIRST_SECOND_NAME}</span>
                        <br>
                        <span class="uk-text-bold uk-text-warning">{UM_ROW_NAME_COMPANY}</span>
                      </a>
                    </div>
                  </div>
                </td>

				<td>
				<!-- IF {PHP|cot_module_active('payments')} -->
				<span class="uk-text-bold uk-text-primary">{UM_ROW_ID|cot_payments_getuserbalance($this)} </span>
				<!-- ENDIF -->
                <!-- IF {PHP|cot_plugin_active('paypro')} -->
                <!-- IF {UM_ROW_ISPRO} -->
                </br><span class="uk-text-bold uk-text-warning">Premium до: {UM_ROW_ISPRO|cot_date('d.m.Y', $this)}</span>
                <!-- ENDIF -->
                <!-- ENDIF -->
				</td>
                <td> {UM_ROW_UEMAIL}</td>
                <td>{UM_ROW_MAINGRP}</td>
                <td>{UM_ROW_MAINGRPSTARS}</td>
                <td><!-- IF {PHP.urr.user_country} == '' OR {PHP.urr.user_country} == '0' OR {PHP.urr.user_country} == '00' -->The Earth<!-- ELSE -->{UM_ROW_COUNTRYFLAG} {UM_ROW_COUNTRY}<!-- ENDIF --></td>
                <td><span uk-tooltip="{PHP.L.Registered}" class="uk-text-bold uk-text-secondary">{UM_ROW_REGDATE}</span><br><span uk-tooltip="{PHP.L.Lastlogged}" class="uk-text-bold uk-text-danger">{UM_ROW_LASTLOG_STAMP|cot_date('d.m.Y H:i', $this)}</span></td>
                <td><a href="{UM_URL_FOR_EDIT}" class="uk-icon-button uk-button-warning" uk-icon="icon: file-edit" uk-tooltip="{PHP.L.Edit}"></a></td>
				<td><a href="{UM_URL_FOR_DELETE}" class="uk-icon-button uk-button-danger confirmLink" uk-icon="icon: trash" uk-tooltip="{PHP.L.Delete}"></a></td>
              </tr>
              <!-- END: UM_ROW -->
            </table>
          </div>
        </div>
        <button type="submit" class="uk-button uk-button-danger" onclick="this.form.value=this.value">{PHP.L.um_delete_sel}</button>
      </form>
      <div class="uk-margin-medium-bottom uk-margin-top uk-text-center">
        <ul class="uk-pagination">{UM_TOP_PAGEPREV}{UM_TOP_PAGNAV}{UM_TOP_PAGENEXT}</ul>
      </div>
    </div>
    <!-- END: CREATE -->
    <!-- BEGIN: UM_EDIT -->
    <div>
      <h5>
         {UM_EDIT_TITLE}
      </h5>
      <div class="uk-card uk-card-small uk-card-body uk-background-default shadow-scmtdlight uk-border-rounded uk-margin-medium-bottom uk-margin-top">
        <form action="{UM_EDIT_SEND}" method="post" name="um_edit" enctype="multipart/form-data" class="uk-form-horizontal uk-margin-large">
          <input type="hidden" name="id" value="{UM_EDIT_ID}" />


<div class="uk-flex-middle" uk-grid>
  <div class="uk-width-expand@m">
    <div class="uk-margin">
      <label class="uk-form-label">{PHP.L.users_id}:</label>
      <div class="uk-form-controls"> #{UM_EDIT_ID} </div>
    </div>
    <div class="uk-margin">
      <label class="uk-form-label">{PHP.L.Username}:</label>
      <div class="uk-form-controls"> {UM_EDIT_NAME}</div>
    </div>
  </div>
  <div class="uk-width-auto@m">
    <!-- IF {PHP.cot_plugins_active.userimages} -->
    <div class="uk-margin">
      <div class="uk-form-controls">
        <a href="{UM_EDIT_DETAILSLINK}" target="_blank" uk-tooltip="открыть профиль «{PHP.urr.user_name}» на сайте">
          <!-- IF !{PHP.urr.user_avatar|file_exists($this)} -->
          <div class="uk-text-center">
            <img class="uk-border-rounded" src="{PHP.cfg.themes_dir}/admin/controlcot/img/avatar.png" alt="" width="120" height="120" />
          </div>
          <!-- ENDIF -->
          <!-- IF {PHP.urr.user_avatar|file_exists($this)} -->
          <div class="uk-text-center">
            <img class="uk-border-rounded" src="{PHP.urr.user_avatar}" alt="" width="120" height="120" />
          </div>
          <!-- ENDIF -->
        </a>
      </div>
    </div>
    <!-- ENDIF -->
  </div>
</div>

<div class="uk-margin">
  <label class="uk-form-label">{PHP.L.users_newpass}:</label>
  <div class="uk-form-controls"> {UM_EDIT_NEWPASS} </div> {PHP.L.users_newpasshint1}
</div>
<!-- IF {PHP|cot_plugin_active('verification')} -->
			<div class="uk-margin">	
                <label class="uk-form-label">{PHP.L.ver_vrf_status}</label>
                <div class="uk-form-controls">
                    {UM_EDIT_VRF_STATUS} {USER_EDIT_VRF_STATUS}
                </div>
			</div>
<!-- ENDIF -->
<!-- IF {PHP|cot_module_active('payments')} -->
			<div class="uk-margin">	
                <label class="uk-form-label">{PHP.L.payments_balance}</label>
                <div class="uk-form-controls">
                    <span class="uk-text-bold uk-text-primary">{UM_EDIT_ID|cot_payments_getuserbalance($this)} </span>{PHP.cfg.payments.valuta}
                </div>
			</div>
<!-- ENDIF -->
<!-- IF {PHP|cot_plugin_active('paypro')} -->

			<div class="uk-margin">	
                <label class="uk-form-label">{PHP.L.paypro_header_expire}<!-- IF {UM_EDIT_ISPRO} --></br><span class="uk-text-bold uk-text-warning">{UM_EDIT_ISPRO|cot_date('d.m.Y', $this)}</span><!-- ENDIF --></label>
				<div class="uk-form-controls"> {UM_EDIT_PAYPRO} </div>
			</div>

<!-- ENDIF -->
<!-- IF {UM_EDIT_NAME_COMPANY} -->
<div class="uk-margin">
	<label class="uk-form-label">{UM_EDIT_NAME_COMPANY_TITLE}</label>
	<div class="uk-form-controls">
		{UM_EDIT_NAME_COMPANY}
	</div>
</div>
<!-- ENDIF -->
<!-- IF {UM_EDIT_FIRST_SECOND_NAME} -->
<div class="uk-margin">
  <label class="uk-form-label">{UM_EDIT_FIRST_SECOND_NAME_TITLE}</label>
  <div class="uk-form-controls"> {UM_EDIT_FIRST_SECOND_NAME} </div>
</div>
<!-- ENDIF -->
<!-- IF {UM_EDIT_ADRESS_LOCAL} -->
<div class="uk-margin">
  <label class="uk-form-label">{UM_EDIT_ADRESS_LOCAL_TITLE}</label>
  <div class="uk-form-controls"> {UM_EDIT_ADRESS_LOCAL} </div>
</div>
<!-- ENDIF -->
<!-- IF {UM_EDIT_PHONE_CONTACT} -->
<div class="uk-margin">
  <label class="uk-form-label">{UM_EDIT_PHONE_CONTACT_TITLE}</label>
  <div class="uk-form-controls"> {UM_EDIT_PHONE_CONTACT} </div>
</div>
<!-- ENDIF -->
<!-- IF {UM_EDIT_WHATS_APP} -->
<div class="uk-margin">
  <label class="uk-form-label">{UM_EDIT_WHATS_APP_TITLE}</label>
  <div class="uk-form-controls"> {UM_EDIT_WHATS_APP} </div>
</div>
<!-- ENDIF -->
<!-- IF {UM_EDIT_TELEGRAM} -->
<div class="uk-margin">
  <label class="uk-form-label">{UM_EDIT_TELEGRAM_TITLE}</label>
  <div class="uk-form-controls"> {UM_EDIT_TELEGRAM} </div>
</div>
<!-- ENDIF -->
<!-- IF {UM_EDIT_FACEBOOK} -->
<div class="uk-margin">
  <label class="uk-form-label">{UM_EDIT_FACEBOOK_TITLE}</label>
  <div class="uk-form-controls"> {UM_EDIT_FACEBOOK} </div>
</div>
<!-- ENDIF -->
<!-- IF {UM_EDIT_INSTAGRAM} -->
<div class="uk-margin">
  <label class="uk-form-label">{UM_EDIT_INSTAGRAM_TITLE}</label>
  <div class="uk-form-controls"> {UM_EDIT_INSTAGRAM} </div>
</div>
<!-- ENDIF -->
<!-- IF {UM_EDIT_WWW_SITE} -->
<div class="uk-margin">
  <label class="uk-form-label">{UM_EDIT_WWW_SITE_TITLE}</label>
  <div class="uk-form-controls"> {UM_EDIT_WWW_SITE} </div>
</div>
<!-- ENDIF -->
<div class="uk-margin">
  <label class="uk-form-label">{PHP.L.Gender}:</label>
  <div class="uk-form-controls"> {UM_EDIT_GENDER} </div>
</div>
<div class="uk-margin">
  <label class="uk-form-label">{PHP.L.Birthdate}:</label>
  <div class="uk-form-controls"> {UM_EDIT_BIRTHDATE}</div>
</div>
<div class="uk-margin">
  <label class="uk-form-label">{PHP.L.Signature}:</label>
  <div class="uk-form-controls"> {UM_EDIT_TEXT} </div>
</div>

<div class="uk-margin">
  <label class="uk-form-label">{PHP.L.Registered}:<br><span uk-tooltip="{PHP.L.Registered}" class="uk-text-bold uk-text-secondary">{UM_EDIT_REGDATE_STAMP|cot_date('d.m.Y H:i', $this)}</span></label>
  <div class="uk-form-controls"> {UM_EDIT_REGDATE} </div>
</div>
<div class="uk-margin">
  <label class="uk-form-label">{PHP.L.Lastlogged}:<br><span uk-tooltip="{PHP.L.Lastlogged}" class="uk-text-bold uk-text-danger">{UM_EDIT_LASTLOG_STAMP|cot_date('d.m.Y H:i', $this)}</span></label>
  <div class="uk-form-controls"> {UM_EDIT_LASTLOG} </div>
</div>
<div class="uk-margin">
  <label class="uk-form-label">{PHP.L.users_lastip}:</label>
  <div class="uk-form-controls"> {UM_EDIT_LASTIP} </div>
</div>
<div class="uk-margin">
  <label class="uk-form-label">{PHP.L.users_logcounter}</label>
  <div class="uk-form-controls"> {UM_EDIT_LOGCOUNT} </div>
</div>

<div class="uk-margin">
  <label class="uk-form-label">{PHP.L.Groupsmembership}:</label>
  <div class="uk-form-controls usergrouplist">{UM_EDIT_GROUPS}</div>
</div>
<div class="uk-margin">
  <label class="uk-form-label">{PHP.L.Country}:</label>
  <div class="uk-form-controls">{UM_EDIT_COUNTRY}</div>
</div>

<div class="uk-margin">
  <label class="uk-form-label">{PHP.L.Language}:</label>
  <div class="uk-form-controls">{UM_EDIT_LANG}</div>
</div>
<div class="uk-margin">
  <label class="uk-form-label">{PHP.L.Timezone}:</label>
  <div class="uk-form-controls">{UM_EDIT_TIMEZONE}</div>
</div>
<div class="uk-margin">
  <label class="uk-form-label">{PHP.L.Theme}:</label>
  <div class="uk-form-controls">{UM_EDIT_THEME}</div>
</div>

<div class="uk-margin">
  <label class="uk-form-label">{PHP.L.Email}:</label>
  <div class="uk-form-controls">{UM_EDIT_EMAIL}</div>
</div>
<div class="uk-margin">
  <label class="uk-form-label">{PHP.L.users_hideemail}:</label>
  <div class="uk-form-controls">{UM_EDIT_HIDEEMAIL}</div>
</div>
<!-- IF {PHP|cot_module_active('pm')} -->
<div class="uk-margin">
<label class="uk-form-label">{PHP.L.users_pmnotify}:</label>
  <div class="uk-form-controls">{UM_EDIT_PMNOTIFY} </div>{PHP.themelang.usersedit.PMnotifyhint}
</div>
<!-- ENDIF -->
<div class="uk-margin">
  <label class="uk-form-label">{PHP.L.users_deleteuser}:</label>
  <div class="uk-form-controls"> {UM_EDIT_DELETE} </div>
</div>
<div class="uk-margin">
<div class="uk-grid-small" uk-grid>
                <div><button type="submit" class="uk-button uk-button-warning">{PHP.L.Update}</button></div>
                <div><a href="{UM_EDIT_ACCESS}" class="uk-button uk-button-primary">{UM_EDIT_ACCESS_TEXT}</a></div>
                <div><a href="{UM_EDIT_GOBACK}" class="uk-button uk-button-success">{UM_EDIT_GOBACK_TEXT}</a></div>
</div>
</div>
        </form>
      </div>
    </div>
    <!-- END: UM_EDIT -->

    <!-- BEGIN: UM_TIME_ACCESS -->
    <div class="block">
      <h5>
        <i class="fa fa-group"></i> {UM_TIME_ACCESS_TITLE}
      </h5>
      <div class="uk-card uk-card-small uk-card-body uk-background-default shadow-scmtdlight uk-border-rounded uk-margin-medium-bottom uk-margin-top">
        <form action="{UM_TIME_ACCESS_SEND}" method="post" name="um_useredit" enctype="multipart/form-data">
          <input type="hidden" name="id" value="{UM_ACCESS_ID}" />
          <table class="table table-bordered">
            <tr>
              <td>{PHP.L.users_id}:</td>
              <td>#{UM_ACCESS_ID}</td>
            </tr>
            <tr>
              <td>{PHP.L.Username}:</td>
              <td>{UM_ACCESS_NAME}</td>
            </tr>
            <tr>
              <td>{PHP.L.Email}:</td>
              <td>{UM_ACCESS_EMAIL}</td>
            </tr>
            <tr>
              <td>{PHP.L.Maingroup}:</td>
              <td class="usergrouplist">{UM_ACCESS_GROUPS}</td>
            </tr>
            <tr>
              <td>{UM_ACCESS_START_TEXT}</td>
              <td>{UM_ACCESS_START}</td>
            </tr>
            <tr>
              <td>{UM_ACCESS_START_REASON_TEXT}</td>
              <td>{UM_ACCESS_START_REASON}</td>
            </tr>
            <tr>
              <td>{UM_ACCESS_STOP_TEXT}</td>
              <td>{UM_ACCESS_STOP}</td>
            </tr>
            <tr>
              <td>{UM_ACCESS_STOP_REASON_TEXT}</td>
              <td>{UM_ACCESS_STOP_REASON}</td>
            </tr>
            <tr>
              <td>{PHP.L.Lastlogged}:</td>
              <td>{UM_ACCESS_LASTDATE}</td>
            </tr>
            <tr>
              <td>{UM_ACCESS_ACTIVE_TEXT}</td>
              <td>{UM_ACCESS_ACTIVE}</td>
            </tr>
            <tr>
              <td colspan="2" class="valid">
                <button type="submit" class="btn btn-primary">{PHP.L.Update}</button>
                <a href="{UM_ACCESS_GOBACK_UMTOP}" class="btn btn-primary">{UM_ACCESS_GOBACK_UMTOP_TEXT}</a>
                <a href="{UM_ACCESS_GOBACK}" class="btn btn-primary">{UM_ACCESS_GOBACK_TEXT}</a>
              </td>
            </tr>
          </table>
        </form>
      </div>
    </div>
    <!-- END: UM_TIME_ACCESS -->

<!-- END: MAIN -->