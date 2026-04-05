<?php require_once 'core/dbconfig.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
	<style>
		table, th, td {
		  border:1px solid black;
		}
	</style>
</head>
<body>
	
<?php  
  
/*
	// DEMONSTRATING FETCH_ALL(). USE PRINT_R(). WITH “<pre>” TAG IN BETWEEN. 

	 $query = "SELECT
                Attendees.attendee_id,
                Attendees.firstName,
                Attendees.lastName,
                Attendees.contactNumber,
                Attendees.email,
                Tickets.ticket_id,
                Tickets.seat_id,
                Seats.section
              FROM Attendees
              JOIN Tickets ON Attendees.attendee_id = Tickets.attendee_id
              JOIN Seats ON Tickets.seat_id = Seats.seat_id";

	 $stmt = $pdo->prepare($query);
	 if ($stmt->execute()) {
	 	echo "<pre>";
	 	print_r($stmt->fetchAll());
	 	echo "<pre>";

	 }
*/
	
    
    
/*    
     // DEMONSTRATING FETCH(). USE PRINT_R(). WITH “<pre>” TAG IN BETWEEN. 

	 $query = "SELECT
                Attendees.attendee_id,
                Attendees.firstName,
                Attendees.lastName,
                Attendees.contactNumber,
                Attendees.email,
                Tickets.ticket_id,
                Tickets.seat_id,
                Seats.section
              FROM Attendees
              JOIN Tickets ON Attendees.attendee_id = Tickets.attendee_id
              JOIN Seats ON Tickets.seat_id = Seats.seat_id";

	 $stmt = $pdo->prepare($query);
	 if ($stmt->execute()) {
	 	echo "<pre>";
	 	print_r($stmt->fetch());
	 	echo "<pre>";

	 }
*/



/*
    // Since we have multiple tables, we did the transaction method for inserting records into multiple tables.
    // Since the prepare method only allows us to execute one query at a time, we have to execute the queries separately.
try {
    // Start transaction (optional but best practice)
    $pdo->beginTransaction();

    // 1. Insert into Attendees
    $stmt = $pdo->prepare("INSERT INTO Attendees (firstName, lastName, contactNumber, email) VALUES (?, ?, ?, ?)");
    $stmt->execute(["Benjamin", "Lopez", "944-120-6654", "benjamin.lopez@example.com"]);
    $attendee_id = $pdo->lastInsertId();

    // 2. Insert into Seats
    $stmt = $pdo->prepare("INSERT INTO Seats (seat_number, section) VALUES (?, ?)");
    $stmt->execute(["A11", "VIP"]);
    $seat_id = $pdo->lastInsertId();

    // 3. Insert into Tickets
    $stmt = $pdo->prepare("INSERT INTO Tickets (attendee_id, seat_id) VALUES (?, ?)");
    $stmt->execute([$attendee_id, $seat_id]);

    // Commit transaction
    $pdo->commit();

    echo "All records inserted successfully!";

} catch (Exception $e) {
    $pdo->rollBack();
    echo "Query failed: " . $e->getMessage();
}
*/


/*
    // INSERTION OF RECORDS INTO THE DATABASE

	 $query = "INSERT INTO Attendees (firstName, lastName, contactNumber, email) VALUES
            (?, ?, ?, ?);
          ";

	 $stmt = $pdo->prepare($query);

	 $executeQuery = $stmt->execute(
	 	["Benjamin","Lopez","944-120-6654","benjamin.lopez@example.com"]
	 );

	 if ($executeQuery) {
	 	echo "Query successful!";
	 }
	 else {
	 	echo "Query failed";
	 }

*/



/*
    // UPDATING RECORDS IN THE DATABASE
$recordToUpdate = 1;
try {
    // 1. Update Attendees table
    $stmt = $pdo->prepare("UPDATE Attendees 
                           SET firstName = ?, lastName = ?, contactNumber = ?, email = ? 
                           WHERE attendee_id = ?");
    $stmt->execute(["John", "Kaisen", "666-555-6677", "john.kaisen@example.com", $recordToUpdate]);

    // 2. Update Seats table (if needed)
    $stmt = $pdo->prepare("UPDATE Seats 
                           SET seat_number = ?, section = ? 
                           WHERE seat_id = ?");
    $stmt->execute(["C3", "VIP", $recordToUpdate]);

    // 3. Update Tickets table (if needed)
    $stmt = $pdo->prepare("UPDATE Tickets 
                           SET attendee_id = ?, seat_id = ? 
                           WHERE ticket_id = ?");
    $stmt->execute([1, 1, $recordToUpdate]);

    echo "Updates successful!";
} catch (Exception $e) {
    echo "Update failed: " . $e->getMessage();
}

*/





/*
    // Deleting the previous query that was inserted.
    // The DELETE query is the same as before but it must be done in order
    // The first is child table, then the parent table as shown.
    $recordToDelete = 16;
try {
    // 1. Delete from Tickets first
    $stmt = $pdo->prepare("DELETE FROM Tickets WHERE attendee_id = ?");
    $stmt->execute([$recordToDelete]); 
    
    // 2. Delete from Attendees
    $stmt = $pdo->prepare("DELETE FROM Attendees WHERE attendee_id = ?");
    $stmt->execute([$recordToDelete]);

    // 3. Delete from Seats (if needed)
    $stmt = $pdo->prepare("DELETE FROM Seats WHERE seat_id = ?");
    $stmt->execute([$recordToDelete]);

    echo "Deletion successful!";
} catch (Exception $e) {
    echo "Query failed: " . $e->getMessage();
}
*/




	// SQL QUERY’S RESULT SET IS RENDERED ON AN HTML TABLE

	$query = "SELECT
                Attendees.attendee_id,
                Attendees.firstName,
                Attendees.lastName,
                Attendees.contactNumber,
                Attendees.email,
                Tickets.ticket_id,
                Tickets.seat_id,
                Seats.section
              FROM Attendees
              JOIN Tickets ON Attendees.attendee_id = Tickets.attendee_id
              JOIN Seats ON Tickets.seat_id = Seats.seat_id
              ";

	 $stmt = $pdo->prepare($query);
	 $executeQuery = $stmt->execute();

	 if ($executeQuery) {
	 	$concertAttendees = $stmt->fetchAll();
	 }

	 else {
	 	echo "Query failed";
	 }

	?>
	
	<table>
		<tr>
			<th>First Name</th>
			<th>Last Name</th>            
            <th>Ticket ID</th>
            <th>Seat ID</th>
            <th>Section</th>
            <th>Contact Number</th>
            <th>Email Address</th>
		</tr>
		<?php foreach ($concertAttendees as $row) { ?>
		<tr>
			<td><?php echo $row['firstName']; ?></td>
			<td><?php echo $row['lastName']; ?></td>			
			<td><?php echo $row['ticket_id']; ?></td>
			<td><?php echo $row['seat_id']; ?></td>
			<td><?php echo $row['section']; ?></td>
			<td><?php echo $row['contactNumber']; ?></td>
			<td><?php echo $row['email']; ?></td>

		</tr>
		<?php } ?>
	</table> 


?>
</body>
</html>