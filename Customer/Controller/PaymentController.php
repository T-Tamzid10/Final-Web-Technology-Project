<?php

session_start();

require_once __DIR__ . '/../Model/PaymentModel.php';
require_once __DIR__ . '/../Model/OrderModel.php';
require_once __DIR__ . '/../Model/CustomerModel.php';

class PaymentController
{
    private $paymentModel;
    private $orderModel;
    private $customerModel;

    public function __construct()
    {
        $this->paymentModel = new PaymentModel();
        $this->orderModel = new OrderModel();
        $this->customerModel = new CustomerModel();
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
     * Get customer ID
     */
    private function getCustomerId()
    {
        $customer =
            $this->customerModel
                ->getCustomerByUserId(
                    $_SESSION['user_id']
                );

        return $customer['customer_id'];
    }

    /*
     * Process payment
     */
    public function process()
    {
        $this->checkLogin();

        $orderId =
            intval($_SESSION['order_id'] ?? 0);

        $paymentMethod =
            $_SESSION['payment_method']
            ?? 'cash';

        if ($orderId <= 0) {

            $_SESSION['error'] =
                "Invalid order.";

            header("Location: CartController.php?action=index");
            exit();
        }

        $customerId =
            $this->getCustomerId();

        /*
         * Verify order belongs to customer
         */

        $order =
            $this->orderModel
                ->getOrderById($orderId);

        if (
            !$order ||
            $order['customer_id'] != $customerId
        ) {

            $_SESSION['error'] =
                "Invalid order.";

            header("Location: OrderController.php?action=history");
            exit();
        }

        /*
         * Cash payment
         */

        if ($paymentMethod === 'cash') {

            $paymentData = [

                'order_id' => $orderId,

                'payment_method' => 'cash',

                'amount' => $order['total_amount'],

                'payment_status' => 'pending'
            ];

            $this->paymentModel
                ->createPayment($paymentData);

            unset($_SESSION['order_id']);
            unset($_SESSION['payment_method']);

            $_SESSION['success'] =
                "Order placed successfully. Payment will be collected on delivery.";

            header("Location: OrderController.php?action=history");
            exit();
        }

        /*
         * Card / mobile payment
         *
         * For now we create a pending
         * payment record.
         */

        $paymentData = [

            'order_id' => $orderId,

            'payment_method' => $paymentMethod,

            'amount' => $order['total_amount'],

            'payment_status' => 'pending'
        ];

        $paymentId =
            $this->paymentModel
                ->createPayment($paymentData);

        unset($_SESSION['order_id']);
        unset($_SESSION['payment_method']);

        if ($paymentId) {

            $_SESSION['success'] =
                "Payment request created successfully.";

        } else {

            $_SESSION['error'] =
                "Payment could not be processed.";
        }

        header("Location: OrderController.php?action=history");
        exit();
    }

    /*
     * View payment status
     */
    public function status()
    {
        $this->checkLogin();

        $orderId =
            intval($_GET['order_id'] ?? 0);

        $customerId =
            $this->getCustomerId();

        $order =
            $this->orderModel
                ->getOrderById($orderId);

        if (
            !$order ||
            $order['customer_id'] != $customerId
        ) {

            $_SESSION['error'] =
                "Invalid order.";

            header("Location: OrderController.php?action=history");
            exit();
        }

        $payment =
            $this->paymentModel
                ->getPaymentByOrderId($orderId);

        require_once __DIR__ . '/../View/payment-status.php';
    }
}


/*
 * Request handler
 */

$controller = new PaymentController();

$action =
    $_GET['action'] ?? 'process';

switch ($action) {

    case 'process':
        $controller->process();
        break;

    case 'status':
        $controller->status();
        break;
}