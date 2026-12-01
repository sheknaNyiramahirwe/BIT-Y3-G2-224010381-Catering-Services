<?php
class Order extends CateringModel
{
    public function allForStaff()
    {
        return $this->fetchAll('SELECT o.*, c.full_name AS client_name, m.name AS menu_name FROM orders o JOIN clients c ON c.client_id = o.client_id JOIN menus m ON m.menu_id = o.menu_id ORDER BY o.event_date DESC');
    }

    public function allForClient($userId)
    {
        return $this->fetchAll('SELECT o.*, c.full_name AS client_name, m.name AS menu_name FROM orders o JOIN clients c ON c.client_id = o.client_id JOIN menus m ON m.menu_id = o.menu_id WHERE c.user_id = ? ORDER BY o.event_date DESC', [$userId]);
    }

    public function findForStaff($id)
    {
        return $this->fetchOne('SELECT * FROM orders WHERE order_id = ?', [$id]);
    }

    public function findPendingForClient($id, $userId)
    {
        return $this->fetchOne('SELECT * FROM orders WHERE order_id = ? AND status = "pending" AND client_id IN (SELECT client_id FROM clients WHERE user_id = ?)', [$id, $userId]);
    }

    public function updatePendingForClient($orderId, $clientId, $menuId, $eventDate, $plates, $total, $userId)
    {
        $statement = $this->pdo->prepare('UPDATE orders SET client_id = ?, menu_id = ?, event_date = ?, plates = ?, total = ? WHERE order_id = ? AND status = "pending" AND client_id IN (SELECT client_id FROM clients WHERE user_id = ?)');
        $statement->execute([$clientId, $menuId, $eventDate, $plates, $total, $orderId, $userId]);
        return $statement->rowCount() || $this->findPendingForClient($orderId, $userId) !== null;
    }

    public function deletePendingForClient($orderId, $userId)
    {
        $statement = $this->pdo->prepare('DELETE FROM orders WHERE order_id = ? AND status = "pending" AND client_id IN (SELECT client_id FROM clients WHERE user_id = ?)');
        $statement->execute([$orderId, $userId]);
        return $statement->rowCount();
    }
}
