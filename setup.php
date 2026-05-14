<?php
// setup.php
// Connect to SQLite database (creates it if it doesn't exist)
$db = new SQLite3('student.db');

// SQL statement to create the students table
$query = "CREATE TABLE IF NOT EXISTS students (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    student_ref TEXT NOT NULL UNIQUE,
    student_name TEXT NOT NULL,
    student_email TEXT NOT NULL,
    student_phone TEXT,
    student_gender TEXT,
    student_dob DATE,
    student_entry_score REAL
);";

// Execute the query to create the table
$db->exec($query);
echo "Table 'students' created successfully.<br>";

// Array of dummy data to insert
$dummyData = [
    ["REF001", "Alice Johnson", "alice.j@example.com", "555-0101", "Female", "2000-05-15", 85.5],
    ["REF002", "Bob Smith", "bob.smith@example.com", "555-0102", "Male", "1999-08-22", 92.0],
    ["REF003", "Charlie Brown", "charlie.b@example.com", "555-0103", "Male", "2001-02-10", 78.3],
    ["REF004", "Diana Prince", "diana.prince@example.com", "555-0104", "Female", "2000-11-30", 88.9],
    ["REF005", "Evan Davis", "evan.d@example.com", "555-0105", "Male", "2002-07-04", 76.2],
    ["REF006", "Fiona Clark", "fiona.c@example.com", "555-0106", "Female", "1999-12-25", 95.1],
    ["REF007", "George Wilson", "george.w@example.com", "555-0107", "Male", "2001-04-18", 81.7],
    ["REF008", "Hannah Mills", "hannah.m@example.com", "555-0108", "Female", "2000-09-09", 87.4],
    ["REF009", "Ian Thompson", "ian.t@example.com", "555-0109", "Male", "2002-01-14", 74.8],
    ["REF010", "Jenny Lopez", "jenny.l@example.com", "555-0110", "Female", "2001-06-28", 90.5]
];

// Prepare an INSERT statement
$stmt = $db->prepare("INSERT INTO students (student_ref, student_name, student_email, student_phone, student_gender, student_dob, student_entry_score) 
                      VALUES (:ref, :name, :email, :phone, :gender, :dob, :score)");

// Insert each dummy record
foreach ($dummyData as $data) {
    $stmt->bindValue(':ref', $data[0], SQLITE3_TEXT);
    $stmt->bindValue(':name', $data[1], SQLITE3_TEXT);
    $stmt->bindValue(':email', $data[2], SQLITE3_TEXT);
    $stmt->bindValue(':phone', $data[3], SQLITE3_TEXT);
    $stmt->bindValue(':gender', $data[4], SQLITE3_TEXT);
    $stmt->bindValue(':dob', $data[5], SQLITE3_TEXT);
    $stmt->bindValue(':score', $data[6], SQLITE3_FLOAT);
    $stmt->execute();
}

echo "10 dummy student records inserted successfully.";

// Close the database connection
$db->close();
?>