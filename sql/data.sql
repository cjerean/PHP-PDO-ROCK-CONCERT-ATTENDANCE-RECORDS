CREATE TABLE Attendees (
    attendee_id INT AUTO_INCREMENT PRIMARY KEY,
    firstName VARCHAR(255) NOT NULL,
    lastName VARCHAR(255) NOT NULL,
    contactNumber VARCHAR(20) NOT NULL,
    email VARCHAR(255) NOT NULL
);

CREATE TABLE Seats (
    seat_id INT AUTO_INCREMENT PRIMARY KEY,
    seat_number VARCHAR(10) NOT NULL,
    section VARCHAR(50) NOT NULL
);

CREATE TABLE Tickets (
    ticket_id INT AUTO_INCREMENT PRIMARY KEY,
    attendee_id INT NOT NULL,
    seat_id INT NOT NULL,

    FOREIGN KEY (attendee_id) REFERENCES Attendees(attendee_id),
    FOREIGN KEY (seat_id) REFERENCES Seats(seat_id)
);


-- Insert sample data into the Attendees table
INSERT INTO Attendees (firstName, lastName, contactNumber, email) VALUES
('Gabbi', 'Larcher', '123-456-7890', 'gabbi.larcher@example.com'),
('Marcus', 'Delgado', '917-845-3321', 'marcus.delgado@example.com'),
('Lena', 'Cruz', '905-234-1187', 'lena.cruz@example.com'),
('Joshua', 'Reyes', '918-556-7721', 'joshua.reyes@example.com'),
('Ariana', 'Santos', '926-341-8890', 'ariana.santos@example.com'),
('Daniel', 'Flores', '934-665-2210', 'daniel.flores@example.com'),
('Sophia', 'Navarro', '912-778-4432', 'sophia.navarro@example.com'),
('Ethan', 'Mendoza', '945-112-6678', 'ethan.mendoza@example.com'),
('Isabella', 'Garcia', '933-908-5541', 'isabella.garcia@example.com'),
('Noah', 'Torres', '921-665-3320', 'noah.torres@example.com'),
('Mia', 'Ramos', '909-443-2219', 'mia.ramos@example.com'),
('Lucas', 'Aquino', '948-221-7743', 'lucas.aquino@example.com'),
('Amelia', 'Castillo', '936-555-1199', 'amelia.castillo@example.com'),
('James', 'Villanueva', '922-331-8877', 'james.villanueva@example.com'),
('Charlotte', 'Morales', '911-778-9901', 'charlotte.morales@example.com');

-- Insert sample data into the Seats table
INSERT INTO Seats (seat_number, section) VALUES
('A1', 'VIP'),
('A2', 'VIP'),
('A3', 'VIP'),
('A4', 'VIP'),
('A5', 'VIP'),
('B1', 'Regular'),
('B2', 'Regular'),
('B3', 'Regular'),
('B4', 'Regular'),
('B5', 'Regular'),
('C1', 'Economy'),
('C2', 'Economy'),
('C3', 'Economy'),
('C4', 'Economy'),
('C5', 'Economy');

-- Insert sample data into the Tickets table
INSERT INTO Tickets (attendee_id, seat_id) VALUES
(1, 1),
(2, 2),
(3, 3),
(4, 4),
(5, 5),
(6, 6),
(7, 7),
(8, 8),
(9, 9),
(10, 10),
(11, 11),
(12, 12),
(13, 13),
(14, 14),
(15, 15);