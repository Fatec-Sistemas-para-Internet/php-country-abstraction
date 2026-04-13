<?php

class Country{ 
    protected $code;
    protected $name;
    protected $population;
    protected $usd_gdp;

    public function setCode($code){ $this->code = $code; }
    public function getCode(){ return $this->code; }

    public function setName($name){ $this->name = $name; }
    public function getName(){ return $this->name; }

    public function setPopulation($population){ $this->population = $population; }
    public function getPopulation(){ return $this->population; }
    
    public function setUsd_gdp($usd_gdp){ $this->usd_gdp = $usd_gdp; }
    public function getUsd_gdp(){ return $this->usd_gdp; }
    
}

?>