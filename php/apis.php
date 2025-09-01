<?php
// Use this API for demonstration purposes only

// get the HTTP method, path and body of the request
$method = $_SERVER['REQUEST_METHOD'];
// $request = explode('/', trim($_SERVER['PATH_INFO'], '/'));
$input = json_decode(file_get_contents('php://input'), true);
// connect to the mysql database, provide the appropriate credentials

// **************  change to your Mercury or localhost credentials !!  
//$conn = mysqli_connect('feenix-mariadb.swin.edu.au', 's1234567', 'yourPassword', 's1234567_db');
$conn = mysqli_connect('feenix-mariadb.swin.edu.au', 's105239948', '110303', 's105239948_db');

// Check connection
if ($conn->connect_error) {
	die(json_encode([
		"status" => "error",
		"message" => "Connection failed: " . $conn->connect_error
	]));
}

mysqli_set_charset($conn, 'utf8');

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'load') {
    $jsonFile = '../news.json';
    if (!file_exists($jsonFile)) {
        echo json_encode([]);
        exit;
    }

    $newsData = json_decode(file_get_contents($jsonFile), true);
    echo json_encode($newsData);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($input['action']) && $input['action'] === 'like') {
    $newsId = intval($input['id']);
    $jsonFile = '../news.json'; // adjust path as needed

    // Load existing JSON
    if (!file_exists($jsonFile)) {
        echo json_encode(["status" => "error", "message" => "File not found"]);
        exit;
    }

    $newsData = json_decode(file_get_contents($jsonFile), true);
    $found = false;

    // Update like count
    foreach ($newsData as &$item) {
        if (isset($item['id']) && $item['id'] == $newsId) {
            $item['likes'] = isset($item['likes']) ? $item['likes'] + 1 : 1;
            $found = true;
            break;
        }
    }

    if (!$found) {
        echo json_encode(["status" => "error", "message" => "News ID not found"]);
        exit;
    }

    // Save changes
    if (file_put_contents($jsonFile, json_encode($newsData, JSON_PRETTY_PRINT))) {
        echo json_encode(["status" => "success", "message" => "Like added"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to write file"]);
    }

    exit;
}

// // initialise the table name accordingly
// $table = "idd_person";

// // retrieve the search key field name and value from the path
// $fld = preg_replace('/[^a-z0-9_]+/i','',array_shift($request));
// $key = array_shift($request);
// // print_r($fld);



// // retrieve the data to prepare set values
// if (isset ($input))  {
// 	$columns = preg_replace('/[^a-z0-9_]+/i','',array_keys($input));
// 	$values = array_map(function ($value) use ($conn) {
// 		if ($value===null) return null;
// 		return mysqli_real_escape_string($conn,(string)$value);
// 	},array_values($input));

// 	$set = '';
// 	for ($i=0;$i<count($columns);$i++) {
// 		$set.=($i>0?',':'').'`'.$columns[$i].'`=';
// 		$set.=($values[$i]===null?'NULL':'"'.$values[$i].'"');
// 	}
// }

// // create SQL
// switch ($method) {
//   case 'GET':
//     $sql = "select * from `$table`".($key?" WHERE $fld='$key'":''); break;
//   case 'PUT':
//     $sql = "update `$table` set $set where ".($key?"$fld='$key'":"0=1"); break;
//   case 'POST':
//     $sql = "insert into `$table` set $set"; break;
//   case 'DELETE':
//     $sql = "delete from `$table` where ".($key?"$fld='$key'":"0=1"); break;
// }

// // execute SQL statement
// $result = mysqli_query($conn,$sql);
// if ($result) {

// 	if ($method == 'GET') {
// 		header('Content-Type: application/json');
// 		echo '[';
// 		for ($i=0;$i<mysqli_num_rows($result);$i++) {
// 			echo ($i>0?',':'').json_encode(mysqli_fetch_object($result));
// 		}
// 		echo ']';
// 	} elseif ($method == 'POST') {
// 		echo mysqli_insert_id($conn);
// 	} else {
// 		echo mysqli_affected_rows($conn);
// 	}
// }

// // close mysql connection
// mysqli_close($conn);
?>