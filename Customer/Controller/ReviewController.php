<?php

session_start();

require_once __DIR__ . '/../Model/ReviewModel.php';
require_once __DIR__ . '/../Model/CustomerModel.php';
require_once __DIR__ . '/../Model/OrderModel.php';

class ReviewController
{
    private $reviewModel;
    private $customerModel;
    private $orderModel;

    public function __construct()
    {
        $this->reviewModel =
            new ReviewModel();

        $this->customerModel =
            new CustomerModel();

        $this->orderModel =
            new OrderModel();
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
     * Add review
     */
    public function create()
    {
        $this->checkLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: OrderController.php?action=history");
            exit();
        }

        $customerId =
            $this->getCustomerId();

        $foodId =
            intval($_POST['food_id'] ?? 0);

        $orderId =
            intval($_POST['order_id'] ?? 0);

        $rating =
            intval($_POST['rating'] ?? 0);

        $comment =
            trim($_POST['comment'] ?? '');

        /*
         * Validate rating
         */

        if (
            $foodId <= 0 ||
            $orderId <= 0 ||
            $rating < 1 ||
            $rating > 5
        ) {

            $_SESSION['error'] =
                "Invalid review information.";

            header("Location: OrderController.php?action=history");
            exit();
        }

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
         * Customer should only review
         * food from a completed order.
         */

        if ($order['status'] !== 'completed') {

            $_SESSION['error'] =
                "You can review food only after your order is completed.";

            header("Location: OrderController.php?action=history");
            exit();
        }

        /*
         * Check whether food exists
         * in this order.
         */

        $hasFood =
            $this->orderModel
                ->orderContainsFood(
                    $orderId,
                    $foodId
                );

        if (!$hasFood) {

            $_SESSION['error'] =
                "You cannot review this food.";

            header("Location: OrderController.php?action=history");
            exit();
        }

        /*
         * Prevent duplicate review
         */

        $existing =
            $this->reviewModel
                ->getCustomerFoodReview(
                    $customerId,
                    $foodId,
                    $orderId
                );

        if ($existing) {

            $_SESSION['error'] =
                "You have already reviewed this food.";

            header("Location: OrderController.php?action=history");
            exit();
        }

        $data = [

            'customer_id' => $customerId,

            'food_id' => $foodId,

            'order_id' => $orderId,

            'rating' => $rating,

            'comment' => $comment
        ];

        $result =
            $this->reviewModel
                ->createReview($data);

        if ($result) {

            $_SESSION['success'] =
                "Review submitted successfully.";

        } else {

            $_SESSION['error'] =
                "Unable to submit review.";
        }

        header("Location: OrderController.php?action=history");
        exit();
    }

    /*
     * View customer's reviews
     */
    public function myReviews()
    {
        $this->checkLogin();

        $customerId =
            $this->getCustomerId();

        $reviews =
            $this->reviewModel
                ->getCustomerReviews(
                    $customerId
                );

        require_once __DIR__ . '/../View/reviews.php';
    }

    /*
     * Delete review
     */
    public function delete()
    {
        $this->checkLogin();

        $customerId =
            $this->getCustomerId();

        $reviewId =
            intval($_POST['review_id'] ?? 0);

        if ($reviewId <= 0) {

            header("Location: ReviewController.php?action=myReviews");
            exit();
        }

        $result =
            $this->reviewModel
                ->deleteCustomerReview(
                    $reviewId,
                    $customerId
                );

        if ($result) {

            $_SESSION['success'] =
                "Review deleted.";

        } else {

            $_SESSION['error'] =
                "Unable to delete review.";
        }

        header("Location: ReviewController.php?action=myReviews");
        exit();
    }
}


/*
 * Request handler
 */

$controller =
    new ReviewController();

$action =
    $_GET['action'] ?? 'myReviews';

switch ($action) {

    case 'create':
        $controller->create();
        break;

    case 'delete':
        $controller->delete();
        break;

    case 'myReviews':
    default:
        $controller->myReviews();
        break;
}
