<!DOCTYPE html>
<html lang="en">
<head>
  <title>Main Window</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</head>

<style>
    body {
      position: relative;
	  overflow: hidden;
    }

    /* Background Image */
    body::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-image: url('http://localhost/Nodemcu_db_record_view/um.png');
      background-size: cover;
      background-repeat: no-repeat;
      background-attachment: fixed;
      opacity: 0.9; /* Adjust opacity value here */
      z-index: -1; /* Ensure the background image is behind other content */
    }

    /* Overlay to control background opacity */
    .overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.5); /* Adjust overlay opacity here */
      z-index: -1; /* Ensure the overlay is behind other content */
    }
</style>

<body>
<div class="jumbotron text-center" style="background-color: rgba(255, 255, 255, 0.5); position: relative; z-index: 1;">
  <h1 style="text-shadow: -0.5px 0 white, 0 0.5px white, 0.5px 0 white, 0 -0.5px white;">Soil Monitoring</h1>
  <p>Watch your garden grow in real-time!</p>
</div>

<div class="container">
  <div class="row">
    <div class="col-sm-4">
      <h3 style="color: #FFFFFF">Dashboard <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="white" class="bi bi-graph-up-arrow" viewBox="0 0 16 16">
        <path fill-rule="evenodd" d="M0 0h1v15h15v1H0zm10 3.5a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 .5.5v4a.5.5 0 0 1-1 0V4.9l-3.613 4.417a.5.5 0 0 1-.74.037L7.06 6.767l-3.656 5.027a.5.5 0 0 1-.808-.588l4-5.5a.5.5 0 0 1 .758-.06l2.609 2.61L13.445 4H10.5a.5.5 0 0 1-.5-.5"/>
      </svg></h3>
      <p style="color: #FFFFFF">See the real-time graph of soil parameters over time</p>
    </div>

    <div class="col-sm-4">
      <h3 style="color: #FFFFFF"><a href="http://localhost/Nodemcu_db_record_view/ViewSoilMonitoringValue.php" style="color: inherit;">Activity Log  </a><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="white" class="bi bi-list-ol" viewBox="0 0 16 16">
        <path fill-rule="evenodd" d="M5 11.5a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5"/>
        <path d="M1.713 11.865v-.474H2c.217 0 .363-.137.363-.317 0-.185-.158-.31-.361-.31-.223 0-.367.152-.373.31h-.59c.016-.467.373-.787.986-.787.588-.002.954.291.957.703a.595.595 0 0 1-.492.594v.033a.615.615 0 0 1 .569.631c.003.533-.502.8-1.051.8-.656 0-1-.37-1.008-.794h.582c.008.178.186.306.422.309.254 0 .424-.145.422-.35-.002-.195-.155-.348-.414-.348h-.3zm-.004-4.699h-.604v-.035c0-.408.295-.844.958-.844.583 0 .96.326.96.756 0 .389-.257.617-.476.848l-.537.572v.03h1.054V9H1.143v-.395l.957-.99c.138-.142.293-.304.293-.508 0-.18-.147-.32-.342-.32a.33.33 0 0 0-.342.338zM2.564 5h-.635V2.924h-.031l-.598.42v-.567l.629-.443h.635z"/>
      </svg></h3>
      <p style="color: #FFFFFF">Click to view the soil parameter values</p>
    </div>

    <div class="col-sm-4">
      <h3 style="color: #FFFFFF">About the device</h3>
      <p style="text-align: justify;  color: #FFFFFF">"Our soil monitoring device is designed to provide accurate and real-time data on various key parameters 
        essential for optimal plant growth. Utilizing state-of-the-art sensors and advanced technology, our device measures 
        crucial factors such as moisture content, temperature, electrical conductivity, pH levels, and nutrient levels including 
        nitrogen, phosphorus, and potassium. With user-friendly interface and seamless integration, our device 
        empowers farmers, gardeners, and agricultural enthusiasts to make informed decisions, 
        optimize irrigation schedules, and enhance crop productivity. 
        Whether you're a seasoned farmer or an aspiring gardener, 
        our soil monitoring device is your trusted companion in cultivating healthier, more 
        vibrant plants and achieving sustainable agricultural practices."
      </p>
    </div>
  </div>
</div>

<div class="overlay"></div>

</body>
</html>
