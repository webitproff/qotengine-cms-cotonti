<!-- BEGIN: MAIN -->
<h2>Forum Categories and User Subscriptions</h2>
<div class="card mb-3">
  <div class="card-body p-3">
    <table class="table table-striped table-responsive">
      <thead>
        <tr>
          <th scope="col">Category</th>
          <th scope="col">Subscribers</th>
          <th scope="col">Add User</th>
        </tr>
      </thead>
      <tbody>
        <!-- BEGIN: CATEGORY -->
        <tr>
          <td>{CATEGORY_TITLE}</td>
          <td>
            <ul class="list-unstyled">
              <!-- BEGIN: SUBSCRIBERS -->
              <li>
                <div class="row g-2 align-items-center">
                  <div class="col-auto">
                    {USER_NAME}
                  </div>
                  <div class="col-auto">
                    <form method="post" action="{REMOVE_USER_FORM}" class="d-inline">
                      <button type="submit" class="btn btn-danger btn-sm">Remove</button>
                    </form>
                  </div>
                </div>
              </li>
              <!-- END: SUBSCRIBERS -->
            </ul>
          </td>
          <td>
            <form method="post" action="{ADD_USER_FORM_ACTION}">
              <div class="row g-2 align-items-center">
                <div class="col-auto">
                  <input type="text" class="form-control" name="user_id" placeholder="User ID" aria-label="User ID">
                </div>
                <div class="col-auto">
                  <button type="submit" class="btn btn-primary btn-sm">Add</button>
                </div>
              </div>
            </form>
          </td>
        </tr>
        <!-- END: CATEGORY -->
      </tbody>
    </table>
  </div>
</div>
<!-- END: MAIN -->