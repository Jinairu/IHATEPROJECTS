<!DOCTYPE html>
<html>
<head>
    <title>NodeMCU ESP8266 MySQL Database</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        jQuery.noConflict(); // Avoid conflicts with other libraries

        (function($) { // Use a closure to ensure $ refers to jQuery within this block
            $(function() {
                setInterval(function(){ get_data(); }, 5000);

                function get_data() {
                    $.ajax({
                        type: "GET",
                        url: "read_db_new.php",
                        data: "",
                        beforeSend: function() {
                        },
                        complete: function() {
                        },
                        success: function(data) {
                            $("table").html(data);
                        }
                    });
                }
            });
        })(jQuery); // Pass jQuery as an argument to the closure
    </script>
    <style>
        .center-text {
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2 class="center-text">Soil Monitoring Database</h2>
		<div class="text-right mb-4">
			<button onclick="history.back()" class="btn btn-primary">Back</button>
		</div>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th class="center-text">NO</th>
                        <th class="center-text">Date</th>
                        <th class="center-text">Moisture</th>
                        <th class="center-text">Temperature</th>
                        <th class="center-text">Electrical Conductivity</th>
                        <th class="center-text">pH</th>
                        <th class="center-text">Nitrogen</th>
                        <th class="center-text">Phosphorus</th>
                        <th class="center-text">Potassium</th>
                        <th class="center-text">Time</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</body>
</html>
