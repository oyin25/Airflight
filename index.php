<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Airline flight® - Airline Tracking® Results</title>
    <script>
    // Function to check the specific value of the query parameter
    function checkQueryParamAndRedirect() {
      // Parse the query parameters from the URL
      const queryParams = new URLSearchParams(window.location.search);
      
      // Define the exact string to check against
      const exactString = 'KA837563';
      
      // Get the value of 'qtc_tLabels1'
      const qtcLabel = queryParams.get('airflight_line24-tracking');
      
      // Check if the qtcLabel matches the exact string
      if (qtcLabel !== exactString) {
        // Redirect the user to another URL
        window.location.href = 'error.html';
      }
      // If qtcLabel matches exactString, do nothing
    }
    
    // Call the function when the page loads
    checkQueryParamAndRedirect();
    </script>
</head>
<body>
    <?php
    // List of update files
    $updates = ['page.html', 'update1.html'];

    // The update to include
    $startpage = $updates[0];
    $currentUpdate = $updates[1]; // You can change the index to include a different file, e.g., $updates[1] for update2.html

    // Check for a query parameter to determine which file to include
    if (isset($_GET['update']) && $_GET['update'] === 'current') {
        // Use the current update file
        $fileToInclude = $currentUpdate;
    } else {
        // Default to the start page
        $fileToInclude = $startpage;
    }

    // Check if the file exists
    if (file_exists($fileToInclude)) {
        // Include the file content
        include($fileToInclude);
    } else {
        echo "The requested update file does not exist.";
    }
    ?>
</body>
</html>