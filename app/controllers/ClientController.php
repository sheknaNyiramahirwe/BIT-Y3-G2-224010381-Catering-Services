<?php
class ClientController
{
    private $clients;

    public function __construct(PDO $pdo)
    {
        $this->clients = new Client($pdo);
    }

    public function index()
    {
        return $this->clients->all();
    }

    public function show($id)
    {
        return $this->clients->find($id);
    }

    public function belongsToUser($clientId, $userId)
    {
        return $this->clients->belongsToUser($clientId, $userId);
    }

    public function orderOptions($userId = null)
    {
        return $this->clients->orderOptions($userId);
    }
}
