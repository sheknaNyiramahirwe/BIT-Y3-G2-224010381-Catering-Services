<?php
class CateringModel
{
    protected $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    protected function fetchAll($sql, array $params = [])
    {
        $statement = $this->pdo->prepare($sql);
        $statement->execute($params);
        return $statement->fetchAll();
    }

    protected function fetchOne($sql, array $params = [])
    {
        $statement = $this->pdo->prepare($sql);
        $statement->execute($params);
        return $statement->fetch() ?: null;
    }

    public function dashboardCounts($includeUsers)
    {
        $counts = [
            'clients' => (int) $this->pdo->query('SELECT COUNT(*) FROM clients')->fetchColumn(),
            'menus' => (int) $this->pdo->query('SELECT COUNT(*) FROM menus')->fetchColumn(),
            'orders' => (int) $this->pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn(),
            'users' => null,
        ];
        if ($includeUsers) {
            $counts['users'] = (int) $this->pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
        }
        return $counts;
    }
}
