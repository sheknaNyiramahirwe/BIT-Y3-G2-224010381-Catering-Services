<?php
class MenuController
{
    private $menus;

    public function __construct(PDO $pdo)
    {
        $this->menus = new Menu($pdo);
    }

    public function index()
    {
        return $this->menus->all();
    }

    public function show($id)
    {
        return $this->menus->find($id);
    }

    public function price($id)
    {
        return $this->menus->price($id);
    }

    public function orderOptions()
    {
        return $this->menus->orderOptions();
    }

    public function create($name, $description, $pricePerPlate)
    {
        $validated = $this->validateMenu($name, $description, $pricePerPlate);
        return $this->menus->create($validated['name'], $validated['description'], $validated['price']);
    }

    public function update($id, $name, $description, $pricePerPlate)
    {
        if (!valid_id($id)) {
            throw new InvalidArgumentException('Choose a valid menu to update.');
        }

        $validated = $this->validateMenu($name, $description, $pricePerPlate);
        if (!$this->menus->update($id, $validated['name'], $validated['description'], $validated['price'])) {
            throw new RuntimeException('That menu could not be found.');
        }
    }

    public function delete($id)
    {
        if (!valid_id($id)) {
            throw new InvalidArgumentException('Choose a valid menu to delete.');
        }
        if (!$this->menus->delete($id)) {
            throw new RuntimeException('That menu could not be found.');
        }
    }

    private function validateMenu($name, $description, $pricePerPlate)
    {
        if (!is_string($name) || !is_string($description) || !is_string($pricePerPlate)) {
            throw new InvalidArgumentException('Enter valid menu name, description, and price values.');
        }

        $name = trim($name);
        $description = trim($description);
        $pricePerPlate = trim($pricePerPlate);

        if ($name === '' || strlen($name) > 120) {
            throw new InvalidArgumentException('Enter a menu name between 1 and 120 characters.');
        }
        if ($description === '' || strlen($description) > 2000) {
            throw new InvalidArgumentException('Enter a menu description no longer than 2,000 characters.');
        }
        if (
            $pricePerPlate === ''
            || !is_numeric($pricePerPlate)
            || !is_finite((float) $pricePerPlate)
            || (float) $pricePerPlate <= 0
            || (float) $pricePerPlate > 99999999.99
        ) {
            throw new InvalidArgumentException('Enter a positive price per plate in RWF.');
        }

        return [
            'name' => $name,
            'description' => $description,
            'price' => number_format((float) $pricePerPlate, 2, '.', ''),
        ];
    }
}
