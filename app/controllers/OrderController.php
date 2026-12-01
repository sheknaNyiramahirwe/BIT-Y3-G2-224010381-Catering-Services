<?php
class OrderController
{
    private $orders;

    public function __construct(PDO $pdo)
    {
        $this->orders = new Order($pdo);
    }

    public function index($staff, $userId)
    {
        return $staff ? $this->orders->allForStaff() : $this->orders->allForClient($userId);
    }

    public function show($id, $staff, $userId)
    {
        return $staff ? $this->orders->findForStaff($id) : $this->orders->findPendingForClient($id, $userId);
    }

    public function updatePending($orderId, $clientId, $menuId, $eventDate, $plates, $total, $userId)
    {
        return $this->orders->updatePendingForClient($orderId, $clientId, $menuId, $eventDate, $plates, $total, $userId);
    }

    public function deletePending($orderId, $userId)
    {
        return $this->orders->deletePendingForClient($orderId, $userId);
    }
}
