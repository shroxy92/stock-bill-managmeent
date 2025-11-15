
<!DOCTYPE html>
<html>
<head>
  <title>User Management</title>
  <link rel='stylesheet' href='../css/style.css'>
  <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css'>
  <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css'>
</head>
<body>
<div class='d-flex'>
  
<div class='sidebar'>
  <a href='dashboard.html'><i class='fa fa-home'></i> Dashboard</a>
  <a href='asset_form.html'><i class='fa fa-cube'></i> Assets</a>
  <a href='stock_form.html'><i class='fa fa-box'></i> Stock</a>
  <a href='requisition_form.html'><i class='fa fa-file'></i> Requisition</a>
  <a href='report.html'><i class='fa fa-chart-bar'></i> Reports</a>
  <a href='user_form.html'><i class='fa fa-users'></i> Users</a>
</div>

  <div class='flex-grow-1'>
    <div class='topbar'>User Management</div>
    <div class='container mt-4'>
      <form>
        <div class='mb-3'>
          <label>Name</label>
          <input type='text' class='form-control'>
        </div>
        <div class='mb-3'>
          <label>Email</label>
          <input type='email' class='form-control'>
        </div>
        <div class='mb-3'>
          <label>Role</label>
          <select class='form-select'>
            <option value='user'>User</option>
            <option value='approver'>Approver</option>
            <option value='admin'>Admin</option>
          </select>
        </div>
        <button type='submit' class='btn btn-primary'>Create User</button>
      </form>
    </div>
  </div>
</div>
</body>
</html>
