<?php
require_once 'models/Review.php';

class ReviewPageController
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function index()
    {
        $reviewModel = new Review($this->pdo);

        $allReviews = $reviewModel->getPublishedReviews();
        $summary = $reviewModel->getReviewSummary();

        $featuredReviews = array_slice($allReviews, 0, 3);
        $reviewList = array_slice($allReviews, 3);

        global $data;
        $data['title'] = 'Đánh giá khách hàng';
        $data['featuredReviews'] = $featuredReviews;
        $data['reviewList'] = $reviewList;
        $data['reviewSummary'] = $summary;

        return 'views/customer/reviews.php';
    }
}
