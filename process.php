<? php
session_start();

// initializing variables
Susername = "#:
Serrors = array();

// connect to the database
Sdb = mysqli_connect('localhost', 'root', '", 'cafe');

// REGISTER USER
if (isset($_POST['reg_user' ])) {
// receive all input values from the form
Susername = mysqli_real_escape_string(Sdb, $_POST['username' ]);
Spassword = mysqli_real_escape_string(Sdb, $_POST['password' ]);
Sconfirm_password = mysqli_real_escape_string ($db, $_POST['confirm_password' ]);

// form validation: ensure that the form is correctly filled ...
// by adding (array_push( )) corresponding error unto Serrors array
if (empty (Susername) ) { array_push($errors, "Username is required"); }
if (empty ($password) ) { array_push($errors, "Password is required"); }
if ($password != $confirm_password) {
array_push($errors, "The two passwords do not match");

// first check the database to make sure
// a user does not already exist with the same username
Suser_check_query = "SELECT . FROM user WHERE username='Susername' LIMIT 1";
Sresult = mysqli_query($db, Suser_check_query);
Suser = mysqli_fetch_assoc($result);

if ($user) { // if user exists
if (Suser[ 'username' ] === Susername) {
array_push($errors, "Username already exists");

// Finally, register user if there are no errors in the form
if (count(Serrors) == 0) {
Spassword = md5($password);//encrypt the password before saving in the database

Squery = "INSERT INTO user (username, password)
VALUES('$username", '$password' )";
mysqli_query ($db, $query);
$_SESSION['username' ] = Susername;
$_SESSION[ 'success' ] = "You have signed up successfully.";
header('location: index.php' );
