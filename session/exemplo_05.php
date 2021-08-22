<?php

require_once("config.php");

echo session_save_path();

echo "<br>";

var_dump(session_status());

echo "<br>";

switch(session_status()) {

    case 0:
    echo "Sessões desabilitadas";
    break;

    case 1:
    echo "Sessões habilitadas, mas não existem";
    break;

    case 2:
    echo "Sessões habilitadas e existem";
    break;

}

?>