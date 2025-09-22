<?php

namespace Model;

use Model\BaseObject;

class Entity extends BaseObject {
	private int $id;

	public function __construct(int $id) {
		$this->id = intval($id);
	}
	public function getId() : int {
		return $this->id;
	}
    public function setId(int $id): void {
        $this->id = intval($id);
    }

}