<?php

namespace Schemar\Orm\Model;

trait PersistenceTrait
{
    public function save(): bool
    {
        return $this->exists()
            ? $this->update()
            : $this->insert();
    }

    protected function insert(): bool
    {
        $id = static::query()->insert($this->attributes()->all());
        $this->attributes()->set('id', $id);
        $this->attributes()->markAsPersisted();
        $this->exists = true;

        return true;
    }

    protected function update(): bool
    {
        $dirty = $this->attributes()->getDirty();
        if (!$dirty) return true;

        static::query()
            ->where('id', '=', $this->attributes()->get('id'))
            ->update($dirty);

        $this->attributes()->markAsPersisted();

        return true;
    }

    public function delete(): bool
    {
        if (!$this->exists()) return false;

        static::query()
            ->delete([static::primaryKey() => $this->attributes()->get('id')]);

        $this->exists = false;

        return true;
    }

    abstract protected function attributes(): AttributeBag;
    abstract public function exists(): bool;
}
