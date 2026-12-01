<?php
class Client extends CateringModel
{
    public function all()
    {
        return $this->fetchAll('SELECT client_id, full_name, phone, email, user_id FROM clients ORDER BY full_name');
    }

    public function find($id)
    {
        return $this->fetchOne('SELECT client_id, full_name, phone, email FROM clients WHERE client_id = ?', [$id]);
    }

    public function belongsToUser($clientId, $userId)
    {
        return $this->fetchOne('SELECT client_id FROM clients WHERE user_id = ? AND client_id = ?', [$userId, $clientId]);
    }

    public function orderOptions($userId = null)
    {
        if ($userId === null) {
            return $this->fetchAll('SELECT client_id, full_name FROM clients ORDER BY full_name');
        }
        return $this->fetchAll('SELECT client_id, full_name FROM clients WHERE user_id = ? ORDER BY full_name', [$userId]);
    }
}
