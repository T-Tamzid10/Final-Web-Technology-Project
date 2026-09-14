<?php

session_start();

require_once __DIR__ . '/../Model/ReservationModel.php';
require_once __DIR__ . '/../Model/CustomerModel.php';

class ReservationController
{
    private $reservationModel;
    private $customerModel;

    public function __construct()
    {
        $this->reservationModel =
            new ReservationModel();

        $this->customerModel =
            new CustomerModel();
    }

    /*
     * Login check
     */
    private function checkLogin()
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: ../../Login/View/login.php");
            exit();
        }
    }

    /*
     * Get customer
     */
    private function getCustomer()
    {
        return $this->customerModel
            ->getCustomerByUserId(
                $_SESSION['user_id']
            );
    }

    /*
     * Display reservation page
     */
    public function index()
    {
        $this->checkLogin();

        $customer =
            $this->getCustomer();

        $reservations =
            $this->reservationModel
                ->getCustomerReservations(
                    $customer['customer_id']
                );

        require_once __DIR__ . '/../View/reservations.php';
    }

    /*
     * Create reservation
     */
    public function create()
    {
        $this->checkLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: ReservationController.php?action=index");
            exit();
        }

        $customer =
            $this->getCustomer();

        $customerId =
            $customer['customer_id'];

        $name =
            trim($_POST['name'] ?? '');

        $date =
            $_POST['date'] ?? '';

        $time =
            $_POST['time'] ?? '';

        $guests =
            intval($_POST['guests'] ?? 0);

        $specialRequest =
            trim(
                $_POST['special_request'] ?? ''
            );

        /*
         * Validation
         */

        if (
            $name === '' ||
            $date === '' ||
            $time === '' ||
            $guests <= 0
        ) {

            $_SESSION['error'] =
                "Please complete all reservation fields.";

            header("Location: ReservationController.php?action=index");
            exit();
        }

        /*
         * Prevent past reservation
         */

        $reservationDateTime =
            strtotime(
                $date . ' ' . $time
            );

        if (
            $reservationDateTime === false ||
            $reservationDateTime < time()
        ) {

            $_SESSION['error'] =
                "Please select a future date and time.";

            header("Location: ReservationController.php?action=index");
            exit();
        }

        /*
         * Check availability
         */

        $available =
            $this->reservationModel
                ->checkAvailability(
                    $date,
                    $time,
                    $guests
                );

        if (!$available) {

            $_SESSION['error'] =
                "No table is available at the selected time.";

            header("Location: ReservationController.php?action=index");
            exit();
        }

        /*
         * Create reservation
         */

        $data = [

            'customer_id' => $customerId,

            'name' => $name,

            'reservation_date' => $date,

            'reservation_time' => $time,

            'guests' => $guests,

            'special_request' => $specialRequest,

            'status' => 'pending'
        ];

        $result =
            $this->reservationModel
                ->createReservation($data);

        if ($result) {

            $_SESSION['success'] =
                "Reservation request submitted successfully.";

        } else {

            $_SESSION['error'] =
                "Unable to create reservation.";
        }

        header("Location: ReservationController.php?action=index");
        exit();
    }

    /*
     * Cancel reservation
     */
    public function cancel()
    {
        $this->checkLogin();

        $customer =
            $this->getCustomer();

        $reservationId =
            intval($_POST['reservation_id'] ?? 0);

        if ($reservationId <= 0) {

            header("Location: ReservationController.php?action=index");
            exit();
        }

        $reservation =
            $this->reservationModel
                ->getReservationById(
                    $reservationId
                );

        /*
         * Customer can only cancel
         * their own reservation.
         */

        if (
            !$reservation ||
            $reservation['customer_id']
            != $customer['customer_id']
        ) {

            $_SESSION['error'] =
                "Invalid reservation.";

            header("Location: ReservationController.php?action=index");
            exit();
        }

        $result =
            $this->reservationModel
                ->cancelReservation(
                    $reservationId
                );

        if ($result) {

            $_SESSION['success'] =
                "Reservation cancelled.";

        } else {

            $_SESSION['error'] =
                "Unable to cancel reservation.";
        }

        header("Location: ReservationController.php?action=index");
        exit();
    }
}


/*
 * Request handler
 */

$controller =
    new ReservationController();

$action =
    $_GET['action'] ?? 'index';

switch ($action) {

    case 'create':
        $controller->create();
        break;

    case 'cancel':
        $controller->cancel();
        break;

    case 'index':
    default:
        $controller->index();
        break;
}
