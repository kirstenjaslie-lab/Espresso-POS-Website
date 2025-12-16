<?php
$serverName="ASUS_Jaslie\\SQLEXPRESS";
$connectionOptions=[
"Database"=>"DLSU",
"Uid"=>"",
"PWD"=>""
];


$conn=sqlsrv_connect($serverName, $connectionOptions);
if($conn==false){
    die(print_r(sqlsrv_errors(),true));
}

// This gets the password entered by the user from the login form
$password = $_POST['password'];

// This gets the selected role (admin or cashier) from the form
$role = $_POST['role']; 

// Set hardcoded username based on role
if ($role == 'admin') {
    $username = 'adminuser';
} elseif ($role == 'cashier') {
    $username = 'cashieruser';
} else {
    // safety check 
    header("Location: startpage.html?error=invalid_role");
    exit();
}

// Check Credentials
$sql = "SELECT USER_ID, USER_ROLE 
        FROM Users 
        WHERE USERNAME = '$username' 
        AND PASSWORD = '$password' 
        AND USER_ROLE = '$role'";

// This runs the SQL query
$result = sqlsrv_query($conn, $sql);

// If the query fails, stop execution and display the error
if($result === false) {
    die("Query Error: " . print_r(sqlsrv_errors(), true));
}

// This checks if at least one matching user was found
if(sqlsrv_has_rows($result)) {

    // Login successful
    // Fetch the matched user record
    $row = sqlsrv_fetch_array($result);
    $userRole = $row['USER_ROLE'];

    // Redirect user based on their role
    if ($userRole == 'admin') {
        header("Location: admin_dashboard.php");
        exit();
    } elseif ($userRole == 'cashier') {
        header("Location: cashierpage.php");
        exit();
    }

} else {
    // This runs if the password or role is incorrect
    // Show an alert and redirect back to the login page
    echo "<script>
        alert('Incorrect password.');
        window.location.href='startpage.html';
      </script>";
    exit();
}

sqlsrv_close($conn); 
?>
