<?php

$carros = array();

for ($i = 0; $i < 5; $i++) { 
    $carro ['modelo'] = readline("modelo: ");
    $carro ['placa'] = readline("placa: ");
    $carro ['AnoFabricacao'] = readline("Ano de fabricação: ");
    
    array_push($carros, $carro);
}
$CarroMaisNovo = $carros[0];

foreach ($carros as $c) {
    print "modelo: $c[modelo]\nplaca: $c[placa]\nAno de fabricação: $c[AnoFabricacao] \n\n";
        if($c['AnoFabricacao'] < $CarroMaisNovo['AnoFabricacao'])
        $CarroMaisNovo = $c;
}

print "Modelo do carro mais novo: $CarroMaisNovo[modelo]\nPlaca do carro mais novo: $CarroMaisNovo[placa]\nAno de Fabricação do carro mais novo: $CarroMaisNovo[AnoFabricacao]\n";