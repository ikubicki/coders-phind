<?php

namespace Coders\Phind\Collections;

use Coders\Phind\Query;
use Coders\Phind\Query\Filter;
use Coders\Phind\Sources\AbstractDataSource;
use Coders\Phind\Utils\Uuid;

class Collection
{
    public string $name;
    public string $namespace = __NAMESPACE__ . '\\';
    public AbstractDataSource $source;

    /**
     * Collection constructor.
     */
    public function __construct(AbstractDataSource $source, string $name)
    {
        $this->name = $name;
        $this->source = $source;
    }

    /**
     * Retrieve an entity or entities by their ID or IDs
     */
    public function get($id): mixed
    {
        $isArray = is_array($id);
        $query = $this->query();
        $query->filter(new Filter('_id', [$id], Filter::IN));
        $results = $this->source->retrieve($query);
        foreach ($results as $k => $v) {
            $results[$k] = (new Entity($this))->import($v);
        }
        if ($isArray) {
            return $results;
        }
        return $results[0] ?? null;
    }

    /**
     * Adds one or more entities to the collection
     */
    public function save($entities): bool
    {
        if ($entities instanceof Entity) {
            $entities = [$entities];
        }
        // start transaction
        foreach($entities as $entity) {
            if (!($entity instanceof Entity)) {
                return false;
            }
            if (empty($entity->_id)) {
                $entity->_id = Uuid::v4();
            }
            $query = $this->query();
            $query->values = get_object_vars($entity);
            unset($query->values['collection'], $query->values['_new']);
            if ($entity->_new && !$this->source->store($query)) {
                // rollback transaction
                return false;
            }
            else if (!$entity->_new && !$this->source->change($query)) {
                // rollback transaction
                return false;
            }
            $entity->_new = false;
        }
        // commit transaction
        return true;
    }

    /**
     * Removes one or more entities from the collection
     */
    public function remove($entities): bool
    {
        if ($entities instanceof Entity) {
            $entities = [$entities];
        }
        $ids = [];
        foreach ($entities as $entity) {
            if ($entity instanceof Entity) {
                $ids[] = $entity->_id;
            }
            else if (is_scalar($entity)) {
                $ids[] = $entity;
            }
        }
        $query = $this->query();
        $query->filter(new Filter('_id', $ids, Filter::IN));
        return $this->source->remove($query);
    }

    /**
     * Create a new query for this collection
     */
    public function query(): Query
    {
        return new Query(strtolower($this->name));
    }

    /**
     * Create a new entity for this collection
     */
    public function entity(): Entity
    {
        return new ( $this->getEntityClass() )($this);
    }

    /**
     * Get the class name for entities in this collection
     */
    protected function getEntityClass(): string
    {
        $class = $this->namespace . ucfirst(rtrim($this->name, 's')) . 'Entity';
        if (!class_exists($class)) {
            return Entity::class;
        }
        return $class;
    }
}