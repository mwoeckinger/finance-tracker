<?php
namespace Model;

use Model\Entity;

class Category extends Entity {

	private string $name;

	public function __construct(int $id, string $name) {
		parent::__construct($id);
		$this->name = $name;
	}

	public function getName() : string {
		return $this->name;
	}

}