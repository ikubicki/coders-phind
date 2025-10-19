<?php

namespace Coders\Phind\Collections;

use Coders\Phind\Collections;
use Coders\Phind\Utils\Uuid;
use stdClass;

class Entity
{
    /** @var Collection|string $collection */
    public mixed $collection;
    public string $_id;
    public bool $_new = true;

    /**
     * Entity constructor.
     * @param Collection|string $collection
     */
    public function __construct($collection = null)
    {
        $this->collection = $collection instanceof Collection ? $collection : Collections::getByEntityClass(static::class);
        $this->_id = Uuid::v4();
    }

    /**
     * Import data from stdClass object
     */
    public function import(stdClass $data): self
    {
        $this->_new = false;
        foreach ($data as $key => $value) {
            $this->$key = $value;
        }
        return $this;
    }

    /**
     * Export data to stdClass object
     */
    public function save(): bool
    {
        if ($this->collection instanceof Collection) {
            return $this->collection->save($this);
        }
        return false;
    }

    /**
     * Remove the entity from its collection
     */
    public function delete(): bool
    {
        if ($this->collection instanceof Collection) {
            return $this->collection->remove($this);
        }
        return false;
    }
}