<?php

namespace EkaterinaUmetskaya\FlowerSuite\Models\Concerns;

trait UsesPackageTablePrefix
{
    public function getTable(): string
    {
        if (isset($this->table)) {
            return $this->table;
        }

        $base = $this->packageTableName ?? parent::getTable();

        return config('flower-suite.table_prefix', 'mshop_') . $base;
    }
}
