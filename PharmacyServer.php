<?php

require_once __DIR__ . '/PharmacyDatabase.php';

class PharmacyPortal
{
    private PharmacyDatabase $db;

    public function __construct()
    {
        $this->db = new PharmacyDatabase();
    }

    public function handleRequest(): void
    {
        $action = $_GET['action'] ?? 'home';

        try {
            switch ($action) {

                case 'addPrescription':
                    $this->addPrescription();
                    break;

                case 'viewPrescription':
                    $this->viewPrescriptions();
                    break;

                case 'viewInventory':
                    $this->viewInventory();
                    break;

                case 'addUser':
                    $this->addUser();
                    break;

                case 'patientHistory':
                    $this->patientHistory();
                    break;

                case 'lowStock':
                    $this->lowStock();
                    break;

                case 'processSale':
                    $this->processSale();
                    break;

                default:
                    $this->home();
            }

        } catch (InvalidArgumentException $error) {

            http_response_code(400);

            echo '<h2>Request unsuccessful</h2>';
            echo '<p>' .
                htmlspecialchars($error->getMessage()) .
                '</p>';

            echo '<a href="index.php">Return Home</a>';

        } catch (Throwable $error) {

            http_response_code(500);
            error_log($error->getMessage());

            echo '<h2>Unable to complete request.</h2>';
            echo '<p>Please check the application log.</p>';
            echo '<a href="index.php">Return Home</a>';
        }
    }

    private function home(): void
    {
        include __DIR__ . '/templates/home.php';
    }

    private function viewPrescriptions(): void
    {
        $prescriptions = $this->db->getAllPrescriptions();

        include __DIR__ . '/templates/viewPrescription.php';
    }

    private function addPrescription(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $patientUserName = trim(
                $_POST['patient_username'] ?? ''
            );

            $medicationId = filter_var(
                $_POST['medication_id'] ?? '',
                FILTER_VALIDATE_INT
            );

            $quantity = filter_var(
                $_POST['quantity'] ?? '',
                FILTER_VALIDATE_INT
            );

            $instructions = trim(
                $_POST['dosage_instructions'] ?? ''
            );

            if (
                $patientUserName === '' ||
                !$medicationId ||
                $medicationId < 1 ||
                !$quantity ||
                $quantity < 1 ||
                $instructions === ''
            ) {
                throw new InvalidArgumentException(
                    'Please complete all prescription fields.'
                );
            }

            $this->db->addPrescription(
                $patientUserName,
                $medicationId,
                $instructions,
                $quantity
            );

            header(
                'Location: index.php?action=viewPrescription'
            );

            exit;
        }

        include __DIR__ . '/templates/addPrescription.php';
    }

    private function viewInventory(): void
    {
        $inventory = $this->db->medicationInventory();

        include __DIR__ . '/templates/viewInventory.php';
    }

    private function addUser(): void
    {
        $message = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $userName = trim(
                $_POST['username'] ?? ''
            );

            $contactInfo = trim(
                $_POST['contact_info'] ?? ''
            );

            $userType = trim(
                $_POST['user_type'] ?? ''
            );

            $this->db->addUser(
                $userName,
                $contactInfo,
                $userType
            );

            header(
                'Location: index.php?action=addUser&success=1'
            );

            exit;
        }

        if (isset($_GET['success'])) {
            $message = 'User added successfully!';
        }

        include __DIR__ . '/templates/addUser.php';
    }

    private function patientHistory(): void
    {
        $history = [];
        $patientId = '';

        if (isset($_GET['patient_id'])) {

            $patientId = filter_var(
                $_GET['patient_id'],
                FILTER_VALIDATE_INT
            );

            if (!$patientId || $patientId < 1) {
                throw new InvalidArgumentException(
                    'Please enter a valid patient ID.'
                );
            }

            $history = $this->db
                ->getPatientPrescriptionHistory($patientId);
        }

        include __DIR__ . '/templates/patientHistory.php';
    }

    private function lowStock(): void
    {
        $threshold = filter_var(
            $_GET['threshold'] ?? 10,
            FILTER_VALIDATE_INT
        );

        if ($threshold === false || $threshold < 0) {
            throw new InvalidArgumentException(
                'Please enter a valid stock threshold.'
            );
        }

        $medications = $this->db
            ->getLowStockMedications($threshold);

        include __DIR__ . '/templates/lowStock.php';
    }

    private function processSale(): void
    {
        $message = '';
        $errorMessage = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $prescriptionId = filter_var(
                $_POST['prescription_id'] ?? '',
                FILTER_VALIDATE_INT
            );

            $quantitySold = filter_var(
                $_POST['quantity_sold'] ?? '',
                FILTER_VALIDATE_INT
            );

            try {

                if (
                    !$prescriptionId ||
                    $prescriptionId < 1 ||
                    !$quantitySold ||
                    $quantitySold < 1
                ) {
                    throw new InvalidArgumentException(
                        'Enter a valid prescription ID and quantity.'
                    );
                }

                $this->db->processSale(
                    $prescriptionId,
                    $quantitySold
                );

                header(
                    'Location: index.php?action=processSale&success=1'
                );

                exit;

            } catch (InvalidArgumentException $error) {

                $errorMessage = $error->getMessage();
            }
        }

        if (isset($_GET['success'])) {
            $message = 'Sale processed successfully!';
        }

        include __DIR__ . '/templates/processSale.php';
    }
}

try {

    $portal = new PharmacyPortal();
    $portal->handleRequest();

} catch (Throwable $error) {

    http_response_code(500);

    error_log($error->getMessage());

    echo '<h2>Database connection failed.</h2>';
    echo '<p>Check MySQL, database name and port.</p>';
}