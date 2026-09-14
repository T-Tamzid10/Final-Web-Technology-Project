<?php

session_start();

require_once __DIR__ . '/../Model/OrderModel.php';
require_once __DIR__ . '/../Model/CartModel.php';
require_once __DIR__ . '/../Model/CustomerModel.php';
require_once __DIR__ . '/../Model/FoodModel.php';

class OrderController
{
    private $orderModel;
    private $cartModel;
    private $customerModel;
    private $foodModel;

    public function __construct()
    {
        $this->orderModel = new OrderModel();
        $this->cartModel = new CartModel();
        $this->customerModel = new CustomerModel();
        $this->foodModel = new FoodModel();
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
     * Customer ID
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
     * Checkout page
     */
    public function checkout()
    {
        $this->checkLogin();

        $customerId =
            $this->getCustomerId();

        $cartItems =
            $this->cartModel
                ->getCartItems($customerId);

        if (empty($cartItems)) {

            $_SESSION['error'] =
                "Your cart is empty.";

            header("Location: CartController.php?action=index");
            exit();
        }

        $subtotal =
            $this->cartModel
                ->calculateCartTotal($customerId);

        $deliveryFee = 60;
        $tax = round($subtotal * 0.05);

        $total =
            $subtotal +
            $deliveryFee +
            $tax;

        require_once __DIR__ . '/../View/checkout.php';
    }

    /*
     * Place order
     */
    public function placeOrder()
    {
        $this->checkLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: OrderController.php?action=checkout");
            exit();
        }

        $customerId =
            $this->getCustomerId();

        $name =
            trim($_POST['name'] ?? '');

        $phone =
            trim($_POST['phone'] ?? '');

        $email =
            trim($_POST['email'] ?? '');

        $address =
            trim($_POST['address'] ?? '');

        $orderType =
            $_POST['order_type'] ?? 'delivery';

        $paymentMethod =
            $_POST['payment'] ?? 'cash';

        /*
         * Validation
         */

        if (
            $name === '' ||
            $phone === '' ||
            $email === '' ||
            $address === ''
        ) {

            $_SESSION['error'] =
                "Please fill in all required fields.";

            header("Location: OrderController.php?action=checkout");
            exit();
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

            $_SESSION['error'] =
                "Invalid email address.";

            header("Location: OrderController.php?action=checkout");
            exit();
        }

        if (
            !in_array(
                $orderType,
                ['delivery', 'pickup']
            )
        ) {
            $_SESSION['error'] =
                "Invalid order type.";

            header("Location: OrderController.php?action=checkout");
            exit();
        }

        if (
            !in_array(
                $paymentMethod,
                ['cash', 'card', 'mobile']
            )
        ) {
            $_SESSION['error'] =
                "Invalid payment method.";

            header("Location: OrderController.php?action=checkout");
            exit();
        }

        /*
         * Get cart
         */

        $cartItems =
            $this->cartModel
                ->getCartItems($customerId);

        if (empty($cartItems)) {

            $_SESSION['error'] =
                "Your cart is empty.";

            header("Location: CartController.php?action=index");
            exit();
        }

        /*
         * Calculate total
         */

        $subtotal =
            $this->cartModel
                ->calculateCartTotal($customerId);

        $deliveryFee =
            ($orderType === 'delivery')
            ? 60
            : 0;

        $tax =
            round($subtotal * 0.05);

        $total =
            $subtotal +
            $deliveryFee +
            $tax;

        /*
         * Create order
         */

        $orderData = [

            'customer_id' => $customerId,

            'name' => $name,

            'phone' => $phone,

            'email' => $email,

            'address' => $address,

            'order_type' => $orderType,

            'subtotal' => $subtotal,

            'delivery_fee' => $deliveryFee,

            'tax' => $tax,

            'total_amount' => $total,

            'status' => 'pending'
        ];

        $orderId =
            $this->orderModel
                ->createOrder($orderData);

        if (!$orderId) {

            $_SESSION['error'] =
                "Unable to place order.";

            header("Location: OrderController.php?action=checkout");
            exit();
        }

        /*
         * Create order items
         */

        foreach ($cartItems as $item) {

            $this->orderModel
                ->createOrderItem(
                    $orderId,
                    $item['food_id'],
                    $item['quantity'],
                    $item['price']
                );
        }

        /*
         * Clear cart
         */

        $this->cartModel
            ->clearCart($customerId);

        /*
         * Save payment method temporarily
         */

        $_SESSION['order_id'] =
            $orderId;

        $_SESSION['payment_method'] =
            $paymentMethod;

        /*
         * Redirect to payment controller
         */

        header(
            "Location: PaymentController.php?action=process"
        );

        exit();
    }

    /*
     * Customer order history
     */
    public function history()
    {
        $this->checkLogin();

        $customerId =
            $this->getCustomerId();

        $orders =
            $this->orderModel
                ->getCustomerOrders($customerId);

        require_once __DIR__ . '/../View/orders.php';
    }

    /*
     * Order details
     */
    public function details()
    {
        $this->checkLogin();

        $customerId =
            $this->getCustomerId();

        $orderId =
            intval($_GET['id'] ?? 0);

        if ($orderId <= 0) {
            header("Location: OrderController.php?action=history");
            exit();
        }

        $order =
            $this->orderModel
                ->getOrderById($orderId);

        /*
         * Security:
         * Customer can only view own order.
         */

        if (
            !$order ||
            $order['customer_id'] != $customerId
        ) {

            $_SESSION['error'] =
                "Order not found.";

            header("Location: OrderController.php?action=history");
            exit();
        }

        $orderItems =
            $this->orderModel
                ->getOrderItems($orderId);

        require_once __DIR__ . '/../View/order-details.php';
    }

    /*
     * Track order
     */
    public function track()
    {
        $this->checkLogin();

        $customerId =
            $this->getCustomerId();

        $orderId =
            intval($_GET['id'] ?? 0);

        $order =
            $this->orderModel
                ->getOrderById($orderId);

        if (
            !$order ||
            $order['customer_id'] != $customerId
        ) {
            header("Location: OrderController.php?action=history");
            exit();
        }

        require_once __DIR__ . '/../View/order-tracking.php';
    }
}


/*
 * Request handler
 */

$controller = new OrderController();

$action =
    $_GET['action'] ?? 'history';

switch ($action) {

    case 'checkout':
        $controller->checkout();
        break;

    case 'placeOrder':
        $controller->placeOrder();
        break;

    case 'details':
        $controller->details();
        break;

    case 'track':
        $controller->track();
        break;

    case 'history':
    default:
        $controller->history();
        break;
}
