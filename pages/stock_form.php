
<!DOCTYPE html>
<html>
<head>
  <title>Stock Entry</title>
 <link rel='stylesheet' href='../css/style.css'>
  <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css'>
  <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css'>
  <script src='../js/script.js'></script>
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
    <div class='topbar'>Stock Entry Form</div>
    <div class='container mt-4'>
      <form>
        <table class='table' id='stockTable'>
          <thead><tr><th>Item</th><th>Quantity</th><th>Unit</th><th>Action</th></tr></thead>
          <tbody>
            <tr>
              <td><input type='text' class='form-control'></td>
              <td><input type='number' class='form-control'></td>
              <td><input type='text' class='form-control'></td>
              <td><button type='button' class='btn btn-danger' onclick='removeRow(this)'>Remove</button></td>
            </tr>
          </tbody>
        </table>
        <button type='button' class='btn btn-secondary' onclick="addRow('stockTable')">Add Row</button>
        <button type='submit' class='btn btn-primary'>Submit</button>
      </form>
    </div>
  </div>
</div>
</body>
</html>
