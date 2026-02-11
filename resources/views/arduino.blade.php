<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AdminLTE 3 | Data Table</title>  

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  
  <!-- AdminLTE CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.1/dist/css/adminlte.min.css">
  
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

</head>
            <!-- /.card-header -->
            <div class="card-body">
              <table id="dataTable" class="table table-bordered">
                <thead>
                  <tr>
                    <th>Jarak (cm)</th>
                    <th>Status Motor Servo</th>
                    <th>Status Lampu LED</th>
                  </tr>
                </thead>
                <tbody>
                  <!-- Table data will be dynamically populated here -->
                </tbody>
              </table>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div><!-- /.container-fluid -->
      </section>
      <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->
  </div>
  <!-- ./wrapper -->

  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <!-- Bootstrap 4 -->
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
  <!-- AdminLTE App -->
  <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.1/dist/js/adminlte.min.js"></script>


  
  <script>
  $(document).ready(function() {
    // Function to fetch data from the server
    function fetchData() {
      $.get('/arduino-data', function(data) {
        populateTable(data);
        // Set timeout to call fetchData() again after 5 seconds
        setTimeout(fetchData, 10); // Update every 5 seconds
      });
    }

    // Function to populate the table with data
    function populateTable(data) {
      var tableBody = $('#dataTable tbody');
      tableBody.empty();
      var row = $('<tr>');
      row.append($('<td>').text(data.distance));
      row.append($('<td>').text(data.stepper_status));
      row.append($('<td>').text(data.led_status));
      tableBody.append(row);
    }

    // Call fetchData function when the document is ready
    fetchData();
  });
</script>

</body>
</html>
