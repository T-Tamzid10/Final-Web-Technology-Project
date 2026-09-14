<?php

session_start();

require_once __DIR__ . '/../Model/CustomerModel.php';
require_once __DIR__ . '/../Model/OrderModel.php';
require_once __DIR__ . '/../Model/ReservationModel.php';
require_once __DIR__ . '/../Model/CartModel.php';

class CustomerController
{
    private $customerModel;
    private $orderModel;
    private $reservationModel;
    private $cartModel;

    public function __construct()
    {
        $this->customerModel = new CustomerModel();
        $this->orderModel = new OrderModel();
        $this->reservationModel = new ReservationModel();
        $this->cartModel = new CartModel();
    }

    /*
     * Check whether customer is logged in
     */
    private function checkLogin()
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: ../../Login/View/login.php");
            exit();
        }

        if (
            isset($_SESSION['role']) &&
            $_SESSION['role'] !== 'customer'
        ) {
            header("Location: ../../Login/View/login.php");
            exit();
        }
    }

    /*
     * Customer dashboard
     */
    public function dashboard()
    {
        $this->checkLogin();

        $userId = $_SESSION['user_id'];

        $customer = $this->customerModel->getCustomerByUserId($userId);

        $orders = $this->orderModel->getCustomerOrders($customer['customer_id']);

        $reservations =
            $this->reservationModel
                ->getCustomerReservations($customer['customer_id']);

        $cart =
            $this->cartModel
                ->getCartByCustomer($customer['customer_id']);

        require_once __DIR__ . '/../View/index.php';
    }

    /*
     * Display profile
     */
    public function profile()
    {
        $this->checkLogin();

        $userId = $_SESSION['user_id'];

        $customer =
            $this->customerModel
                ->getCustomerByUserId($userId);

        require_once __DIR__ . '/../View/profile.php';
    }

    /*
     * Update profile
     */
    public function updateProfile()
    {
        $this->checkLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: CustomerController.php?action=profile");
            exit();
        }

        $userId = $_SESSION['user_id'];

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $dateOfBirth = $_POST['date_of_birth'] ?? null;

        if ($name === '' || $email === '') {
            $_SESSION['error'] = "Name and email are required.";

            header("Location: CustomerController.php?action=profile");
            exit();
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = "Invalid email address.";

            header("Location: CustomerController.php?action=profile");
            exit();
        }

        $result =
            $this->customerModel->updateProfile(
                $userId,
                $name,
                $email,
                $phone,
                $dateOfBirth
            );

        if ($result) {
            $_SESSION['success'] = "Profile updated successfully.";
        } else {
            $_SESSION['error'] = "Unable to update profile.";
        }

        header("Location: CustomerController.php?action=profile");
        exit();
    }

    /*
     * Change password
     */
    public function changePassword()
    {
        $this->checkLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: CustomerController.php?action=profile");
            exit();
        }

        $userId = $_SESSION['user_id'];

        $currentPassword =
            $_POST['current_password'] ?? '';

        $newPassword =
            $_POST['new_password'] ?? '';

        $confirmPassword =
            $_POST['confirm_password'] ?? '';

        if (
            $currentPassword === '' ||
            $newPassword === '' ||
            $confirmPassword === ''
        ) {
            $_SESSION['error'] =
                "All password fields are required.";

            header("Location: CustomerController.php?action=profile");
            exit();
        }

        if ($newPassword !== $confirmPassword) {
            $_SESSION['error'] =
                "New passwords do not match.";

            header("Location: CustomerController.php?action=profile");
            exit();
        }

        if (strlen($newPassword) < 6) {
            $_SESSION['error'] =
                "Password must contain at least 6 characters.";

            header("Location: CustomerController.php?action=profile");
            exit();
        }

        $result =
            $this->customerModel->changePassword(
                $userId,
                $currentPassword,
                $newPassword
            );

        if ($result) {
            $_SESSION['success'] =
                "Password changed successfully.";
        } else {
            $_SESSION['error'] =
                "Current password is incorrect.";
        }

        header("Location: CustomerController.php?action=profile");
        exit();
    }
}


/*
 * Handle request
 */

$controller = new CustomerController();

$action = $_GET['action'] ?? 'dashboard';

switch ($action) {

    case 'profile':
        $controller->profile();
        break;

    case 'updateProfile':
        $controller->updateProfile();
        break;

    case 'changePassword':
        $controller->changePassword();
        break;

    case 'dashboard':
    default:
        $controller->dashboard();
        break;
}