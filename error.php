<?php

PDO::ERRMODE_EXCEPTION; catch (PDOException $e) {
    echo "Erro na conexão: " . $e->getMessage();
    exit;
}

error_log(...)
?>