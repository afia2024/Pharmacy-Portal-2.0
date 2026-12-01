

<?php
/**
 * CIS 344 — Pharmacy Portal 2.0
 * Database access layer.
 * Uses fictional patient information only.
 */

class PharmacyDatabase
{
    private mysqli $connection;

    public function __construct()
    {
        $host = '127.0.0.1';
        $port = 3306;
        $name = 'pharmacy_portal_db';
        $user = 'root';
        $password = '';

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        $this->connection = mysqli_init();

        $this->connection->options(
            MYSQLI_OPT_CONNECT_TIMEOUT, 5
        );

        $this->connection->real_connect(
            $host, $user, $password, $name, $port
        );

        $this->connection->set_charset('utf8mb4');
    }

    /** Retrieve all prescriptions. */
    public function getAllPrescriptions(): array
    {
        $sql = 'SELECT p.prescriptionId, p.userId,
                       p.medicationId, m.medicationName,
                       p.prescribedDate,
                       p.dosageInstructions,
                       p.quantity, p.refillCount
                FROM Prescriptions AS p
                INNER JOIN Medications AS m
                    ON m.medicationId = p.medicationId
                ORDER BY p.prescribedDate DESC';

        return $this->connection
            ->query($sql)
            ->fetch_all(MYSQLI_ASSOC);
    }

    /** Find a patient by username. */
    public function findPatientByUsername(string $userName): ?array
    {
        $stmt = $this->connection->prepare(
            "SELECT userId, userName, contactInfo, userType
             FROM Users
             WHERE userName = ? AND userType = 'patient'"
        );

        $stmt->bind_param('s', $userName);
        $stmt->execute();

        $row = $stmt->get_result()->fetch_assoc();

        $stmt->close();

        return $row ?: null;
    }

    /** STUDENT TASK 1: Create a prescription. */
    public function addPrescription(
        string $patientUserName,
        int $medicationId,
        string $dosageInstructions,
        int $quantity
    ): int {

        $patientUserName = trim($patientUserName);
        $dosageInstructions = trim($dosageInstructions);

        if ($quantity <= 0) {
            throw new InvalidArgumentException(
                'Quantity must be greater than zero.'
            );
        }

        if ($medicationId <= 0) {
            throw new InvalidArgumentException(
                'Invalid medication ID.'
            );
        }

        if ($dosageInstructions === '') {
            throw new InvalidArgumentException(
                'Dosage instructions are required.'
            );
        }

        $patient = $this->findPatientByUsername(
            $patientUserName
        );

        if (!$patient) {
            throw new InvalidArgumentException(
                'Patient does not exist.'
            );
        }

        $check = $this->connection->prepare(
            'SELECT medicationId
             FROM Medications
             WHERE medicationId = ?'
        );

        $check->bind_param('i', $medicationId);
        $check->execute();

        $medication = $check->get_result()->fetch_assoc();

        $check->close();

        if (!$medication) {
            throw new InvalidArgumentException(
                'Medication does not exist.'
            );
        }

        $userId = (int)$patient['userId'];

        $stmt = $this->connection->prepare(
            'INSERT INTO Prescriptions
             (userId, medicationId, prescribedDate,
              dosageInstructions, quantity, refillCount)
             VALUES (?, ?, CURDATE(), ?, ?, 0)'
        );

        $stmt->bind_param(
            'iisi',
            $userId,
            $medicationId,
            $dosageInstructions,
            $quantity
        );

        $stmt->execute();

        $prescriptionId = (int)$stmt->insert_id;

        $stmt->close();

        return $prescriptionId;
    }

    /** STUDENT TASK 2: Add a new user. */
    public function addUser(
        string $userName,
        string $contactInfo,
        string $userType
    ): int {

        $userName = trim($userName);
        $contactInfo = trim($contactInfo);
        $userType = strtolower(trim($userType));

        if ($userName === '') {
            throw new InvalidArgumentException(
                'Username is required.'
            );
        }

        if ($contactInfo === '') {
            throw new InvalidArgumentException(
                'Contact information is required.'
            );
        }

        if (!in_array(
            $userType,
            ['patient', 'pharmacist'],
            true
        )) {
            throw new InvalidArgumentException(
                'User type must be patient or pharmacist.'
            );
        }

        $stmt = $this->connection->prepare(
            'INSERT INTO Users
             (userName, contactInfo, userType)
             VALUES (?, ?, ?)'
        );

        $stmt->bind_param(
            'sss',
            $userName,
            $contactInfo,
            $userType
        );

        try {
            $stmt->execute();

            return (int)$stmt->insert_id;

        } catch (mysqli_sql_exception $e) {

            if ($e->getCode() === 1062) {
                throw new InvalidArgumentException(
                    'Username already exists.'
                );
            }

            throw $e;

        } finally {
            $stmt->close();
        }
    }

    /** STUDENT TASK 3: Display medication inventory. */
    public function medicationInventory(): array
    {
        $sql = 'SELECT *
                FROM MedicationInventoryView
                ORDER BY medicationName ASC';

        return $this->connection
            ->query($sql)
            ->fetch_all(MYSQLI_ASSOC);
    }

    /** STUDENT TASK 4: Patient prescription history. */
    public function getPatientPrescriptionHistory(
        int $patientId
    ): array {

        if ($patientId <= 0) {
            throw new InvalidArgumentException(
                'Invalid patient ID.'
            );
        }

        $stmt = $this->connection->prepare(
            "SELECT p.prescriptionId,
                    p.userId,
                    u.userName,
                    p.medicationId,
                    m.medicationName,
                    m.dosage,
                    p.prescribedDate,
                    p.dosageInstructions,
                    p.quantity,
                    p.refillCount
             FROM Prescriptions AS p
             INNER JOIN Users AS u
                ON p.userId = u.userId
             INNER JOIN Medications AS m
                ON p.medicationId = m.medicationId
             WHERE p.userId = ?
                AND u.userType = 'patient'
             ORDER BY p.prescribedDate DESC"
        );

        $stmt->bind_param('i', $patientId);
        $stmt->execute();

        $rows = $stmt->get_result()
            ->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

        return $rows;
    }

    /** STUDENT TASK 5: Low-stock medications. */
    public function getLowStockMedications(
        int $threshold
    ): array {

        if ($threshold < 0) {
            throw new InvalidArgumentException(
                'Threshold cannot be negative.'
            );
        }

        $stmt = $this->connection->prepare(
            'SELECT m.medicationId,
                    m.medicationName,
                    m.dosage,
                    m.manufacturer,
                    i.quantityAvailable
             FROM Medications AS m
             INNER JOIN Inventory AS i
                ON m.medicationId = i.medicationId
             WHERE i.quantityAvailable <= ?
             ORDER BY i.quantityAvailable ASC'
        );

        $stmt->bind_param('i', $threshold);
        $stmt->execute();

        $rows = $stmt->get_result()
            ->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

        return $rows;
    }

    /** STUDENT TASK 6: Process a sale. */
    public function processSale(
        int $prescriptionId,
        int $quantitySold
    ): void {

        if ($prescriptionId <= 0) {
            throw new InvalidArgumentException(
                'Invalid prescription ID.'
            );
        }

        if ($quantitySold <= 0) {
            throw new InvalidArgumentException(
                'Quantity sold must be greater than zero.'
            );
        }

        $stmt = $this->connection->prepare(
            'CALL ProcessSale(?, ?)'
        );

        $stmt->bind_param(
            'ii',
            $prescriptionId,
            $quantitySold
        );

        try {

            $stmt->execute();

            while ($stmt->more_results()) {
                $stmt->next_result();
            }

        } catch (mysqli_sql_exception $e) {

            if ($e->getSqlState() === '45000') {
                throw new InvalidArgumentException(
                    'Sale rejected: invalid prescription or insufficient inventory.'
                );
            }

            throw $e;

        } finally {
            $stmt->close();
        }
    }
}
