
<?php
/**
 * CIS 344 — Pharmacy Portal 2.0 (STUDENT STARTER)
 * Controller / routing layer. Complete the marked TODO actions.
 * The original project's templates are NOT included in these two PHP files.
 * Keep or create the referenced templates as part of your implementation.
 */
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
        } catch (Throwable $error) {
            // Starter-only error handler. Students should avoid displaying
            // sensitive DB details in production and implement user-friendly errors.
            http_response_code(500);
            error_log($error->getMessage());
            echo 'Unable to complete the request. Check the application log.';
        }
    }

    /** WORKING EXAMPLE: include the homepage template. */
    private function home(): void
    {
        include __DIR__ . '/templates/home.php';
    }

    /** WORKING EXAMPLE: call a DB method and pass rows to a template. */
    private function viewPrescriptions(): void
    {
        $prescriptions = $this->db->getAllPrescriptions();
        include __DIR__ . '/templates/viewPrescription.php';
    }

    /** PARTIAL EXAMPLE: validation + routing provided; DB insert is student work. */
    private function addPrescription(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            include __DIR__ . '/templates/addPrescription.php';
            return;
        }

        $patientUserName = trim((string) ($_POST['patient_username'] ?? ''));
        $medicationId = filter_var($_POST['medication_id'] ?? null, FILTER_VALIDATE_INT);
        $quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);
        $instructions = trim((string) ($_POST['dosage_instructions'] ?? ''));

        if ($patientUserName === '' || $medicationId === false || $medicationId < 1
            || $quantity === false || $quantity < 1) {
            http_response_code(400);
            echo 'Provide a patient username, valid medication ID, and positive quantity.';
            return;
        }

        // TODO: Complete PharmacyDatabase::addPrescription() so this works.

        try {
            $this->db->addPrescription(
                $patientUserName,
                $medicationId,
                $instructions,
                $quantity
            );

            header('Location: index.php?action=viewPrescription');
            exit;

        } catch (InvalidArgumentException | RuntimeException $error) {

            $errorMessage = $error->getMessage();

            include __DIR__ . '/templates/addPrescription.php';
        }
    }

    /** STUDENT TASK: finish each route and create the corresponding template. */
    private function viewInventory(): void
    {
        // TODO: Call medicationInventory() and display inventory rows.

        $inventory = $this->db->medicationInventory();

        include __DIR__ . '/templates/viewInventory.php';
    }

    private function addUser(): void
    {
        // TODO: Handle GET form + POST validation + addUser() + redirect.

        $errorMessage = '';
        $successMessage = '';

        // Display success message after registration.
        if (isset($_GET['success']) && $_GET['success'] === '1') {
            $successMessage = 'User registered successfully.';
        }

        // Display the registration form.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            include __DIR__ . '/templates/addUser.php';
            return;
        }

        // Retrieve submitted form values.
        $userName = trim((string) ($_POST['username'] ?? ''));
        $contactInfo = trim((string) ($_POST['contact_info'] ?? ''));
        $userType = trim((string) ($_POST['user_type'] ?? ''));

        // Validate form values.
        if ($userName === '' || $contactInfo === '') {

            $errorMessage = 'Username and contact information are required.';

        } elseif (!in_array($userType, ['patient', 'pharmacist'], true)) {

            $errorMessage = 'Please select a valid user type.';

        } else {

            try {
                $this->db->addUser(
                    $userName,
                    $contactInfo,
                    $userType
                );

                header('Location: index.php?action=addUser&success=1');
                exit;

            } catch (InvalidArgumentException | RuntimeException $error) {

                $errorMessage = $error->getMessage();
            }
        }

        include __DIR__ . '/templates/addUser.php';
    }

    private function patientHistory(): void
    {
        // TODO: Validate patient ID, call getPatientPrescriptionHistory(), display results.

        $history = [];
        $errorMessage = '';
        $patientId = null;

        // Retrieve the patient ID from the search form.
        if (isset($_GET['patient_id'])) {

            $patientId = filter_var(
                $_GET['patient_id'],
                FILTER_VALIDATE_INT
            );

            // Validate patient ID.
            if ($patientId === false || $patientId < 1) {

                $errorMessage = 'Please enter a valid patient ID.';

            } else {

                // Retrieve the patient's prescription history.
                $history = $this->db->getPatientPrescriptionHistory(
                    $patientId
                );
            }
        }

        include __DIR__ . '/templates/patientHistory.php';
    }

    private function lowStock(): void
    {
        // TODO: Validate threshold, call getLowStockMedications(), display results.

        $lowStockMedications = [];
        $errorMessage = '';

        // Default low-stock threshold is 10 units.
        $threshold = filter_var(
            $_GET['threshold'] ?? 10,
            FILTER_VALIDATE_INT
        );

        // Validate the threshold.
        if ($threshold === false || $threshold < 0) {

            $errorMessage = 'Threshold must be a non-negative integer.';

        } else {

            // Retrieve medications at or below the threshold.
            $lowStockMedications = $this->db->getLowStockMedications(
                $threshold
            );
        }

        include __DIR__ . '/templates/lowStock.php';
    }

    private function processSale(): void
    {
        // TODO: Handle GET form + POST validation; call processSale().

        $errorMessage = '';
        $successMessage = '';

        // Display success message after a completed sale.
        if (isset($_GET['success']) && $_GET['success'] === '1') {

            $successMessage = 'Sale completed successfully. Inventory has been updated.';
        }

        // Display the sale form.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            include __DIR__ . '/templates/processSale.php';
            return;
        }

        // Retrieve submitted sale information.
        $prescriptionId = filter_var(
            $_POST['prescription_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $quantitySold = filter_var(
            $_POST['quantity_sold'] ?? null,
            FILTER_VALIDATE_INT
        );

        // Validate prescription ID and quantity.
        if ($prescriptionId === false || $prescriptionId < 1
            || $quantitySold === false || $quantitySold < 1) {

            $errorMessage = 'Enter a valid prescription ID and positive quantity.';

        } else {

            // TODO: Show success/failure and demonstrate insufficient-stock rollback.

            try {

                // Call the transactional stored procedure.
                $this->db->processSale(
                    $prescriptionId,
                    $quantitySold
                );

                header('Location: index.php?action=processSale&success=1');
                exit;

            } catch (InvalidArgumentException | RuntimeException $error) {

                // The stored procedure handles transaction rollback.
                $errorMessage = $error->getMessage();
            }
        }

        include __DIR__ . '/templates/processSale.php';
    }
}

$portal = new PharmacyPortal();
$portal->handleRequest();
