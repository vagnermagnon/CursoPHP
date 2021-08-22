<?php

$anoNascimento = 2000;

$nomeCompleto = "Vagner Magnon Martins";

$nome1 = "Vagner";

$sobrenome = "Magnon";

$nomeCompleto = $nome1." ".$sobrenome;

echo $nome1;

echo "<br/>";

echo $nomeCompleto;

exit;


unset($nome1);


if(isset($nome1)){

	echo $nome1;

}


?>