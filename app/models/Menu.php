<?php
class Menu extends CateringModel
{
    public function all()
    {
        return $this->fetchAll('SELECT menu_id, name, description, price_per_plate FROM menus ORDER BY menu_id DESC');
    }

    public function find($id)
    {
        return $this->fetchOne('SELECT menu_id, name, description, price_per_plate FROM menus WHERE menu_id = ?', [$id]);
    }

    public function price($id)
    {
        return $this->fetchOne('SELECT price_per_plate FROM menus WHERE menu_id = ?', [$id]);
    }

    public function orderOptions()
    {
        return $this->fetchAll('SELECT menu_id, name, price_per_plate FROM menus ORDER BY name');
    }

    public function create($name, $description, $pricePerPlate)
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO menus (name, description, price_per_plate) VALUES (?, ?, ?)'
        );
        $statement->execute([$name, $description, $pricePerPlate]);
        return (int) $this->pdo->lastInsertId();
    }

    public function update($id, $name, $description, $pricePerPlate)
    {
        $statement = $this->pdo->prepare(
            'UPDATE menus SET name = ?, description = ?, price_per_plate = ? WHERE menu_id = ?'
        );
        $statement->execute([$name, $description, $pricePerPlate, $id]);
        return $statement->rowCount() > 0 || $this->find($id) !== null;
    }

    public function delete($id)
    {
        $statement = $this->pdo->prepare('DELETE FROM menus WHERE menu_id = ?');
        $statement->execute([$id]);
        return $statement->rowCount() > 0;
    }
}
