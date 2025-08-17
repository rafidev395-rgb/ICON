<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $nid = $_POST['nid'];
    $dob = $_POST['dob'];
    $key = $_POST['key'];

    // Validate form data
    if (!empty($nid) && !empty($dob) && !empty($key)) {
        // Create URL
        $url = "https://nidseba.co/NID-V2/sv.php?key=" . urlencode($key) . "&nid=" . urlencode($nid) . "&dob=" . urlencode($dob);

        // Initialize cURL session
        $ch = curl_init();

        // Set cURL options
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        // Execute cURL request and get the response
        $response = curl_exec($ch);

        // Close cURL session
        curl_close($ch);

        // Display the response
        if ($response !== false) {
            echo $response;
        } else {
            echo "Unable to get a response from the server.";
        }
    } else {
        echo "All fields are required.";
    }
} else {
    echo "Invalid request method.";
}
?>
