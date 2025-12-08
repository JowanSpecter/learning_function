<?php
#Create a file and write text
$file = "data.txt";

// Write text to the file
file_put_contents($file, "Hello PHP!\nThis is a test file.");

echo "File created and data written.";

?>


<?php
# Append text to an existing file
$file = "data.txt";

// Append new text without deleting the old one
file_put_contents($file, "New line added.\n", FILE_APPEND);

echo "Text appended successfully.";

?>


<?php
# Read file content
$file = "data.txt";

// Read the whole file
$content = file_get_contents($file);

echo "File content:<br>";
echo nl2br($content);  // Convert \n to <br>

?>


<?php
#Check if file exists
$file = "data.txt";

// Check if the file exists
if (file_exists($file)) {
    echo "File exists.";
} else {
    echo "File does not exist.";
}

?>


<?php
# Delete a file
$file = "data.txt";

// Delete the file
if (file_exists($file)) {
    unlink($file);
    echo "File deleted.";
} else {
    echo "File not found.";
}

?>
#Time & Date Examples

<?php
#Get current date and time
echo date("Y-m-d H:i:s");

?>


<?php
#Add or subtract time (strtotime)
echo "One day later: " . date("Y-m-d H:i:s", strtotime("+1 day")) . "<br>";
echo "Two hours earlier: " . date("Y-m-d H:i:s", strtotime("-2 hours"));

?>


<?php
# Convert string to time
$time = strtotime("2025-01-15 10:30:00");

echo "Day of the week: " . date("l", $time);

?>


<?php
# Get UNIX timestamp
echo time();  // Example: 1736172634

?>

#Timezone Examples

<?php
#Set default timezone
date_default_timezone_set("Asia/Aden");

echo "Current time: " . date("Y-m-d H:i:s");

?>


<?php
#Create DateTime with timezone
$date = new DateTime("now", new DateTimeZone("Asia/Riyadh"));

echo $date->format("Y-m-d H:i:s");

?>


<?php
# Convert time from one timezone to another
$date = new DateTime("2025-02-01 14:00:00", new DateTimeZone("Asia/Riyadh"));

// Change timezone
$date->setTimezone(new DateTimeZone("Europe/London"));

echo $date->format("Y-m-d H:i:s");

?>
